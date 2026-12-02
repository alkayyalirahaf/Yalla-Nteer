<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\City;
use App\Models\Country;
use App\Models\Flight;
use App\Services\FlightInventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IstanbulFlightSeeder extends Seeder
{
    public function run(FlightInventoryService $inventory): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('The Istanbul flight fixture is for local and testing environments.');
        }

        $amman = $this->airport('JO', 'Jordan', 'JOD', 'ar', 'Amman', 'AMM', 'Queen Alia International Airport');
        $istanbul = $this->airport('TR', 'Turkey', 'TRY', 'tr', 'Istanbul', 'IST', 'Istanbul Airport');
        $legs = [
            ['RJ907', $amman, $istanbul, '2026-11-30 12:00:00', '2026-11-30 14:40:00'],
            ['RJ907', $amman, $istanbul, '2026-12-01 12:00:00', '2026-12-01 14:40:00'],
            ['RJ908', $istanbul, $amman, '2026-12-10 16:00:00', '2026-12-10 18:40:00'],
            ['TK907', $amman, $istanbul, '2026-12-01 09:30:00', '2026-12-01 12:10:00'],
            ['TK908', $istanbul, $amman, '2026-12-10 13:30:00', '2026-12-10 16:10:00'],
            ['QR907', $amman, $istanbul, '2026-12-01 15:30:00', '2026-12-01 18:10:00'],
            ['QR908', $istanbul, $amman, '2026-12-10 19:30:00', '2026-12-10 22:10:00'],
        ];

        DB::transaction(function () use ($inventory, $legs): void {
            $airlines = [];
            foreach ([
                'RJ' => ['Royal Jordanian', 'Jordan'],
                'TK' => ['Turkish Airlines', 'Turkey'],
                'QR' => ['Qatar Airways', 'Qatar'],
            ] as $code => [$name, $country]) {
                $airlines[$code] = Airline::firstOrCreate(
                    ['code' => $code],
                    ['name' => $name, 'country' => $country, 'status' => 'active'],
                );
            }

            foreach ($legs as [$number, $origin, $destination, $departure, $arrival]) {
                $airline = $airlines[substr($number, 0, 2)];
                if (Flight::where('airline_id', $airline->id)
                    ->where('flight_number', $number)
                    ->where('departure_at', $departure)
                    ->exists()) {
                    continue;
                }

                $inventory->createFlight($airline->id, [
                    'flight_number' => $number,
                    'origin_airport_id' => $origin->id,
                    'destination_airport_id' => $destination->id,
                    'departure_at' => $departure,
                    'arrival_at' => $arrival,
                    'stops' => 0,
                    'status' => 'scheduled',
                ], [
                    ['class' => 'economy', 'price' => 180.00, 'seat_rows' => 5, 'seats_per_row' => 6],
                ]);
            }
        });
    }

    private function airport(
        string $countryCode,
        string $countryName,
        string $currency,
        string $language,
        string $cityName,
        string $code,
        string $name,
    ): Airport {
        $country = Country::firstOrCreate(
            ['code' => $countryCode],
            ['name' => $countryName, 'currency' => $currency, 'language' => $language],
        );
        $city = City::firstOrCreate(['name' => $cityName, 'country_id' => $country->id]);

        return Airport::firstOrCreate(['code' => $code], ['name' => $name, 'city_id' => $city->id]);
    }
}
