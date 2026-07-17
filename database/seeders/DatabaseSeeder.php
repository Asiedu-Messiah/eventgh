<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Organizer;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin ---
        $admin = User::create([
            'name' => 'Kofi Adjei',
            'email' => 'admin@eventgh.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+233201234567',
        ]);

        // --- Categories ---
        $categoryNames = [
            'Concerts & Live Shows' => 'bi-music-note-beamed',
            'Conferences & Seminars' => 'bi-mic',
            'Church & Religious Programs' => 'bi-house-heart',
            'Weddings & Parties' => 'bi-cup-hot',
            'Workshops & Training' => 'bi-easel',
            'Sports' => 'bi-trophy',
        ];

        $categories = collect($categoryNames)->map(fn ($icon, $name) => EventCategory::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'icon' => $icon,
        ]));

        // --- Venues ---
        $venuesData = [
            ['Accra International Conference Centre', 'Liberation Rd', 'Greater Accra', 'Accra', 3000],
            ['National Theatre', 'South Liberation Link', 'Greater Accra', 'Accra', 1500],
            ['Golden Tulip Kumasi City', 'Ridge', 'Ashanti', 'Kumasi', 800],
            ['Alisa Hotel Accra', 'North Ridge', 'Greater Accra', 'Accra', 500],
            ['Movenpick Ambassador Hotel', 'Independence Ave', 'Greater Accra', 'Accra', 1000],
            ['Kumasi Sports Stadium', 'Stadium Rd', 'Ashanti', 'Kumasi', 5000],
            ['Takoradi Cultural Centre', 'Chapel Hill', 'Western', 'Takoradi', 600],
            ['Tamale Sports Stadium', 'Central Rd', 'Northern', 'Tamale', 2500],
            ['La Palm Royal Beach Hotel', 'La', 'Greater Accra', 'Accra', 700],
            ['Kumasi City Mall Grounds', 'Airport Rd', 'Ashanti', 'Kumasi', 1200],
        ];

        $venues = collect($venuesData)->map(fn ($v) => Venue::create([
            'name' => $v[0], 'address' => $v[1], 'region' => $v[2], 'city' => $v[3], 'capacity' => $v[4],
        ]));

        // --- Organizers ---
        $organizerNames = [
            ['Ama Boateng', 'Vibes Entertainment GH'],
            ['Kwame Mensah', 'Accra Conference Partners'],
            ['Efua Owusu', 'Grace Chapel Events'],
            ['Yaw Darko', 'Elite Weddings & Events'],
            ['Abena Frimpong', 'SkillUp Ghana Training'],
            ['Kojo Appiah', 'Ashanti Sports Promotions'],
            ['Adjoa Nyarko', 'Live Nation Kumasi'],
            ['Nana Yeboah', 'Northern Culture Fest'],
            ['Akosua Ampofo', 'TechConnect Ghana'],
            ['Kwabena Osei', 'Coastal Events Co'],
        ];

        $organizers = collect($organizerNames)->map(function ($o) {
            $user = User::create([
                'name' => $o[0],
                'email' => Str::slug($o[0]) . '@eventgh.test',
                'password' => Hash::make('password'),
                'role' => 'organizer',
                'phone' => '+2332' . rand(10000000, 99999999),
            ]);

            return Organizer::create([
                'user_id' => $user->id,
                'organization_name' => $o[1],
                'phone' => $user->phone,
                'momo_number' => $user->phone,
                'bio' => "{$o[1]} brings quality events to Ghana.",
                'verified_status' => 'verified',
                'verified_at' => now()->subMonths(rand(1, 6)),
            ]);
        });

        // --- Events ---
        $eventTitles = [
            'Detty December Concert', 'Afrobeats Live Night', 'Accra Tech Summit 2026',
            'Leadership & Growth Conference', 'Watch Night Praise Service', 'Youth Revival Crusade',
            'Elite Wedding Expo', 'Traditional Wear Fashion Party', 'Digital Marketing Bootcamp',
            'Public Speaking Masterclass', 'Ashanti Derby Finals', 'Kumasi Marathon',
            'Comedy Nite Extravaganza', 'Gospel Fusion Concert', 'Northern Culture Festival',
            'Startup Pitch Night', 'Real Estate Investment Seminar', 'Beach Jazz Festival',
            'Highlife Legends Tribute', 'Ghana Fintech Conference', 'New Year Countdown Party',
            'Praise & Worship Encounter', 'Bridal Shower Showcase', 'Coding for Beginners Workshop',
            'Independence Day Gala',
        ];

        foreach ($eventTitles as $i => $title) {
            $organizer = $organizers->random();
            $venue = $venues->random();
            $category = $categories->random();
            $isPast = $i < 6; // first 6 are past events

            $eventDate = $isPast
                ? now()->subDays(rand(5, 60))
                : now()->addDays(rand(3, 90));

            $event = Event::create([
                'organizer_id' => $organizer->id,
                'event_category_id' => $category->id,
                'venue_id' => $venue->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . Str::random(5),
                'description' => "Join us for {$title}, happening at {$venue->name}, {$venue->city}. An unforgettable experience featuring the best of Ghanaian entertainment and hospitality.",
                'event_date' => $eventDate->toDateString(),
                'start_time' => sprintf('%02d:00:00', rand(9, 19)),
                'end_time' => sprintf('%02d:00:00', rand(20, 23)),
                'status' => 'published',
                'is_featured' => $i % 5 === 0,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);

            // Ticket types per event
            $ticketTiers = [
                ['name' => 'Regular', 'price' => rand(20, 80), 'qty' => rand(100, 300)],
                ['name' => 'VIP', 'price' => rand(100, 250), 'qty' => rand(30, 100)],
            ];

            if ($i % 3 === 0) {
                $ticketTiers[] = ['name' => 'VVIP', 'price' => rand(300, 600), 'qty' => rand(10, 40)];
            }

            foreach ($ticketTiers as $tier) {
                $ticketType = TicketType::create([
                    'event_id' => $event->id,
                    'name' => $tier['name'],
                    'description' => "{$tier['name']} access to {$title}",
                    'price' => $tier['price'],
                    'quantity_available' => $tier['qty'],
                    'quantity_sold' => 0,
                    'sales_start_at' => now()->subDays(20),
                    'sales_end_at' => $eventDate->copy()->subHours(2),
                ]);

                // Generate some sample orders/tickets against this ticket type
                $numOrders = $isPast ? rand(8, 20) : rand(3, 12);

                for ($o = 0; $o < $numOrders; $o++) {
                    $ghanaianNames = ['Kwesi Owusu', 'Akua Asante', 'Yaw Boadi', 'Efia Danso', 'Kojo Antwi', 'Abena Sarpong', 'Kwabena Tetteh', 'Adwoa Kufuor', 'Fiifi Baah', 'Naa Amanor'];
                    $name = $ghanaianNames[array_rand($ghanaianNames)];
                    $qty = rand(1, 3);

                    if ($ticketType->quantity_sold + $qty > $ticketType->quantity_available) {
                        break;
                    }

                    $attendee = Attendee::create([
                        'name' => $name,
                        'phone' => '+2332' . rand(10000000, 99999999),
                        'email' => Str::slug($name) . rand(1, 999) . '@example.com',
                    ]);

                    $lineTotal = $ticketType->price * $qty;

                    $order = Order::create([
                        'order_number' => Order::generateOrderNumber(),
                        'attendee_id' => $attendee->id,
                        'event_id' => $event->id,
                        'subtotal' => $lineTotal,
                        'total' => $lineTotal,
                        'payment_status' => 'paid',
                        'payment_method' => ['momo', 'vodafone_cash', 'airteltigo'][array_rand(['momo', 'vodafone_cash', 'airteltigo'])],
                        'transaction_reference' => strtoupper('MM' . uniqid()),
                        'purchased_at' => now()->subDays(rand(1, 20)),
                    ]);

                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $qty,
                        'unit_price' => $ticketType->price,
                        'line_total' => $lineTotal,
                    ]);

                    for ($t = 0; $t < $qty; $t++) {
                        $checkedIn = $isPast && rand(0, 1);

                        Ticket::create([
                            'order_item_id' => $orderItem->id,
                            'ticket_code' => strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)),
                            'attendee_name' => $attendee->name,
                            'attendee_email' => $attendee->email,
                            'status' => $checkedIn ? 'checked_in' : 'valid',
                            'checked_in_at' => $checkedIn ? $order->purchased_at->addHours(2) : null,
                            'checked_in_by' => $checkedIn ? $organizer->user_id : null,
                        ]);
                    }

                    $ticketType->increment('quantity_sold', $qty);
                }
            }
        }

        // --- One pending (unverified) organizer for the admin demo ---
        $pendingUser = User::create([
            'name' => 'Nii Armah',
            'email' => 'nii.armah@eventgh.test',
            'password' => Hash::make('password'),
            'role' => 'organizer',
            'phone' => '+233209988776',
        ]);

        Organizer::create([
            'user_id' => $pendingUser->id,
            'organization_name' => 'Armah Live Events',
            'phone' => $pendingUser->phone,
            'bio' => 'New events company awaiting verification.',
            'verified_status' => 'pending',
        ]);

        // --- Demo attendee login ---
        $attendeeUser = User::create([
            'name' => 'Ama Serwaa',
            'email' => 'attendee@eventgh.test',
            'password' => Hash::make('password'),
            'role' => 'attendee',
            'phone' => '+233247001122',
        ]);

        Attendee::create([
            'user_id' => $attendeeUser->id,
            'name' => $attendeeUser->name,
            'phone' => $attendeeUser->phone,
            'email' => $attendeeUser->email,
        ]);

        $this->command->info('Seeded: 1 admin, 10 organizers (+1 pending), 25 events, ticket types, orders & tickets.');
        $this->command->info('Login: admin@eventgh.test / organizer emails / attendee@eventgh.test — password: "password"');
    }
}
