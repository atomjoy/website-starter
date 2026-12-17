{{-- <x-newsletter::image-embed :image="$newsletter->image" :message="$message" /> --}}

@props(['image' => null, 'message' => null])

@php
    $finalPath = (\Illuminate\Support\Facades\Storage::exists($image))
        ? \Illuminate\Support\Facades\Storage::path($image)
        : public_path('default/email/newsletter.webp');
@endphp

@if(file_exists($finalPath))
<img src="{{ $message->embed($finalPath) }}" alt="Image" style="display:block;margin-bottom:20px;border-radius: 5px; max-width: 100%;">
@endif
