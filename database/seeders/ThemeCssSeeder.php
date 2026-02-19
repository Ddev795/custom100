<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThemeCssSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('themecss')->insert([
            'id' => 1,
            'front_page' => json_encode([
                'slider' => [
                    'main_font_size' => '40',
                    'main_font_color' => '#ffffff',
                    'subtitle_font_size' => '30',
                    'subtitle_font_color' => '#ff9500',
                    'button_color' => '#7fb5d7',
                    'button_hover_color' => '#f8b412',
                    'button_text_color' => '#f2f2f2',
                    'button_text_size' => '20'
                ],
                'marquee' => [
                    'background_color' => '#f8b412',
                    'text_color' => '#ffffff',
                    'text_size' => '40'
                ],
                'about' => [
                    'main_heading_size' => '30',
                    'main_heading_color' => '#080808',
                    'main_heading_span_color' => '#f9b411',
                    'paragraph_text_size' => '25',
                    'paragraph_text_color' => '#000000'
                ],
                'updated' => [
                    'border_style' => 'solid',
                    'bg_color' => '#d0e1f2',
                    'heading_text_color' => '#ffffff',
                    'Heading_text_size' => '20',
                    'paragraph_text_size' => '20',
                    'paragraph_text_color' => '#000000',
                    'button_text_color' => '#000000',
                    'button_color' => '#ffffff',
                    'button_color_hover' => '#faab00',
                    'button_text_size' => '20'
                ]
            ]),
            'created_at' => '2025-11-20 07:23:25',
            'updated_at' => '2026-01-26 12:05:46',
            'locationcss' => json_encode([
                'slider' => [
                    'main_font_size' => '32',
                    'main_font_color' => '#f04924',
                    'subtitle_font_size' => '16',
                    'subtitle_font_color' => '#f04924',
                    'button_color' => '#f9b411',
                    'button_hover_color' => '#d1e2f3',
                    'button_text_color' => '#ffffff',
                    'button_text_size' => '16'
                ],
                'grid' => [
                    'heading_text_color' => '#f9b411',
                    'Heading_text_size' => '14',
                    'paragraph_text_size' => '16',
                    'paragraph_text_color' => '#303030',
                    'button_text_color' => '#ffffff',
                    'button_color' => '#f9b411',
                    'button_color_hover' => '#b2ccdf',
                    'button_text_size' => '16',
                    'button_text_color_sb' => '#ffffff',
                    'button_color_sub' => '#f9b411',
                    'sub' => '#d8e7f5',
                    'sub_ssn' => '10'
                ]
            ])
        ]);
    }
}
