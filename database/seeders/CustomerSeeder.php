<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $today = Carbon::now()->format('dmY');

        for ($i = 1; $i <= 5; $i++) {
            $id = $today . str_pad($i, 3, '0', STR_PAD_LEFT);

            Customer::create([
                'user_id' => $id,
                'name' => "Customer $i",
                'email' => "customer$i@example.com",
                'status' => $i % 2 == 0 ? 'LOYAL CUSTOMER' : 'NEW CUSTOMER',
            ]);
        }
    }
}
