<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            "name" =>  "Mostafa M Elshehawey",
            "email" => "mostafa@gmail.com",
            "phone" => "01095766001",
            "address" => "Gharbia , Elmahalla Elkubra",
            "role" => 'superAdmin',
            "password" => bcrypt("12345689"),
        ]);
    }
}
