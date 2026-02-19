@extends('frontend.layout')

<style>
  .mainfontcustom {
    font-size: {{ $customCss->locationcss['slider']['main_font_size'] }}px !important;
    color: {{ $customCss->locationcss['slider']['main_font_color'] }} !important;
  }
  .mainsubtitle {
    font-size: {{ $customCss->locationcss['slider']['subtitle_font_size'] }}px !important;
    color: {{ $customCss->locationcss['slider']['subtitle_font_color'] }} !important;
  }
  .mainbutton {
    background-color: {{ $customCss->locationcss['slider']['button_color'] }} !important;
    color: {{ $customCss->locationcss['slider']['button_text_color'] }} !important;
    font-size: {{ $customCss->locationcss['slider']['button_text_size'] }}px !important;
  }
  .mainbutton:hover {
    background-color: {{ $customCss->locationcss['slider']['button_hover_color'] }} !important;
  }

  .locations-section h3 {
    color: {{ $customCss->locationcss['grid']['heading_text_color'] }} !important;
    font-size: {{ $customCss->locationcss['grid']['Heading_text_size'] }}px !important;
  }
  .locations-section p {
    color: {{ $customCss->locationcss['grid']['paragraph_text_color'] }} !important;
    font-size: {{ $customCss->locationcss['grid']['paragraph_text_size'] }}px !important;
  }
  
  .maingridbutton{
    background-color: {{ $customCss->locationcss['grid']['button_color'] }} !important;
    color: {{ $customCss->locationcss['grid']['button_text_color'] }} !important;
    font-size: {{ $customCss->locationcss['grid']['button_text_size'] }}px !important;
  }
  .maingridbutton:hover {
    background-color: {{ $customCss->locationcss['grid']['button_color_hover'] }} !important;
  }
  .subbutton{
    background-color: {{ $customCss->locationcss['grid']['button_color_sub'] }} !important;
    color: {{ $customCss->locationcss['grid']['button_text_color_sb'] }} !important;
    font-size: {{ $customCss->locationcss['grid']['sub_ssn'] }}px !important;
  }
  .subbutton:hover {
    background-color: {{ $customCss->locationcss['grid']['sub'] }} !important;
  }


</style>

@section('content')
  <!-- Hero Section -->
  <section class="location-hero" style="background-image: url('{{ asset($locations->slider_image) }}');    height: 70vh;">
    <div class="overlay"></div>
   <div class="hero-content " style="margin-top: 87px;">
        <h1 class="mainfontcustom">{!! nl2br(e($hero->title)) !!}</h1>

        @if($hero->subtitle)
            <h2 class="order-text mainsubtitle">{{ $hero->subtitle }}</h2>
        @endif

        <div class="delivery-logos">
          @foreach($hero->buttons as $btn)
            <a target="_blank" href="{{ $btn['url'] }}" class="delivery-btn angled mainbutton custom-buttonpath">
              {{ $btn['name'] }}
            </a>
          @endforeach
        </div>

      </div>
  </section>

@if(!empty($allLocations))
  <!-- Locations Grid -->
  <section id="sectionlocation" class="locations-section" data-aos="fade-up">
    <h2>Our Branches</h2>
    <div class="locations-grid">

      <!-- Location 1 -->
      @foreach ($allLocations as $index => $loc)
        <div class="location-card" id="location{{ $index + 1 }}" data-aos="zoom-in" data-aos-delay="100">

          {{-- IMAGE --}}
          <img src="{{ asset($loc['location_img']) }}" alt="{{ $loc['title'] }}" class="main-image">

          <div class="loc-info">

            {{-- TITLE --}}
            <h3>{{ $loc['title'] }}</h3>

            {{-- SHORT ADDRESS --}}
            <p>{{ $loc['short_add'] }}</p>

            {{-- MAP BUTTON --}}
            @if($loc['show_map'] )
            <a href="#" class="map-btn angle maingridbutton custom-buttonpath" data-map="location{{ $index + 1 }}">
              View on Map
            </a>
            @endif

            {{-- DELIVERY LOGOS (STATIC AGAR SAME HAIN) --}}
            <div class="delivery-logos">
              <a target="_blank" href="https://www.just-eat.co.uk/" class="delivery-btn angled subbutton custom-buttonpath"
                style="padding:12px 8px; font-size:10px;">JUST EAT</a>

              <a target="_blank" href="https://www.ubereats.com/" class="delivery-btn angled subbutton custom-buttonpath"
                style="padding:12px 8px; font-size:10px;">UBER EATS</a>

              <a target="_blank" href="https://deliveroo.co.uk/" class="delivery-btn angled subbutton custom-buttonpath"
                style="padding:12px 8px; font-size:10px;">DELIVEROO</a>
            </div>

          </div>
        </div>
      @endforeach


      <!-- Location 2 -->


      <!-- Location 3 -->

    </div>
  </section>

<style>
    .close-map-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #ffffff;
    color: #333;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: all 0.25s ease;
}

.close-map-btn:hover {
    background: {{$customCss->locationcss['slider']['button_color']}};
    color: #fff;
    transform: scale(1.1);
}

.close-map-btn:active {
    transform: scale(0.95);
}

</style>

  <!-- Google Map Embed -->
<section class="map-section" style="padding-inline: 40px;" data-aos="fade-up" id="map-section">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Visit Us!</h2>
<button id="closeMap" class="close-map-btn" aria-label="Close map">
    ✖
</button>
    </div>

    <div class="map-container" id="mapContainer">
        <iframe id="mainMap"
            src=""
            width="100%" height="400" style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>
@endif
<script>
document.addEventListener("DOMContentLoaded", function () {

    const mainMap = document.getElementById("mainMap");
    const mapSection = document.getElementById("map-section");
    const closeMapBtn = document.getElementById("closeMap");

    // ✅ Sirf show_map true locations ke map_url array me add karo
    const maps = [
        @if(!empty($allLocations))
        @foreach ($allLocations as $loc)
            @if(!empty($loc['show_map']) && $loc['show_map'])
                "{{ $loc['map_url'] }}",
            @endif
        @endforeach
         @endif
    ];

    if (maps.length > 0) {
        // Map show karo
        mapSection.style.display = 'block';
        mainMap.src = maps[0]; // pehla map
        mapSection.scrollIntoView({ behavior: "smooth" });
    } else {
        // Agar koi map nahi hai → map section hide
        mapSection.style.display = 'none';
    }

    // ✅ Optional: Buttons logic
    const mapButtons = document.querySelectorAll(".map-btn");
    mapButtons.forEach((btn, index) => {
        btn.addEventListener("click", function(e) {
            e.preventDefault();

            const btnMapUrl = btn.getAttribute("data-map-url");
            if(btnMapUrl){ 
                mapSection.style.display = 'block';
                mainMap.src = btnMapUrl;
                mapSection.scrollIntoView({ behavior: "smooth" });
            }
        });
    });

    // Close button
    closeMapBtn.addEventListener("click", function () {
        mapSection.style.display = "none";
        mainMap.src = "";
    });

});
</script>




@endsection
