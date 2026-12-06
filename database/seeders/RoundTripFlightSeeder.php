<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Services\FlightInventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RoundTripFlightSeeder extends Seeder
{
    public function run(FlightInventoryService $inventory): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Round-trip samples are for local and testing environments.');
        }

        $amman = Airport::where('code', 'AMM')->firstOrFail();
        $dubai = Airport::where('code', 'DXB')->firstOrFail();
        $outbound = today()->addDays(3)->setTime(8, 0);
        $inbound = $outbound->copy()->addDays(4)->setTime(14, 0);
        $airlines = Airline::orderBy('code')->get();

        DB::transaction(function () use ($inventory, $amman, $dubai, $outbound, $inbound, $airlines): void {
            foreach ($airlines as $index => $airline) {
                $offset = $index * 30;
                $fare = 125 + $index * 5;
                $legs = [
                    ['RT1', $amman, $dubai, $outbound->copy()->addMinutes($offset), $fare],
                    ['RT2', $dubai, $amman, $inbound->copy()->addMinutes($offset), $fare + 10],
                ];

                foreach ($legs as [$suffix, $origin, $destination, $departure, $price]) {
                    $number = substr($airline->code, 0, 7).$suffix;
                    if (Flight::where('airline_id', $airline->id)
                        ->where('flight_number', $number)
                        ->whereDate('departure_at', $departure->toDateString())
                        ->exists()) {
                        continue;
                    }

                    $inventory->createFlight($airline->id, [
                        'flight_number' => $number,
                        'origin_airport_id' => $origin->id,
                        'destination_airport_id' => $destination->id,
                        'departure_at' => $departure,
                        'arrival_at' => $departure->copy()->addHours(3),
                        'stops' => 0,
                        'status' => 'scheduled',
                    ], [
                        ['class' => 'economy', 'price' => $price, 'seat_rows' => 5, 'seats_per_row' => 6],
                    ]);
                }
            }
        });
    }
}
