<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRecords = [
            'id'=> 1,
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'mobile' => '09078601',
            'type' => 'admin',
            'img' => 'momi.jpg',
            'password' =>  Hash::make("1234"),
            'status'=> 0,
        ];

        Admin::insert($adminRecords);
    }
}
