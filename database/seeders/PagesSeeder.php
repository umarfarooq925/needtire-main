<?php

namespace Database\Seeders;

use App\Models\Pages;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pages[] = [
            'id'=> 1,
            'title' => 'Return Policy',
            'slug' => Str::slug('Return Policy'),
           
            'status'=> 1,
        ];

        $pages[] = [
            'id'=> 2,
            'title' => 'Privacy Policy',
            'slug' => Str::slug('Privacy Policy'),
           
            'status'=> 1,
        ];

        $pages[] = [
            'id'=> 3,
            'title' => 'Terms of Use',
            'slug' => Str::slug('Terms of Use'),
           
            'status'=> 1,
        ];

        $pages[] = [
            'id'=> 4,
            'title' => 'About Us',
            'slug' => Str::slug('About Us'),
           
            'status'=> 1,
        ];

        Pages::insert($pages);
    }
}
