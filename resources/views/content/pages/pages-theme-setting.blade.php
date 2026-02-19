@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'slider')

@section('content')

  <div class="card mb-6">




    <form action="{{ route('themesetting.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
      @csrf

      <h6>Slider</h6>
      <hr>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Main Text Font Sizes</label>
          <input type="number" name="slider[main_font_size]" class="form-control"
            value="{{ old('slider.main_font_size', $frontPage['slider']['main_font_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Main Text Font Color</label>
          <input type="color" name="slider[main_font_color]" class="form-control"
            value="{{ old('slider.main_font_color', $frontPage['slider']['main_font_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Subtitle Font Size</label>
          <input type="number" name="slider[subtitle_font_size]" class="form-control"
            value="{{ old('slider.subtitle_font_size', $frontPage['slider']['subtitle_font_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Subtitle Font Color</label>
          <input type="color" name="slider[subtitle_font_color]" class="form-control"
            value="{{ old('slider.subtitle_font_color', $frontPage['slider']['subtitle_font_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Button Color</label>
          <input type="color" name="slider[button_color]" class="form-control"
            value="{{ old('slider.button_color', $frontPage['slider']['button_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Button hover Color</label>
          <input type="color" name="slider[button_hover_color]" class="form-control"
            value="{{ old('slider.button_hover_color', $frontPage['slider']['button_hover_color'] ?? '#ffffff') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Button Text Color</label>
          <input type="color" name="slider[button_text_color]" class="form-control"
            value="{{ old('slider.button_text_color', $frontPage['slider']['button_text_color'] ?? '#ffffff') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Button Text size</label>
          <input type="number" name="slider[button_text_size]" class="form-control"
            value="{{ old('slider.button_text_size', $frontPage['slider']['button_text_size'] ?? '#ffffff') }}" />
        </div>
      </div>
      <hr>
      <h6>Marquee</h6>
      <hr>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Background Color</label>
          <input type="color" name="marquee[background_color]" class="form-control"
            value="{{ old('marquee.background_color', $frontPage['marquee']['background_color'] ?? '#ffffff') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Text Color</label>
          <input type="color" name="marquee[text_color]" class="form-control"
            value="{{ old('marquee.text_color', $frontPage['marquee']['text_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Text Size</label>
          <input type="number" name="marquee[text_size]" class="form-control"
            value="{{ old('marquee.text_size', $frontPage['marquee']['text_size'] ?? 14) }}" />
        </div>
      </div>
      <hr>
      <h6>About</h6>
      <hr>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Main Heading Size</label>
          <input type="number" name="about[main_heading_size]" class="form-control"
            value="{{ old('about.main_heading_size', $frontPage['about']['main_heading_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Main Heading Color</label>
          <input type="color" name="about[main_heading_color]" class="form-control"
            value="{{ old('about.main_heading_color', $frontPage['about']['main_heading_color'] ?? '#000000') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Main Heading Span Color</label>
          <input type="color" name="about[main_heading_span_color]" class="form-control"
            value="{{ old('about.main_heading_span_color', $frontPage['about']['main_heading_span_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Paragraph Text Size</label>
          <input type="number" name="about[paragraph_text_size]" class="form-control"
            value="{{ old('about.paragraph_text_size', $frontPage['about']['paragraph_text_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Paragraph Text Color</label>
          <input type="color" name="about[paragraph_text_color]" class="form-control"
            value="{{ old('about.paragraph_text_color', $frontPage['about']['paragraph_text_color'] ?? '#000000') }}" />
        </div>

<style>
  .border-select {
  width: 100%;
  padding: 10px 14px;
  border-radius: 8px;
  border: 1.5px solid #ccc;
  font-size: 14px;
  outline: none;
  transition: 0.3s;
  background-color: #fff;
}

.border-select:focus {
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
}

.border-preview {
  margin-top: 15px;
  padding: 20px;
  text-align: center;
  border-width: 3px;
  border-style: solid;
  border-color: #333;
  border-radius: 6px;
  transition: 0.3s;
  font-weight: 500;
}

</style>

        <hr>
      <h6>Stay Updated</h6>
      <hr>

    <div class="col-md-6">
  <label class="form-label">Border Style</label>

  <select name="updated[border_style]" class="border-select">
    @php
        $borderStyle = old(
            'updated.border_style',
            $frontPage['updated']['border_style'] ?? 'solid'
        );
    @endphp

    <option value="solid"  {{ $borderStyle == 'solid' ? 'selected' : '' }}>Solid</option>
    <option value="dashed" {{ $borderStyle == 'dashed' ? 'selected' : '' }}>Dashed</option>
    <option value="dotted" {{ $borderStyle == 'dotted' ? 'selected' : '' }}>Dotted</option>
    <option value="double" {{ $borderStyle == 'double' ? 'selected' : '' }}>Double</option>
    <option value="groove" {{ $borderStyle == 'groove' ? 'selected' : '' }}>Groove</option>
    <option value="ridge"  {{ $borderStyle == 'ridge' ? 'selected' : '' }}>Ridge</option>
    <option value="inset"  {{ $borderStyle == 'inset' ? 'selected' : '' }}>Inset</option>
    <option value="outset" {{ $borderStyle == 'outset' ? 'selected' : '' }}>Outset</option>
  </select>
</div>

<script>
  const select = document.getElementById('borderStyleSelect');
  const preview = document.getElementById('borderPreview');

  select.addEventListener('change', function () {
    preview.style.borderStyle = this.value;
  });
</script>

      <div class="col-md-6">
        <label class="form-label">Section Backgroud Color</label>
        <input type="color" name="updated[bg_color]" class="form-control"
          value="{{ old('updated.bg_color', $frontPage['updated']['bg_color'] ?? '#000000') }}" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Heading Text Color</label>
        <input type="color" name="updated[heading_text_color]" class="form-control"
          value="{{ old('updated.heading_text_color', $frontPage['updated']['heading_text_color'] ?? '#000000') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Heading Text Size</label>
        <input type="number" name="updated[Heading_text_size]" class="form-control"
          value="{{ old('updated.Heading_text_size', $frontPage['updated']['Heading_text_size'] ?? '') }}" />
      </div>


       <div class="col-md-6">
          <label class="form-label">Paragraph Text Size</label>
          <input type="number" name="updated[paragraph_text_size]" class="form-control"
            value="{{ old('updated.paragraph_text_size', $frontPage['updated']['paragraph_text_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Paragraph Text Color</label>
          <input type="color" name="updated[paragraph_text_color]" class="form-control"
            value="{{ old('updated.paragraph_text_color', $frontPage['updated']['paragraph_text_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Button Text Color</label>
          <input type="color" name="updated[button_text_color]" class="form-control"
            value="{{ old('updated.button_text_color', $frontPage['updated']['button_text_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Button Color</label>
          <input type="color" name="updated[button_color]" class="form-control"
            value="{{ old('updated.button_color', $frontPage['updated']['button_color'] ?? '#000000') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Button Hover Color</label>
          <input type="color" name="updated[button_color_hover]" class="form-control"
            value="{{ old('updated.button_color_hover', $frontPage['updated']['button_color_hover'] ?? '#000000') }}" />
        </div>

        
       <div class="col-md-6">
          <label class="form-label">Button text Size</label>
          <input type="number" name="updated[button_text_size]" class="form-control"
            value="{{ old('updated.button_text_size', $frontPage['updated']['button_text_size'] ?? '') }}" />
        </div>


        
      </div>

      

      <div class="pt-6">
        <button type="submit" class="btn btn-primary me-4">Submit</button>
        <button type="reset" class="btn btn-label-secondary">Cancel</button>
      </div>
    </form>





  </div>
@endsection
