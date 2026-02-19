<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TableBasicSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('table_basic_setup')->insert([
            'id' => 1,
            'site_name' => 'Flip The Bird',
            'site_logo' => 'img/1765894071_Flip the Bird Logo_Favicon.png',
            'css' => json_encode([
                'button_color' => '#000000',
                'button_size' => '15',
                'nav_hover_color' => '#13b4b1',
                'footer_background' => '#c4bfbf'
            ]),
            'created_at' => '2025-11-25 07:43:14',
            'updated_at' => '2026-01-26 12:02:13',
            'main_font' => 'Inter',
            'sec_font' => 'cooper black',
            'button_style' => 'polygon(0% 0, 100% 0, 100%100%, 0 100%)',
            'favicon' => 'img/1766484209_favicon.png'
        ]);
    }
}
