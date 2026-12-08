<?php

namespace Database\Seeders;

use App\Models\EventGateStaff;
use Illuminate\Database\Seeder;

class EventGateStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EventGateStaff::factory()->count(5)->create();
    }
}