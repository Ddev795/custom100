<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('location')->insert([
            'id' => 1,
            'locations' => json_encode([
                [
                    'title' => 'test location',
                    'short_add' => 'abc xyz',
                    'map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2482.582543945091!2d-0.11153442317941488!3d51.52087430971867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48761bfff3200765%3A0x68c5f548ef10fdd!2sMapServe!5e0!3m2!1sen!2s!4v1770245350815!5m2!1sen!2s',
                    'location_img' => 'uploads/locations/1770245404_Group-3444.png',
                    'show_map' => false,
                ]
            ]),
            'slider_image' => 'uploads/locations/1765894501_HikaruFunnellPhotography-PeckwaterBrands-MenuItemHeroes&Banners-03-01-25-57.jpg',
            'created_at' => '2025-11-14 15:51:11',
            'updated_at' => '2026-02-04 22:51:03',
            'locationcss' => null,
        ]);
    }
}
