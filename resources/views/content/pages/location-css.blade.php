@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'slider')

@section('content')

  <div class="card mb-6">


 

    <form action="{{ route('locationcss.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
      @csrf

      <h6>Slider</h6>
      <hr>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Main Text Font Size</label>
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
      <h6>Locations</h6>
      <hr>
      
      
      <div class="row g-6">
         <div class="col-md-6">
        <label class="form-label">Heading Text Color</label>
        <input type="color" name="grid[heading_text_color]" class="form-control"
          value="{{ old('grid.heading_text_color', $frontPage['grid']['heading_text_color'] ?? '#000000') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Heading Text Size</label>
        <input type="number" name="grid[Heading_text_size]" class="form-control"
          value="{{ old('grid.Heading_text_size', $frontPage['grid']['Heading_text_size'] ?? '') }}" />
      </div>


      <div class="col-md-6">
          <label class="form-label">Paragraph Text Size</label>
          <input type="number" name="grid[paragraph_text_size]" class="form-control"
            value="{{ old('grid.paragraph_text_size', $frontPage['grid']['paragraph_text_size'] ?? '') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Paragraph Text Color</label>
          <input type="color" name="grid[paragraph_text_color]" class="form-control"
            value="{{ old('grid.paragraph_text_color', $frontPage['grid']['paragraph_text_color'] ?? '#000000') }}" />
        </div>


        <div class="col-md-6">
          <label class="form-label">Map Button Text Color</label>
          <input type="color" name="grid[button_text_color]" class="form-control"
            value="{{ old('grid.button_text_color', $frontPage['grid']['button_text_color'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Map Button Color</label>
          <input type="color" name="grid[button_color]" class="form-control"
            value="{{ old('grid.button_color', $frontPage['grid']['button_color'] ?? '#000000') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Map Button Hover Color</label>
          <input type="color" name="grid[button_color_hover]" class="form-control"
            value="{{ old('grid.button_color_hover', $frontPage['grid']['button_color_hover'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Map Button text Size</label>
          <input type="number" name="grid[button_text_size]" class="form-control"
            value="{{ old('grid.button_text_size', $frontPage['grid']['button_text_size'] ?? '') }}" />
        </div>





        <div class="col-md-6">
          <label class="form-label">Sub Button Text Color</label>
          <input type="color" name="grid[button_text_color_sb]" class="form-control"
            value="{{ old('grid.button_text_color_sb', $frontPage['grid']['button_text_color_sb'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Sub Button Color</label>
          <input type="color" name="grid[button_color_sub]" class="form-control"
            value="{{ old('grid.button_color_sub', $frontPage['grid']['button_color_sub'] ?? '#000000') }}" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Sub Button Hover Color</label>
          <input type="color" name="grid[sub]" class="form-control"
            value="{{ old('grid.sub', $frontPage['grid']['sub'] ?? '#000000') }}" />
        </div>

        <div class="col-md-6">
          <label class="form-label">Sub Button text Size</label>
          <input type="number" name="grid[sub_ssn]" class="form-control"
            value="{{ old('grid.sub_ssn', $frontPage['grid']['sub_ssn'] ?? '') }}" />
        </div>



      </div>

     
      


        
        
        
     


        
      </div>

      

      <div class="pt-6">
        <button type="submit" class="btn btn-primary me-4">Submit</button>
        <button type="reset" class="btn btn-label-secondary">Cancel</button>
      </div>
    </form>





  </div>
@endsection
