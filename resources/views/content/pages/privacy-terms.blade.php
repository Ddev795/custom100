@php
  $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Slider')

@section('content')

<div class="card mb-6">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <form id="as" action="{{ route('privacy.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf

        <!-- Privacy & Policy -->
        <h6>Privacy & Policy</h6>
        <hr>
        <div class="row g-6">
            <div class="col-md-12">
                <label class="form-label">Text</label>
                <!-- Quill uses div instead of textarea -->
                <div id="privacy_policy_editor" style="height: 300px; background: #fff; border: 1px solid #ced4da; border-radius: .375rem;">
                   {!! old('privacy_policy', $frontPage->privacy_policy ?? '') !!}
                </div>
            </div>
        </div>

        <hr>

        <!-- Terms & Conditions -->
        <h6>Terms & Conditions</h6>
        <hr>
        <div class="row g-6">
            <div class="col-md-12">
                <label class="form-label">Text</label>
                <div id="terms_conditions_editor" style="height: 300px; background: #fff; border: 1px solid #ced4da; border-radius: .375rem;">
                    {!! old('terms_conditions', $frontPage->terms_conditions ?? '') !!}
                </div>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit" class="btn btn-primary me-4">Submit</button>
            <button type="reset" class="btn btn-label-secondary">Cancel</button>
        </div>
    </form>
</div>

<!-- Quill CSS & JS -->
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.7/quill.js"></script>

<script>document.addEventListener("DOMContentLoaded", function () {
    // Initialize Quill editors
    var privacyEditor = new Quill('#privacy_policy_editor', { theme: 'snow' });
    var termsEditor = new Quill('#terms_conditions_editor', { theme: 'snow' });

    // Form submit event
    document.querySelector('#as').addEventListener('submit', function(e) {
        // Prevent default form submission
        e.preventDefault();

        // Remove old hidden inputs if they exist (prevent duplicates)
        var oldPrivacy = this.querySelector('input[name="privacy_policy"]');
        if(oldPrivacy) oldPrivacy.remove();

        var oldTerms = this.querySelector('input[name="terms_conditions"]');
        if(oldTerms) oldTerms.remove();

        // Create hidden input for privacy_policy
        var privacyInput = document.createElement('input');
        privacyInput.type = 'hidden';
        privacyInput.name = 'privacy_policy';
        privacyInput.value = privacyEditor.root.innerHTML;
        this.appendChild(privacyInput);

        // Create hidden input for terms_conditions
        var termsInput = document.createElement('input');
        termsInput.type = 'hidden';
        termsInput.name = 'terms_conditions';
        termsInput.value = termsEditor.root.innerHTML;
        this.appendChild(termsInput);

        // Now submit the form manually
        this.submit();
    });
});
</script>


@endsection
