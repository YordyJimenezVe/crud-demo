<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Demo Employee',
            'email' => 'employee@demo.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        $clients = Client::factory(20)->create();
        $employees = Employee::factory(10)->create();

        Order::factory(50)->make()->each(function ($order) use ($clients, $employees) {
            $order->client_id = $clients->random()->id;
            $order->employee_id = $employees->random()->id;
            $order->save();
        });
    }
}
