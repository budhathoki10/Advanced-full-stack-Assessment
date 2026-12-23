<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Review;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Realistic demo data. Demo accounts all use the password "password".
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $agencies = $this->seedAgencies();
            $customers = $this->seedCustomers();

            $packages = collect();
            foreach ($this->catalogue() as $agencyKey => $items) {
                foreach ($items as $item) {
                    $packages->push($this->seedPackage($agencies[$agencyKey], $item));
                }
            }

            $this->seedBookings($packages, $customers);
        });
    }

    /** @return array<string, TravelAgency> */
    private function seedAgencies(): array
    {
        $make = function (string $email, string $agent, array $agency) {
            $user = User::factory()->agent()->create(['name' => $agent, 'email' => $email]);

            return TravelAgency::factory()->for($user, 'owner')->create($agency);
        };

        return [
            'himalayan' => $make('agent@tripdesk.test', 'Sunita Gurung', [
                'name' => 'Himalayan Trails',
                'description' => 'Locally owned trekking and cultural tour operator based in Kathmandu.',
                'email' => 'hello@himalayantrails.test',
                'phone' => '+977 01-4412345',
                'address' => 'Thamel Marg 12',
                'city' => 'Kathmandu',
                'country' => 'Nepal',
            ]),
            'horizon' => $make('agent2@tripdesk.test', 'Rohan Mehta', [
                'name' => 'Horizon Escapes',
                'description' => 'Curated island and city breaks across Asia.',
                'email' => 'contact@horizonescapes.test',
                'phone' => '+977 01-5523456',
                'address' => 'Lazimpat Road 4',
                'city' => 'Kathmandu',
                'country' => 'Nepal',
            ]),
        ];
    }

    private function seedCustomers()
    {
        $named = collect([
            ['Aarav Sharma', 'customer@tripdesk.test'],
            ['Mina Thapa', 'mina@tripdesk.test'],
            ['Dev Karki', 'dev@tripdesk.test'],
        ])->map(fn ($c) => User::factory()->customer()->create(['name' => $c[0], 'email' => $c[1]]));

        return $named->concat(User::factory()->customer()->count(5)->create());
    }

    private function seedPackage(TravelAgency $agency, array $item): Package
    {
        $destination = Destination::factory()->for($agency, 'agency')->create($item['destination']);

        $package = Package::factory()->create([
            'travel_agency_id' => $agency->id,
            'destination_id' => $destination->id,
            'title' => $item['title'],
            'summary' => $item['summary'],
            'description' => $item['summary'].' Includes guides, transfers and accommodation as described in the daily itinerary.',
            'base_price' => $item['price'],
            'duration_days' => count($item['days']),
        ]);

        foreach ($item['days'] as $i => $title) {
            $package->itineraries()->create([
                'day_number' => $i + 1,
                'title' => $title,
                'description' => "Day ".($i + 1).": {$title}. Meals and local transport are arranged by your guide.",
            ]);
        }

        foreach ($item['activities'] as [$name, $price]) {
            Activity::factory()->for($package)->create(['name' => $name, 'price' => $price]);
        }

        // Two upcoming departures and one past departure (used by completed bookings and reviews).
        foreach ([30, 75] as $offset) {
            Departure::factory()->for($package)->create([
                'departs_on' => today()->addDays($offset),
                'returns_on' => today()->addDays($offset + $package->duration_days - 1),
                'capacity' => $item['capacity'],
            ]);
        }
        Departure::factory()->for($package)->create([
            'departs_on' => today()->subDays(60),
            'returns_on' => today()->subDays(60 - $package->duration_days + 1),
            'capacity' => $item['capacity'],
        ]);

        return $package->load('departures', 'activities');
    }

    private function seedBookings($packages, $customers): void
    {
        $customers = $customers->values();

        foreach ($packages as $n => $package) {
            [$past, $soon, $later] = [
                $package->departures->firstWhere(fn ($d) => $d->departs_on->isPast()),
                $package->departures->sortBy('departs_on')->first(fn ($d) => $d->departs_on->isFuture()),
                $package->departures->sortByDesc('departs_on')->first(),
            ];

            // Completed + reviewed trip.
            $done = $this->book($past, $customers[$n % $customers->count()], 2, $package->activities->take(1), BookingStatus::Completed);
            Review::factory()->create([
                'booking_id' => $done->id,
                'package_id' => $package->id,
                'customer_id' => $done->customer_id,
                'rating' => 4 + ($n % 2),
            ]);

            // Upcoming confirmed and pending bookings.
            $this->book($soon, $customers[($n + 1) % $customers->count()], 3, $package->activities->take(2), BookingStatus::Confirmed);
            $this->book($later, $customers[($n + 2) % $customers->count()], 1, collect(), BookingStatus::Pending);
        }
    }

    /** Create a booking with snapshot prices computed the same way the pricing service will. */
    private function book(Departure $departure, User $customer, int $travellers, $activities, BookingStatus $status): Booking
    {
        $unit = $departure->package->base_price;
        $lines = $activities->mapWithKeys(fn (Activity $a) => [$a->id => [
            'quantity' => $travellers,
            'unit_price' => $a->price,
            'line_total' => round($a->price * $travellers, 2),
        ]]);
        $activitiesTotal = round($lines->sum('line_total'), 2);
        $total = round($unit * $travellers + $activitiesTotal, 2);
        $paid = $status === BookingStatus::Completed;

        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'departure_id' => $departure->id,
            'travellers' => $travellers,
            'status' => $status,
            'payment_status' => $paid ? PaymentStatus::Paid : PaymentStatus::Unpaid,
            'unit_price' => $unit,
            'activities_total' => $activitiesTotal,
            'total_price' => $total,
            'amount_paid' => $paid ? $total : 0,
            'confirmed_at' => $status === BookingStatus::Pending ? null : now()->subDays(5),
        ]);
        $booking->activities()->attach($lines->all());

        if (in_array($status, [BookingStatus::Confirmed, BookingStatus::Completed], true)) {
            $departure->increment('seats_taken', $travellers);
        }

        return $booking;
    }

    /** @return array<string, list<array<string, mixed>>> */
    private function catalogue(): array
    {
        return [
            'himalayan' => [
                [
                    'title' => 'Everest Base Camp Trek',
                    'summary' => 'A classic 12-day trek through Sherpa villages to the foot of the world\'s highest mountain.',
                    'price' => 1450.00,
                    'capacity' => 12,
                    'destination' => ['name' => 'Everest Region', 'country' => 'Nepal', 'latitude' => 27.9881000, 'longitude' => 86.9250000, 'description' => 'Home of Sagarmatha National Park and the Khumbu valley.'],
                    'days' => ['Fly to Lukla, trek to Phakding', 'Namche Bazaar', 'Acclimatisation day in Namche', 'Tengboche monastery', 'Dingboche', 'Acclimatisation day in Dingboche', 'Lobuche', 'Gorak Shep and Everest Base Camp', 'Kala Patthar sunrise, descend to Pheriche', 'Trek to Namche', 'Trek to Lukla', 'Fly to Kathmandu'],
                    'activities' => [['Porter service', 120.00], ['Sleeping bag hire', 35.00], ['Sherpa cultural evening', 25.00]],
                ],
                [
                    'title' => 'Pokhara Lakeside Escape',
                    'summary' => 'Four relaxed days on Phewa Lake with Annapurna views, paragliding and village walks.',
                    'price' => 380.00,
                    'capacity' => 16,
                    'destination' => ['name' => 'Pokhara', 'country' => 'Nepal', 'latitude' => 28.2096000, 'longitude' => 83.9856000, 'description' => 'Lakeside city beneath the Annapurna range.'],
                    'days' => ['Transfer to Pokhara and lake sunset', 'Sarangkot sunrise and Peace Pagoda', 'Davis Falls and Gupteshwor Cave', 'Departure'],
                    'activities' => [['Tandem paragliding', 95.00], ['Boating on Phewa Lake', 15.00]],
                ],
                [
                    'title' => 'Chitwan Jungle Safari',
                    'summary' => 'Three days of jeep safaris, canoe rides and Tharu culture in Chitwan National Park.',
                    'price' => 295.00,
                    'capacity' => 14,
                    'destination' => ['name' => 'Chitwan National Park', 'country' => 'Nepal', 'latitude' => 27.5291000, 'longitude' => 84.3542000, 'description' => 'Lowland jungle known for one-horned rhinos and Bengal tigers.'],
                    'days' => ['Drive to Sauraha, village walk', 'Jeep safari and canoe ride', 'Elephant breeding centre, return'],
                    'activities' => [['Night bird watching', 30.00], ['Tharu stick dance', 12.00]],
                ],
            ],
            'horizon' => [
                [
                    'title' => 'Bali Temples and Beaches',
                    'summary' => 'Seven days across Ubud rice terraces, sea temples and the southern coast.',
                    'price' => 980.00,
                    'capacity' => 10,
                    'destination' => ['name' => 'Bali', 'country' => 'Indonesia', 'latitude' => -8.4095000, 'longitude' => 115.1889000, 'description' => 'Island of temples, terraces and surf beaches.'],
                    'days' => ['Arrive in Seminyak', 'Uluwatu temple and Kecak dance', 'Transfer to Ubud', 'Tegalalang rice terraces', 'Mount Batur sunrise trek', 'Nusa Penida day trip', 'Departure'],
                    'activities' => [['Cooking class', 45.00], ['Surf lesson', 40.00], ['Spa afternoon', 55.00]],
                ],
                [
                    'title' => 'Kyoto and Osaka Highlights',
                    'summary' => 'Six days of shrines, tea houses and street food across Japan\'s Kansai region.',
                    'price' => 1890.00,
                    'capacity' => 8,
                    'destination' => ['name' => 'Kyoto', 'country' => 'Japan', 'latitude' => 35.0116000, 'longitude' => 135.7681000, 'description' => 'Former imperial capital with over a thousand temples.'],
                    'days' => ['Arrive in Osaka, Dotonbori food walk', 'Fushimi Inari and Gion', 'Arashiyama bamboo grove', 'Nara deer park and Todai-ji', 'Tea ceremony and free afternoon', 'Departure'],
                    'activities' => [['Kimono rental', 60.00], ['Tea ceremony', 48.00]],
                ],
            ],
        ];
    }
}
