@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'slider')

@section('content')

<div class="card mb-6">

  {{-- <form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
    @csrf
    <h6>Main text</h6>
    <div class="row g-6">
      <div class="col-md-6">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Subtitle</label>
        <input type="text" name="subtitle" class="form-control" />
      </div>
    </div>

    <hr class="my-6 mx-n6" />
    <h6>Buttons</h6>
    <div class="row g-6">
      <div class="col-md-6">
        <label class="form-label">Button 1 Text</label>
        <input type="text" name="button_text[]" class="form-control" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Button 1 Link</label>
        <input type="text" name="button_link[]" class="form-control" />
      </div>
    </div>

    <div class="row mt-1 g-6">
      <div class="col-md-6">
        <label class="form-label">Button 2 Text</label>
        <input type="text" name="button_text[]" class="form-control" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Button 2 Link</label>
        <input type="text" name="button_link[]" class="form-control" />
      </div>
    </div>

    <div class="row mt-1 g-6">
      <div class="col-md-6">
        <label class="form-label">Button 3 Text</label>
        <input type="text" name="button_text[]" class="form-control" />
      </div>
      <div class="col-md-6">
        <label class="form-label">Button 3 Link</label>
        <input type="text" name="button_link[]" class="form-control" />
      </div>
    </div>

    <hr class="my-6 mx-n6" />
    <h6>Slides</h6>

    <div class="row g-6">
      <div class="col-md-4">
        <label class="form-label">1st Slide Image</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" />
      </div>
      <div class="col-md-4">
        <label class="form-label">2nd Slide Image</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" />
      </div>
      <div class="col-md-4">
        <label class="form-label">3rd Slide Image</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" />
      </div>
    </div>

    <div class="pt-6">
      <button type="submit" class="btn btn-primary me-4">Submit</button>
      <button type="reset" class="btn btn-label-secondary">Cancel</button>
    </div>
  </form> --}}


  <form action="{{ route('setting.basic.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
    @csrf

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <h6>Main</h6>
    <div class="row g-6">
      <div class="col-md-6">
        <label class="form-label">Site Name</label>
        <input type="text" name="site_name" class="form-control"
          value="{{ old('site_name', $setup->site_name ?? '') }}" />
        @error('site_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
      </div>

      <div class="col-md-6">
        <label class="form-label">Site Logo</label>
        <input type="file" name="site_logo" class="form-control" id="aboutImageInput" accept="image/*">

        <div class="mt-2">
          <img src="{{ isset($setup->site_logo) && $setup->site_logo ? asset($setup->site_logo) : '' }}" width="120"
            class="rounded" id="aboutImagePreview"
            style="{{ isset($setup->site_logo) && $setup->site_logo ? '' : 'display:none;' }}" alt="Site Logo" />

        </div>
      </div>
    </div>

    <h6 class="mt-4">Header & Footer</h6>
    <div class="row g-6">
      <div class="col-md-6">
        <label class="form-label">Header Button Color</label>
        <input type="color" name="header[button_color]" class="form-control"
          value="{{ old('header.button_color', $setupcss['button_color'] ?? '') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Header Button Size</label>
        <input type="text" name="header[button_size]" class="form-control"
          value="{{ old('header.button_size',  $setupcss['button_size']  ?? '') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Navigation Hover Color</label>
        <input type="color" name="header[nav_hover_color]" class="form-control"
          value="{{ old('header.nav_hover_color', $setupcss['nav_hover_color'] ?? '') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Footer Background Color</label>
        <input type="color" name="header[footer_background]" class="form-control"
          value="{{ old('header.footer_background',  $setupcss['footer_background'] ?? '') }}" />
      </div>


      <div class="col-md-6">
        <label class="form-label">Body Font</label>
        <input type="text" name="body_font" class="form-control"
          value="{{ old('body_font', $setup->sec_font ?? '') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Heading Font</label>
        <input type="text" name="heading_font" class="form-control"
          value="{{ old('heading_font',$setup->main_font ?? '') }}" />
      </div>

      <div class="col-md-6">
        <label class="form-label">Button Clip Path</label>
        <input type="text" id="clipPathInput" name="button_style" class="form-control"
          value="{{ old('heading_font',$setup->button_style ?? '') }}" placeholder="polygon(8% 0, 100% 0, 92% 100%, 0 100%)">
        <P>Default : polygon(8% 0, 100% 0, 92% 100%, 0 100%)</P>
        <div class="mt-3">
          <button id="previewBtn" class="btn btn-primary"
            style="padding: 12px 25px; clip-path: {{ old('heading_font',$setup->button_style ?? '') }}; transition: .3s;">
            Preview Button
          </button>
        </div>
      </div>
      <script>
        const input = document.getElementById('clipPathInput');
          const btn = document.getElementById('previewBtn');

          input.addEventListener('input', function () {
              btn.style.clipPath = input.value;
          });
      </script>


      <div class="col-md-6">
        <label class="form-label">favicon</label>
        <input type="file" name="favicon" class="form-control" id="aboutImageInputs" accept="image/*">

        <div class="mt-2">
          <img src="{{ isset($setup->favicon) && $setup->favicon ? asset($setup->favicon) : '' }}" width="120"
            class="rounded" id="aboutImagePreviews"
            style="{{ isset($setup->favicon) && $setup->favicon ? '' : 'display:none;' }}" alt="Site Logo" />

        </div>
      </div>

      <script>
    document.getElementById('aboutImageInputs').addEventListener('change', function(e) {
        const preview = document.getElementById('aboutImagePreviews');
        if (this.files && this.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
          }
          reader.readAsDataURL(this.files[0]);
        }
      });
  </script>


    </div>


    <div class="pt-6">
      <button type="submit" class="btn btn-primary me-4">Submit</button>
      <button type="reset" class="btn btn-label-secondary">Cancel</button>
    </div>
  </form>

  <script>
    document.getElementById('aboutImageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('aboutImagePreview');
        if (this.files && this.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
          }
          reader.readAsDataURL(this.files[0]);
        }
      });
  </script>




</div>
@endsection