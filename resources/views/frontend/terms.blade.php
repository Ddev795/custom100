@extends('frontend.layout')


@section('title', 'Privacy Policy & Terms')

@section('content')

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

     /* Center container */
    .privacy-container {
        max-width: 800px;
        margin: 50px auto;
        padding: 30px;
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.8;
    }

    /* Title styling */
    .privacy-container h2 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 2em;
        color: #333;
    }

    /* Horizontal line styling */
    .privacy-container hr {
        border: none;
        border-top: 2px solid #eee;
        margin-bottom: 25px;
    }

    /* Paragraph styling */
    .privacy-container div {
        text-align: justify;
        font-size: 1rem;
        color: #555;
    }

    /* Responsive adjustments */
    @media (max-width: 600px) {
        .privacy-container {
            padding: 20px;
            margin: 20px;
        }

        .privacy-container h2 {
            font-size: 1.5em;
        }
    }


</style>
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

<div class="privacy-container">
    <h2>terms & Condition</h2>
    <hr>
    <div>
        {!! $privacyData->terms_conditions ?? '<p>Privacy Policy not available yet.</p>' !!}
    </div>
</div>

@endsection
