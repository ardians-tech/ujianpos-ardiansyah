<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ujianPos extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');


        for ($i = 1; $i <= 100; $i++) {
            DB::table('suppliers')->insert([
                'name'    => $faker->company,
                'address' => $faker->address,
                'phone'   => $faker->phoneNumber,
                'email'   => $faker->unique()->companyEmail,
            ]);
        }


        $supplierIds = DB::table('suppliers')->pluck('id')->toArray();


        for ($i = 1; $i <= 200; $i++) {
            DB::table('sales')->insert([

                'id'          => 2000 + $i,
                'supplier_id' => $faker->randomElement($supplierIds),
                'total'       => $faker->numberBetween(10, 1000), 
            ]);
        }
    }
}
