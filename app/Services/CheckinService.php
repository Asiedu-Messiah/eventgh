<?php

namespace App\Services;

use App\Models\Checkin;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckinService
{
    /**
     * Attempt to check a ticket in for the given event.
     *
     * @return array{success: bool, message: string, ticket: ?Ticket}
     */
    public function checkIn(string $ticketCode, Event $event, User $staff, string $method = 'qr_scan'): array
    {
        return DB::transaction(function () use ($ticketCode, $event, $staff, $method) {
            $ticket = Ticket::where('ticket_code', $ticketCode)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return ['success' => false, 'message' => 'Ticket code not found.', 'ticket' => null];
            }

            $ticketEvent = $ticket->orderItem->ticketType->event;

            if ($ticketEvent->id !== $event->id) {
                return ['success' => false, 'message' => 'This ticket belongs to a different event.', 'ticket' => $ticket];
            }

            if ($ticket->status === 'cancelled') {
                return ['success' => false, 'message' => 'This ticket has been cancelled.', 'ticket' => $ticket];
            }

            if ($ticket->status === 'checked_in') {
                $when = $ticket->checked_in_at?->format('M j, g:i A');

                return ['success' => false, 'message' => "Already checked in at {$when}.", 'ticket' => $ticket];
            }

            $now = now();

            $ticket->update([
                'status' => 'checked_in',
                'checked_in_at' => $now,
                'checked_in_by' => $staff->id,
            ]);

            Checkin::create([
                'ticket_id' => $ticket->id,
                'event_id' => $event->id,
                'checked_in_by' => $staff->id,
                'checked_in_at' => $now,
                'method' => $method,
            ]);

            return ['success' => true, 'message' => "Welcome, {$ticket->attendee_name}!", 'ticket' => $ticket];
        });
    }
}
