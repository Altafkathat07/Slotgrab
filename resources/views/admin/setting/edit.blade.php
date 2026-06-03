@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Site Settings</h4>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Logo</label><br>
                @if($setting && $setting->logo)
                    <img src="{{ asset($setting->logo) }}" alt="Logo" width="100" class="mb-2">
                @endif
                <input type="file" name="logo" class="form-control">
                @error('logo') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Banner</label><br>
                @if($setting && $setting->banner)
                    <img src="{{ asset($setting->banner) }}" alt="Banner" width="200" class="mb-2">
                @endif
                <input type="file" name="banner" class="form-control">
                @error('banner') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
</div>
@endsection
