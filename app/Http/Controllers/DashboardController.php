<?php

namespace App\Http\Controllers;

use App\Models\BasicSetup;
use App\Http\Controllers\Controller;

use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{

    public function privacyStore(Request $request)
    {
        $request->validate([
            'privacy_policy' => 'required|string',
            'terms_conditions' => 'required|string',
        ]);

        // Check if a record already exists
        $existing = DB::table('privacy_policies')->first();

        if ($existing) {
            // Update existing record
            DB::table('privacy_policies')->where('id', $existing->id)->update([
                'privacy_policy' => $request->privacy_policy,
                'terms_conditions' => $request->terms_conditions,
                'updated_at' => now(),
            ]);
        } else {
            // Insert new record
            DB::table('privacy_policies')->insert([
                'privacy_policy' => $request->privacy_policy,
                'terms_conditions' => $request->terms_conditions,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Privacy Policy & Terms saved successfully!');
    }
    public function privacy()
    {
        // Fetch the first (and only) record from privacy_policies table
        $frontPage = DB::table('privacy_policies')->first();

        // Pass it to the view
        return view('content.pages.privacy-terms', [
            'frontPage' => $frontPage
        ]);
    }

    public function basicSetupStore(Request $request)
    {
        $request->validate([
            'site_name' => 'required|max:255',
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'site_logo' => 'nullable',
            'header.button_color' => 'nullable|string',
            'header.button_size' => 'nullable|string',
            'header.nav_hover_color' => 'nullable|string',
            'header.footer_backgroung' => 'nullable|string',
            'button_style' => 'nullable|string',
        ]);

        // Check if a record already exists
        $setup = DB::table('table_basic_setup')->first();


        $data = [
            'site_name' => $request->site_name,
            'css' => json_encode($request->header),
            'main_font' => $request->heading_font,
            'sec_font' => $request->body_font,
            'button_style' => $request->button_style,
            'updated_at' => now(),
        ];

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            // Delete old logo if exists
            if ($setup && $setup->site_logo && file_exists(public_path('img/' . basename($setup->site_logo)))) {
                unlink(public_path('img/' . basename($setup->site_logo)));
            }

            $file = $request->file('site_logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);

            // Store only relative path
            $data['site_logo'] = 'img/' . $filename;
        }

          if ($request->hasFile('favicon')) {

        if ($setup && $setup->favicon && file_exists(public_path($setup->favicon))) {
            unlink(public_path($setup->favicon));
        }

        $favicon = $request->file('favicon');
        $faviconName = time().'_favicon.'.$favicon->getClientOriginalExtension();
        $favicon->move(public_path('img'), $faviconName);

        $data['favicon'] = 'img/'.$faviconName;
    }


        if ($setup) {
            // Update existing record
            DB::table('table_basic_setup')->where('id', $setup->id)->update($data);
        } else {
            // Insert new record
            $data['created_at'] = now();
            DB::table('table_basic_setup')->insert($data);
        }

        return back()->with('success', 'Settings saved successfully!');
    }



    public function basicSetup()
    {

        $setup = DB::table('table_basic_setup')->first();


        $setupcss = $setup ? json_decode($setup->css, true) : [];




        return view('content.pages.basic-setup', compact('setup', 'setupcss'));
    }
    public function locationCssstore(Request $request)
    {


        $data = $request->only(['slider', 'grid']);

        // Agar pehle se record exist karta hai, update kar do
        $theme = DB::table('themecss')->first();

        if ($theme) {
            DB::table('themecss')->where('id', $theme->id)->update([
                'locationcss' => json_encode($data),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('themecss')->insert([
                'locationcss' => json_encode($data),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Location CSS settings saved successfully!');
    }

    public function themeSettingStore(Request $request)
    {

        $data = $request->only(['slider', 'marquee', 'about', 'instagram', 'updated']);


        $theme = DB::table('themecss')->first();

        if ($theme) {
            DB::table('themecss')->where('id', $theme->id)->update([
                'front_page' => json_encode($data),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('themecss')->insert([
                'front_page' => json_encode($data),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Theme settings saved successfully!');
    }
    public function themeSetting()
    {
        $theme = DB::table('themecss')->first();

        // JSON decode kar ke array banayenge
        $frontPage = $theme ? json_decode($theme->front_page, true) : [];

        return view('content.pages.pages-theme-setting', compact('frontPage'));
    }
    public function locationCss()
    {


        $locationcss = DB::table('themecss')->first();

        // JSON decode kar ke array banayenge
        $frontPage = $locationcss ? json_decode($locationcss->locationcss, true) : [];


        return view('content.pages.location-css', compact('frontPage'));
    }
    public function index()
    {
        return view('content.pages.pages-home');
    }

    public function slider()
    {
        $hero = Hero::first();
        return view('content.pages.slider', compact('hero'));
    }
    public function location()
    {

        $allLocation = DB::table('location')->first();
        $sliderimage = DB::table('location')->first();




        $raw = $allLocation->locations;

        $firstDecode = json_decode($raw, true);

        $allLocations = is_string($firstDecode)
            ? json_decode($firstDecode, true)
            : $firstDecode;


        return view('content.pages.location', compact('allLocations', 'sliderimage'));
    }
    public function locationStore(Request $request)
    {
        
       
        // VALIDATION
        $request->validate([
            'locationpageimage' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'title.*' => 'nullable|string',
            'short_add.*' => 'required|string',
            'map_url.*' => 'nullable|string',
            'location_img.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        // Fetch existing DB record
        $exists = DB::table('location')->where('id', 1)->first();
        $oldLocations = $exists ? json_decode($exists->locations, true) : [];

        $locations = [];

    if( $request->title){
    foreach ($request->title as $index => $t) {

        // Old image logic
        $oldImage = $oldLocations[$index]['location_img'] ?? null;
        $imgPath = $oldImage;

        if ($request->hasFile("location_img.$index")) {
            $file = $request->file("location_img.$index");
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/locations'), $filename);
            $imgPath = 'uploads/locations/' . $filename;
        }

        // ✅ Checkbox logic
        // Agar checkbox check hua → 1, nahi → 0
        $showMap = in_array($index, array_keys($request->show_map ?? [])) ? true : false;

        $locations[] = [
            'title' => $request->title[$index],
            'short_add' => $request->short_add[$index],
            'map_url' => $request->map_url[$index] ?? null,
            'location_img' => $imgPath,
            'show_map' => $showMap, // ye field add kar di
        ];
    }
}

        

        // LOCATION PAGE IMAGE (MAIN SLIDER IMAGE)
        $locationPageImagePath = $exists->slider_image ?? null;

        if ($request->hasFile('locationpageimage')) {
            $file = $request->file('locationpageimage');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/locations'), $filename);
            $locationPageImagePath = 'uploads/locations/' . $filename;
        }

        // UPDATE OR INSERT RECORD
        if ($exists) {
            DB::table('location')->where('id', 1)->update([
                'locations' => json_encode($locations),
                'slider_image' => $locationPageImagePath,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('location')->insert([
                'id' => 1,
                'locations' => json_encode($locations),
                'slider_image' => $locationPageImagePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'All locations saved successfully!');
    }







    public function heroStore(Request $request)
    {
        // Validation
        $request->validate([
            'backgorund_color' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'insta_token' => 'nullable',
            'button_text.*' => 'nullable|string|max:100',
            'button_link.*' => 'nullable|url|max:255',
            'marquee' => 'nullable',
            'update_main_heading' => 'nullable',
            'update_sub_heading' => 'nullable',
            'about_main_heading' => 'nullable|string|max:255',
            'first_about_paragraph' => 'nullable|string',
            'second_about_paragraph' => 'nullable|string',
            'about_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $hero = Hero::find(1);

        // --- HANDLE HERO IMAGES ---
        // Get old images or empty array
        $oldImages = $hero ? $hero->images : [];

        $newImages = [];

        // If new files uploaded
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/heroes'), $filename);
                $newImages[] = 'images/heroes/' . $filename;
            }
        }


        if ($newImages) {
            if (count($newImages) === 3) {
                // Full replace
                $finalImages = $newImages;
            } else {
                // Merge new with old
                $finalImages = array_slice(array_merge($newImages, $oldImages), 0, 3);
            }
        } else {
            // No new ⇒ keep old
            $finalImages = $oldImages;
        }

        // --- BUTTONS ---
        $buttons = [];
        if ($request->button_text && $request->button_link) {
            foreach ($request->button_text as $i => $text) {
                if ($text && $request->button_link[$i]) {
                    $buttons[] = [
                        'name' => $text,
                        'url' => $request->button_link[$i],
                    ];
                }
            }
        }

        // --- ABOUT IMAGE ---
        $aboutImage = $hero && isset($hero->about_section['image']) ? $hero->about_section['image'] : null;

        if ($request->hasFile('about_image')) {
            $filename = time() . '_' . $request->file('about_image')->getClientOriginalName();
            $request->file('about_image')->move(public_path('images/about'), $filename);
            $aboutImage = 'images/about/' . $filename;
        }

        $aboutSection = [
            'main_heading' => $request->about_main_heading,
            'first_paragraph' => $request->first_about_paragraph,
            'second_paragraph' => $request->second_about_paragraph,
            'image' => $aboutImage,
        ];

        $update_sec = [
            'main_heading' => $request->update_main_heading,
            'sub_heading' => $request->update_sub_heading,
            'backgorund_color' => $request->backgorund_color,
        ];
       

        Hero::updateOrCreate(
            ['id' => 1],
            [
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'images' => $finalImages,
                'buttons' => $buttons,
                'marquee_text' => $request->marquee,
                'about_section' => $aboutSection,
                'insta_token' => $request->insta_token,
                'update_sec' => $update_sec,
            ]
        );

        return back()->with('success', 'Hero section saved successfully!');
    }
}
