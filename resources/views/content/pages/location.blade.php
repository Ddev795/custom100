@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'location')

@section('content')

<div class="card mb-6">
  <form action="{{ route('location.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
    @csrf

    {{-- ERRORS --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- MAIN SLIDER --}}
    <div class="border p-3 mb-4 rounded">
      <h6>Location Main Slider</h6>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Slider Image</label>
          <input type="file" name="locationpageimage" class="form-control" id="imageInput">

          <img id="preview"
               src="{{ isset($sliderimage) ? asset($sliderimage->slider_image) : '' }}"
               width="120"
               class="rounded mt-2"
               @if(empty($sliderimage->slider_image)) style="display:none;" @endif>
        </div>
      </div>
    </div>

    {{-- LOCATIONS --}}
    <div id="locations-wrapper">

      @if(!empty($allLocations))
        @foreach ($allLocations as $i => $loc)
          <div class="location-item border p-3 mb-4 rounded">
            <h6>Location {{ $loop->iteration }}</h6>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="title[]" class="form-control" value="{{ $loc['title'] }}">
              </div>

              <div class="col-md-6">
                <label class="form-label">Short Address</label>
                <input type="text" name="short_add[]" class="form-control" value="{{ $loc['short_add'] }}">
              </div>

              <div class="col-md-6">
    <label class="form-label">Map URL</label>
    <input type="text" name="map_url[]" class="form-control" value="{{ $loc['map_url'] }}">

    {{-- ✅ Checkbox for "Show on Map"? --}}
    <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" 
               name="show_map[]" 
               value="1"
               @if(!empty($loc['show_map']) && $loc['show_map'] == true) checked @endif>
        <label class="form-check-label">
            Show this location on map
        </label>
    </div>
</div>

              <div class="col-md-6">
                <label class="form-label">Location Image</label>
                <input type="file" name="location_img[]" class="form-control loc-img-input" accept="image/*">

                <img src="{{ asset($loc['location_img']) }}"
                     width="120"
                     class="rounded mt-2 img-preview"
                     @if(empty($loc['location_img'])) style="display:none;" @endif>
              </div>
            </div>

            <button type="button" class="btn btn-danger mt-3 removeRow">
              Remove
            </button>
          </div>
        @endforeach
      @endif

    </div>

    <button type="button" class="btn btn-secondary mb-3" id="addMore">
      + Add More Location
    </button>

    <div class="pt-4">
      <button type="submit" class="btn btn-primary me-2">Submit</button>
      <button type="reset" class="btn btn-label-secondary">Cancel</button>
    </div>

  </form>
</div>

{{-- JAVASCRIPT --}}
<script>
  // slider preview
  document.getElementById('imageInput')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
      const preview = document.getElementById('preview');
      preview.src = URL.createObjectURL(file);
      preview.style.display = 'block';
    }
  });

  let locationIndex = {{ !empty($allLocations) ? count($allLocations) : 0 }};

  // ADD MORE (STRING METHOD)
  document.getElementById("addMore").addEventListener("click", function () {
    locationIndex++;

    let html = `
      <div class="location-item border p-3 mb-4 rounded">
        <h6>Location ${locationIndex }</h6>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title[]" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Short Address</label>
            <input type="text" name="short_add[]" class="form-control">
          </div>

          <div class="col-md-6">
    <label class="form-label">Map URL</label>
    <input type="text" name="map_url[]" class="form-control" >

       <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" 
               name="show_map[]" 
               value="1">
        <label class="form-check-label">
            Show this location on map
        </label>
    </div>
</div>

          <div class="col-md-6">
            <label class="form-label">Location Image</label>
            <input type="file" name="location_img[]" class="form-control loc-img-input" accept="image/*">
            <img src="" width="120" class="rounded mt-2 img-preview" style="display:none;">
          </div>
        </div>

        <button type="button" class="btn btn-danger mt-3 removeRow">
          Remove
        </button>
      </div>
    `;

    document.getElementById("locations-wrapper")
      .insertAdjacentHTML("beforeend", html);
  });

  // REMOVE
  document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow")) {
      e.target.closest(".location-item").remove();
    }
  });

  // IMAGE PREVIEW
  document.addEventListener("change", function (e) {
    if (e.target.classList.contains("loc-img-input")) {
      const file = e.target.files[0];
      const preview = e.target.closest(".location-item").querySelector(".img-preview");

      if (file) {
        const reader = new FileReader();
        reader.onload = function (ev) {
          preview.src = ev.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(file);
      }
    }
  });
</script>

@endsection

