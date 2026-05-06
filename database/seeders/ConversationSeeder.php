<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\conversation;

class ConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supervisorIds = [1,2,3,4];
        $memberIds = [1,2,3,4];

        $conversations = [
            ['name' => 'General'],
            ['name' => 'L1 Licence'],
            ['name' => 'L2 Licence'],
            ['name' => 'L3 Licence'],
            ['name' => 'Professors'],
            ['name' => 'Graduates'],
        ];

        foreach ($conversations as $conv) {
            $createdConv = conversation::create($conv);
            $createdConv->supervisors()->attach($supervisorIds);

            // Add supervisors as members as well, and add other members
            $createdConv->users()->attach($memberIds);
        }
    }
}
