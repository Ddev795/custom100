<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    protected $fillable = ['title','update_sec','about_section','insta_token','marquee_text', 'subtitle', 'images', 'buttons'];

    protected $casts = [
        'images' => 'array',
        'buttons' => 'array',
         'about_section' => 'array',
         'update_sec' => 'array',
    ];
    
}
