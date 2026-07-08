<?php
namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    public function run()
    {
        $tables = [
            ['table_number' => '1', 'capacity' => 2, 'status' => 'available'],
            ['table_number' => '2', 'capacity' => 4, 'status' => 'available'],
            ['table_number' => '3', 'capacity' => 4, 'status' => 'occupied'],
            ['table_number' => '4', 'capacity' => 6, 'status' => 'reserved'],
            ['table_number' => '5', 'capacity' => 2, 'status' => 'available'],
            ['table_number' => '6', 'capacity' => 8, 'status' => 'available'],
        ];

        foreach ($tables as $table) {
            RestaurantTable::create($table);
        }
    }
}