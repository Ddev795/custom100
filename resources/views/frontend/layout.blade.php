
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $setup->site_name ?? 'Default Site Name'  }}</title>
   @if(!empty($basicSetup->favicon))
        <link rel="icon" type="image/png" href="{{ asset($basicSetup->favicon) }}">
    @endif
 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

  @php
    $setting = \Illuminate\Support\Facades\DB::table('table_basic_setup')->first();
@endphp
   <link href="https://fonts.googleapis.com/css2?family={{ $setting->main_font }}&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family={{ $setting->sec_font }}&display=swap" rel="stylesheet">

   @vite(['resources/js/frontend.js', 'resources/css/frontend.css'])
   <style>
    h1,h2,h3,h4,h5,h6 {
        font-family: '{{ $setting->main_font }}', sans-serif !important;
    }

    body,p,span,li,a {
        font-family: '{{ $setting->sec_font }}', sans-serif !important;
    }
</style>

</head>

  @php
    $headerCss = $setup ? json_decode($setup->css, true) : [];
@endphp

<style>
    .site-footer {
        background-color: {{ $headerCss['footer_background'] ?? '#fff' }} !important;
    }
    header nav a:hover {
        color: {{ $headerCss['nav_hover_color'] ?? '#000' }} !important;
    }
    header button {
        color: {{ $headerCss['button_color'] ?? '#fff' }} !important;
        font-size: {{ $headerCss['button_size'] ?? '16px' }} !important;
    }
    p {
        font-family: '{{ $setup->sec_font ?? 'Arial, sans-serif' }}', sans-serif !important;
    }
    h1, h2, h3, h4, h5, h6 {
        font-family: '{{ $setup->main_font ?? 'Arial, sans-serif' }}', sans-serif !important;
    }
    header .order-btn {
        background-color: {{ $headerCss['button_color'] ?? '#fff' }} !important;
        font-size: {{ $headerCss['button_size'] ?? '16px' }} !important;
    }
    .custom-buttonpath {
        clip-path: {{ $setup->button_style ?? 'polygon(8% 0, 100% 0, 92% 100%, 0 100%)' }} !important;
    }

</style>
<body>
  <!-- Header -->
 <header class="site-header">
  <div class="nav-container">
    <nav class="menu left">
      <ul>
        <li><a href="{{ url('/') }}#aboutsection">About</a></li>
        <!-- <li><a href="#">Menu</a></li> -->
        <li><a href="{{ route('location') }}">Location</a></li>
      </ul>
    </nav>

    <div class="logo"><a href="{{url('/')}}">
      <img src="{{ isset($setup->site_logo) ? asset($setup->site_logo) : asset('assets/frontend/sincitylogo.png') }}" alt="logo"></a>
      
    </div>

    <div class="menu right">
      <ul>
      
        <li><a href="{{ route('location') }}#sectionlocation" class="order-btn custom-buttonpath">Order Now</a></li>
      </ul>
    </div>
  </div>
</header>



 @yield('content')


 <!-- Footer -->
  <footer class="site-footer">
    <div class="footer-left">
      <div class="footer-logo"><img height="80" src="{{ isset($setup->site_logo) ? asset($setup->site_logo) : asset('assets/frontend/sincitylogo.png') }}" alt="logo"></div>
      <ul class="footer-menu">
        <li><a href="#aboutsection">About</a></li>
       
        <li><a href="{{ route('location') }}">Locations</a></li>
      </ul>
    </div>
    <div class="footer-right">
      <a href="{{ route('privacy') }}">Privacy Policy</a> | <a href="{{ route('terms') }}">Terms & Conditions</a>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="script.js"></script>
   <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
