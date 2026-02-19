<?php

namespace App\Http\Controllers\pages;

use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class HomePage extends Controller
{
  public function privacy(){
    $privacyData = DB::table('privacy_policies')->first();

     $hero = Hero::latest()->first();
    $image = DB::table('location')->first();
   $locations = DB::table('location')->first();
        $allLocations = json_decode($locations->locations, true);

    $customCss = DB::table('themecss')->first();
    $customCss->locationcss = json_decode($customCss->locationcss, true);

    return view('frontend.privacy',compact('customCss', 'image','locations', 'hero', 'allLocations','privacyData'));
  }

  public function terms(){
    $privacyData = DB::table('privacy_policies')->first();
    $hero = Hero::latest()->first();
    $image = DB::table('location')->first();
   $locations = DB::table('location')->first();
        $allLocations = json_decode($locations->locations, true);

    $customCss = DB::table('themecss')->first();
    $customCss->locationcss = json_decode($customCss->locationcss, true);

    return view('frontend.terms',compact('customCss', 'image','locations', 'hero', 'allLocations','privacyData'));
  }

  public function index()
  {
    $hero = Hero::latest()->first();
    $customCss = DB::table('themecss')->first();
    $customCss->front_page = json_decode($customCss->front_page, true);
 
    return view('frontend.home', compact('hero', 'customCss'));
  }
  public function location()
  {

    $hero = Hero::latest()->first();
    $image = DB::table('location')->first();
   $locations = DB::table('location')->first();
        $allLocations = json_decode($locations->locations, true);

    $customCss = DB::table('themecss')->first();
    $customCss->locationcss = json_decode($customCss->locationcss, true);





    return view('frontend.location', compact('customCss', 'image','locations', 'hero', 'allLocations'));}
}
