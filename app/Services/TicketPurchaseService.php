<?php

namespace App\Services;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketPurchaseService
{
    /**
     * Create an order for the given event.
     *
     * @param  array<int,int>  $ticketSelections  [ticket_type_id => quantity]
     */
    public function purchase(Event $event, array $attendeeData, array $ticketSelections, string $paymentMethod): Order
    {
        return DB::transaction(function () use ($event, $attendeeData, $ticketSelections, $paymentMethod) {
            $attendee = Attendee::create($attendeeData);

            $subtotal = 0;
            $lineItems = [];

            foreach ($ticketSelections as $ticketTypeId => $quantity) {
                if ($quantity < 1) {
                    continue;
                }

                // Lock the row to prevent a race condition between two simultaneous purchases.
                $ticketType = TicketType::where('id', $ticketTypeId)
                    ->where('event_id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $remaining = $ticketType->quantity_available - $ticketType->quantity_sold;

                if ($quantity > $remaining) {
                    throw new RuntimeException("Only {$remaining} \"{$ticketType->name}\" ticket(s) left for this event.");
                }

                $ticketType->increment('quantity_sold', $quantity);

                $lineTotal = $ticketType->price * $quantity;
                $subtotal += $lineTotal;

                $lineItems[] = [
                    'ticket_type' => $ticketType,
                    'quantity' => $quantity,
                    'unit_price' => $ticketType->price,
                    'line_total' => $lineTotal,
                ];
            }

            if (empty($lineItems)) {
                throw new RuntimeException('Select at least one ticket to continue.');
            }

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'attendee_id' => $attendee->id,
                'event_id' => $event->id,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'payment_status' => 'paid', // demo flow: mobile money payment is treated as instantly confirmed
                'payment_method' => $paymentMethod,
                'transaction_reference' => strtoupper('MM' . uniqid()),
                'purchased_at' => now(),
            ]);

            foreach ($lineItems as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $item['ticket_type']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                for ($i = 0; $i < $item['quantity']; $i++) {
                    $ticket = Ticket::create([
                        'order_item_id' => $orderItem->id,
                        'attendee_name' => $attendee->name,
                        'attendee_email' => $attendee->email,
                        'status' => 'valid',
                    ]);

                    $this->generateQrCode($ticket);
                }
            }

            return $order->load('items.ticketType', 'items.tickets', 'event');
        });
    }

    protected function generateQrCode(Ticket $ticket): void
    {
        $path = 'qrcodes/' . $ticket->ticket_code . '.svg';

        // Encodes the ticket_code; the check-in scanner looks this value up against tickets.ticket_code.
        if (class_exists(QrCode::class)) {
            $svg = QrCode::format('svg')->size(300)->generate($ticket->ticket_code);
            \Storage::disk('public')->put($path, $svg);
            $ticket->update(['qr_code_path' => $path]);
        }
    }
}
