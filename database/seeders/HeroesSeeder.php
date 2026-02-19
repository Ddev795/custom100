<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('heroes')->insert([
            'id' => 1,
            'title' => null,
            'subtitle' => null,
            'marquee_text' => null,
            'images' => json_encode([
                "images/heroes/1769096150_peckwater-flipthebird-websiteheros-v1-01.jpg",
                "images/heroes/1769096150_peckwater-flipthebird-websiteheros-v1-03.jpg",
                 "images/heroes/1769096150_peckwater-flipthebird-websiteheros-v1-04.jpg"
            ]),
            'buttons' => json_encode([
                [
                    "name" => "UberEats",
                    "url" => "https://www.ubereats.com"
                ]
            ]),
            'update_sec' => json_encode([
                "main_heading" => null,
                "sub_heading" => null,
                "backgorund_color" => "rgba(0, 0, 0, 0)"
            ]),
            'insta_token' => null,
            'about_section' => json_encode([
                "main_heading" => "Chicken with Attitude",
                "first_paragraph" => "Flip The Bird was built for people who want real flavour, real texture, and real satisfaction. Just juicy, golden, perfectly seasoned chicken cooked fresh and served hot.\r\nEvery order is made to deliver that moment when the crunch lands and the flavour follows. Loud. Crispy. Unapologetically good.",
                "second_paragraph" => "Choose from our crispy strip burgers, crunchy wraps or satisfying tenders for when your chicken craving hits.",
                "image" => "images/about/1765894226_HikaruFunnellPhotography-PeckwaterBrands-MenuItemHeroes&Banners-03-01-25-55.jpg"
            ]),
            'created_at' => '2025-11-10 07:48:50',
            'updated_at' => '2026-01-29 10:36:49'
        ]);
    }
}
