<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Household;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Default password is "password" — change both after first login.
        User::factory()->create(['name' => 'Administrator', 'email' => 'admin@example.com', 'role' => Role::Admin]);
        User::factory()->create(['name' => 'Staff', 'email' => 'staff@example.com', 'role' => Role::Staff]);

        // 15 households of 1–5 members each, plus a few residents with no household.
        foreach (range(1, 15) as $i) {
            $household = Household::create([
                'household_no' => sprintf('HH-%04d', $i),
                'purok' => 'Purok '.fake()->numberBetween(1, 7),
            ]);
            $members = Resident::factory(fake()->numberBetween(1, 5))->create([
                'household_id' => $household->id,
                'purok' => $household->purok,
                'relationship_to_head' => 'Child',
            ]);
            $members->first()->update(['relationship_to_head' => 'Head', 'birthdate' => fake()->dateTimeBetween('-80 years', '-25 years')]);
        }

        Resident::factory(10)->create();
    }
}
