<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Services\FlightInventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MultiAirlineFlightSeeder extends Seeder
{
    public function run(FlightInventoryService $inventory): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('These sample flights are for local and testing environments.');
        }

        $airlines = Airline::whereIn('code', ['RJ', 'EK', 'TK'])
            ->where('status', 'active')->pluck('id', 'code');
        $airports = Airport::whereIn('code', ['AMM', 'CAI', 'DXB', 'IST'])->pluck('id', 'code');

        if ($airlines->count() !== 3 || $airports->count() !== 4) {
            throw new RuntimeException('Seed active RJ, EK and TK airlines and AMM, CAI, DXB and IST airports first.');
        }

        $airlines['FZ'] = Airline::firstOrCreate(
            ['code' => 'FZ'],
            ['name' => 'flydubai', 'country' => 'United Arab Emirates', 'status' => 'active'],
        )->id;

        $outbound = now()->addDays(3)->startOfDay();
        $inbound = $outbound->copy()->addDays(4);
        $flights = [
            ['RJ981', 'AMM', 'CAI', $outbound->copy()->setTime(9, 30), 100, 105],
            ['RJ982', 'CAI', 'AMM', $inbound->copy()->setTime(16, 0), 90, 110],
            ['EK981', 'AMM', 'DXB', $outbound->copy()->setTime(11, 0), 180, 160],
            ['EK982', 'DXB', 'AMM', $inbound->copy()->setTime(18, 30), 195, 170],
            ['TK981', 'AMM', 'IST', $outbound->copy()->setTime(13, 0), 155, 140],
            ['TK982', 'IST', 'AMM', $inbound->copy()->setTime(20, 0), 150, 145],
            ['RJ983', 'AMM', 'IST', $outbound->copy()->setTime(10, 30), 155, 135],
            ['RJ984', 'DXB', 'AMM', $inbound->copy()->setTime(15, 0), 195, 155],
            ['RJ985', 'AMM', 'DXB', $outbound->copy()->setTime(8, 30), 180, 150],
            ['FZ981', 'AMM', 'DXB', $outbound->copy()->setTime(14, 30), 180, 125],
        ];

        DB::transaction(function () use ($flights, $airlines, $airports, $inventory): void {
            foreach ($flights as [$number, $origin, $destination, $departure, $minutes, $price]) {
                $airlineId = $airlines[substr($number, 0, 2)];

                if (Flight::where('airline_id', $airlineId)->where('flight_number', $number)->exists()) {
                    continue;
                }

                $inventory->createFlight($airlineId, [
                    'flight_number' => $number,
                    'origin_airport_id' => $airports[$origin],
                    'destination_airport_id' => $airports[$destination],
                    'departure_at' => $departure,
                    'arrival_at' => $departure->copy()->addMinutes($minutes),
                    'stops' => 0,
                    'status' => 'scheduled',
                ], [
                    ['class' => 'economy', 'price' => $price, 'seat_rows' => 5, 'seats_per_row' => 6],
                ]);
            }
        });
    }
}
