<?php


namespace Database\Seeders;



use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(TipUslugeSeeder::class);
        $this->call(TipKlijentaSeeder::class);
        $this->call(DuzinaKoseSeeder::class);
        $this->call(KategorijaFrizerSeeder::class);
        $this->call(FrizerSeeder::class);
        $this->call(KlijentSeeder::class);
        $this->call(CenovnikSeeder::class);
        $this->call(TerminSeeder::class);
        $this->call(CenovnikTerminSeeder::class);










    }
}
