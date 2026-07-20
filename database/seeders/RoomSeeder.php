<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomClearance;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            // Floor 1: 101–116
            ...range(101, 116),

            // Floor 2: 201–212
            ...range(201, 212),

            // Floor 3: 301–312
            ...range(301, 312),

            // Floor 4: 401–412
            ...range(401, 412),

            // Floor 5: 501–512
            ...range(501, 512),

            // Floor 6: 601–603
            ...range(601, 603),

            // Floor 7: 701–706
            ...range(701, 706),

            // Floor 8: 801–806
            ...range(801, 806),
        ];

        foreach ($rooms as $number) {
            $room = Room::firstOrCreate(['room_number' => (string) $number]);

            // Give every new room an initial vacant clearance if it doesn't have one yet
            if (! $room->activeClearance) {
                RoomClearance::create([
                    'room_id' => $room->id,
                    'status'  => 'vacant',
                ]);
            }
        }

        $this->command->info('Rooms seeded: ' . count($rooms) . ' rooms total.');

        // Print summary per floor
        $this->command->table(
            ['Floor', 'Range', 'Count'],
            [
                ['1', '101 – 116', 16],
                ['2', '201 – 212', 12],
                ['3', '301 – 312', 12],
                ['4', '401 – 412', 12],
                ['5', '501 – 512', 12],
                ['6', '601 – 603',  3],
                ['7', '701 – 706',  6],
                ['8', '801 – 806',  6],
            ]
        );
    }
}