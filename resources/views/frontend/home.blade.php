@extends('frontend.layout')


@section('content')
<style>
  .border{
    border-style: {{ $customCss->front_page['updated']['border_style']  }} !important;
  }
  .color ,.swiper-pagination-bullet{
    background-color: {{ $customCss->front_page['slider']['button_color']  }} !important;
  }
  .mainfontcustom {
    font-size: {{ $customCss->front_page['slider']['main_font_size'] }}px;
    color: {{ $customCss->front_page['slider']['main_font_color'] }};
  }
  .mainsubtitle {
    font-size: {{ $customCss->front_page['slider']['subtitle_font_size'] }}px;
    color: {{ $customCss->front_page['slider']['subtitle_font_color'] }};
  }
  .mainbutton {
    background-color: {{ $customCss->front_page['slider']['button_color'] }};
    color: {{ $customCss->front_page['slider']['button_text_color'] }};
    font-size: {{ $customCss->front_page['slider']['button_text_size'] }}px;
  }
  .mainbutton:hover {
    background-color: {{ $customCss->front_page['slider']['button_hover_color'] }};
  }
  .marquee-section {
    background-color: {{ $customCss->front_page['marquee']['background_color'] }};
    color: {{ $customCss->front_page['marquee']['text_color'] }};
     font-size: {{ $customCss->front_page['marquee']['text_size'] }}px;
  }

  .aboutfontcustom {
    font-size: {{ $customCss->front_page['about']['main_heading_size'] }}px !important;
    color: {{ $customCss->front_page['about']['main_heading_color'] }} !important;
  }
  .aboutfontcustom span {
    color: {{ $customCss->front_page['about']['main_heading_span_color'] }} !important;
  }
.aboutparacustom {
    font-size: {{ $customCss->front_page['about']['paragraph_text_size'] }}px !important;
    color: {{ $customCss->front_page['about']['paragraph_text_color'] }} !important;
  }
.updateheadingcustom {
    font-size: {{ $customCss->front_page['updated']['Heading_text_size'] }}px !important;
    color: {{ $customCss->front_page['updated']['heading_text_color'] }} !important;
  }

  .newsletter {
    background: {{ $customCss->front_page['updated']['bg_color'] }} !important;
   
}
.updateparacustom {
    font-size: {{ $customCss->front_page['updated']['paragraph_text_size'] }}px !important;
    color: {{ $customCss->front_page['updated']['paragraph_text_color'] }} !important;
  }

  .updatedbutton{
    background-color: {{ $customCss->front_page['updated']['button_color'] }} !important;
    color: {{ $customCss->front_page['updated']['button_text_color'] }} !important;
    font-size: {{ $customCss->front_page['updated']['button_text_size'] }}px !important;
  }
  .updatedbutton:hover{
    background-color: {{ $customCss->front_page['updated']['button_color_hover'] }} !important;
  }




 



</style>
 

     


  <section class="hero">
    <div class="swiper heroSwiper">
      <div class="swiper-wrapper">

        @foreach($hero->images as $img)
            <div class="swiper-slide">
                <img src="{{ asset($img) }}" alt="Hero Image">
            </div>
        @endforeach

      </div>

      <!-- Overlay Content -->
      <div class="hero-content ">
        <div style="background:{{ $hero->update_sec['backgorund_color'] }} ; padding: 5px;border-radius: 20px">
        <h1 class="mainfontcustom">{!! nl2br(e($hero->title)) !!}</h1>

        @if($hero->subtitle)
            <h2 class="order-text mainsubtitle">{{ $hero->subtitle }}</h2>
        @endif
</div>
        <div class="delivery-logos">
          @foreach($hero->buttons as $btn)
            <a target="_blank" href="{{ $btn['url'] }}" class="delivery-btn angled mainbutton custom-buttonpath">
              {{ $btn['name'] }}
            </a>
          @endforeach
        </div>

      </div>

      <div class="swiper-pagination"></div>
    </div>
</section>




  <!-- Product Slider Section -->



  <!-- Funky Marquee -->
@if(!empty($hero->marquee_text))
    <section class="marquee-section">
        <marquee>{{ $hero->marquee_text }}</marquee>
    </section>
@endif


  <!-- About Section -->
 <section class="about-section"id="aboutsection" data-aos="fade-up">
    <div class="about-content">
        <div class="about-text">
             <h2>
                {{ $hero->about_section['main_heading']  }}
            </h2> 

            <p class="aboutparacustom">
                {!! $hero->about_section['first_paragraph']  !!}
            </p>

            <p class="aboutparacustom">
                {!! $hero->about_section['second_paragraph']  !!}
            </p>

           
        </div>

        <div class="about-image" data-aos="zoom-in">
            <img src="{{ $hero->about_section['image']}}" alt="Funky Bites About">
        </div>
    </div>
</section>





  <!-- Instagram Feed -->
  <section class="instagram-feed" data-aos="slide-up">
    <h2>Follow us on Instagram</h2>
    <div class="swiper instaSwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="assets/insta1.jpg" alt="Insta Post 1"></div>
        <div class="swiper-slide"><img src="assets/insta2.jpg" alt="Insta Post 2"></div>
        <div class="swiper-slide"><img src="assets/insta3.jpg" alt="Insta Post 3"></div>
        <div class="swiper-slide"><img src="assets/insta4.jpg" alt="Insta Post 4"></div>
      </div>

    </div>
  </section>

  <script>
     let instaToken = "{{ $hero->insta_token }}";
    fetch(`https://graph.instagram.com/me/media?fields=id,caption,media_url,permalink,thumbnail_url&access_token=${instaToken}`)
       
      .then(res => res.json())
      .then(data => {
          console.log(data);
        const swiperWrapper = document.querySelector('.instaSwiper .swiper-wrapper');
        swiperWrapper.innerHTML = ''; 
        data.data.forEach(post => {
          const slide = document.createElement('div');
          slide.classList.add('swiper-slide');
          slide.innerHTML = `
        <a href="${post.permalink}" target="_blank">
          <img src="${post.media_url}" alt="${post.caption || 'Instagram Post'}">
        </a>
      `;
          swiperWrapper.appendChild(slide);
        });

        // Reinitialize swiper
        new Swiper('.instaSwiper', {
          slidesPerView: 4,
          spaceBetween: 10,
          loop: true,
          autoplay: {
            delay: 2500
          },
          breakpoints: {
            640: {
              slidesPerView: 2
            },
            1024: {
              slidesPerView: 4
            }
          }
        });
      })
      .catch(console.error);
  </script>

  <!-- Newsletter Section -->
  <section class="newsletter border" data-aos="slide-up">
    <h2 class="updateheadingcustom">{{ $hero->update_sec['main_heading'] }}</h2>
    <p class="updateparacustom">{{ $hero->update_sec['sub_heading'] }}</p>
    <form>
      <input type="email" placeholder="Enter your email" required>
      <button class="updatedbutton custom-buttonpath" type="submit">Subscribe</button>
    </form>
  </section>
@endsection
