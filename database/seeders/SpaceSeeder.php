<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\space;
use App\Models\conversation;

class SpaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spaceNames = [
            'الأخبار',
            'المصادر التعليمية',
            'المناقشات'
        ];

        $conversations = conversation::all();

        foreach ($conversations as $conversation) {
            foreach ($spaceNames as $name) {
                space::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'name' => $name,
                ]);
            }
        }
    }
}
