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
            <input type="text" name="title" class="form-control"  />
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
            <input type="file" name="images[]" class="form-control" accept="image/*"  />
        </div>
        <div class="col-md-4">
            <label class="form-label">2nd Slide Image</label>
            <input type="file" name="images[]" class="form-control" accept="image/*"  />
        </div>
        <div class="col-md-4">
            <label class="form-label">3rd Slide Image</label>
            <input type="file" name="images[]" class="form-control" accept="image/*"  />
        </div>
    </div>

    <div class="pt-6">
        <button type="submit" class="btn btn-primary me-4">Submit</button>
        <button type="reset" class="btn btn-label-secondary">Cancel</button>
    </div>
</form> --}}


    <form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
      @csrf

      {{-- GLOBAL VALIDATION ERRORS --}}
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <h6>Main Text</h6>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Background Color</label>
          <input type="text" name="backgorund_color" class="form-control" value="{{ old('backgorund_color',$hero->update_sec['backgorund_color']   ?? '') }}" />

          @error('backgorund_color')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $hero->title ?? '') }}" />

          @error('title')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Subtitle</label>
          <input type="text" name="subtitle" class="form-control"
            value="{{ old('subtitle', $hero->subtitle ?? '') }}" />

          @error('subtitle')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
      </div>

      <hr class="my-6 mx-n6" />
      <h6>Buttons</h6>

      @php
        $btnTexts = $hero->buttons ?? [];
      @endphp

      @for ($i = 0; $i < 3; $i++)
        <div class="row mt-1 g-6">
          <div class="col-md-6">
            <label class="form-label">Button {{ $i + 1 }} Text</label>
            <input type="text" name="button_text[]" class="form-control"
              value="{{ old('button_text.' . $i, $btnTexts[$i]['name'] ?? '') }}" />
          </div>

          <div class="col-md-6">
            <label class="form-label">Button {{ $i + 1 }} Link</label>
            <input type="text" name="button_link[]" class="form-control"
              value="{{ old('button_link.' . $i, $btnTexts[$i]['url'] ?? '') }}" />
          </div>
        </div>
      @endfor

      <hr class="my-6 mx-n6" />
      <h6>Slides</h6>

      <div class="row g-6">

        @php
          $imgs = $hero->images ?? [];
        @endphp

        @for ($i = 0; $i < 3; $i++)
          <div class="col-md-4">
            <label class="form-label">{{ $i + 1 }} Slide Image</label>
            <input type="file" name="images[]" class="form-control image-input" accept="image/*"
              data-index="{{ $i }}">

            {{-- Show existing image --}}
            <div class="mt-2 preview-container">
              @if (isset($imgs[$i]))
                <img src="{{ asset($imgs[$i]) }}" width="120" class="rounded preview-{{ $i }}">
              @else
                <img src="" width="120" class="rounded preview-{{ $i }}" style="display:none;">
              @endif
            </div>
          </div>
        @endfor
      </div>
      <script>
        document.querySelectorAll('.image-input').forEach(input => {
          input.addEventListener('change', function(e) {
            const index = this.dataset.index;
            const preview = document.querySelector('.preview-' + index);

            if (this.files && this.files[0]) {
              const reader = new FileReader();
              reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
              }
              reader.readAsDataURL(this.files[0]);
            }
          });
        });
      </script>

      <hr class="my-6 mx-n6" />


      <h6>Marquee Text</h6>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Text</label>
          <input type="text" name="marquee" class="form-control"
            value="{{ old('marquee', $hero->marquee_text ?? '') }}" />

          @error('marquee')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>


      </div>


      <hr class="my-6 mx-n6" />

      <h6>About Section </h6>
      <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Main Heading</label>
          <input type="text" name="about_main_heading" class="form-control"
            value="{{ old('about_main_heading', $hero->about_section['main_heading'] ?? '') }}" />

          @error('about_main_heading')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>


        <div class="col-md-6">
          <label class="form-label">First Paragraph</label>
          <textarea type="text" name="first_about_paragraph" rows="1" class="form-control">{{ old('first_about_paragraph', $hero->about_section['first_paragraph'] ?? '') }}</textarea>

          @error('first_about_paragraph')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Second Paragraph</label>
          <textarea type="text" name="second_about_paragraph" rows="1" class="form-control">{{ old('second_about_paragraph', $hero->about_section['second_paragraph']) }}</textarea>

          @error('second_about_paragraph')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>


        <div class="col-md-6">
          <label class="form-label"> About Image</label>
          <input type="file" name="about_image" class="form-control" id="aboutImageInput" accept="image/*">

          <div class="mt-2">
            @if (isset($hero->about_section['image']))
              <img src="{{ asset($hero->about_section['image']) }}" width="120" class="rounded"
                id="aboutImagePreview">
            @else
              <img src="" width="120" class="rounded" id="aboutImagePreview" style="display:none;">
            @endif
          </div>
        </div>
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


       <hr class="my-6 mx-n6" />
      <h6> Instagram API Token </h6>
       <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Acess Token</label>
          <input type="text" name="insta_token" class="form-control" value="{{ old('insta_token', $hero->insta_token ?? '') }}" />

          @error('insta_token')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        
      </div>
       <hr class="my-6 mx-n6" />
      <h6> Update Section </h6>
       <div class="row g-6">
        <div class="col-md-6">
          <label class="form-label">Main Heading</label>
          <input type="text" name="update_main_heading" class="form-control" value="{{ old('update_main_heading', $hero->update_sec['main_heading'] ?? '') }}" />

          @error('update_sub_heading')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Sub Heading</label>
          <input type="text" name="update_sub_heading" class="form-control" value="{{ old('update_sub_heading', $hero->update_sec['sub_heading'] ?? '') }}" />

          @error('update_sub_heading')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        
      </div>

      <div class="pt-6">
        <button type="submit" class="btn btn-primary me-4">Submit</button>
        <button type="reset" class="btn btn-label-secondary">Cancel</button>
      </div>
    </form>



  </div>
@endsection
