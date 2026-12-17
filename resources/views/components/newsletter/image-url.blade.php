{{-- <x-newsletter::image-url :image="$newsletter->image" /> --}}

@props(['image' => null])

@php
    $url = (!empty($image))
        ? url('/image/' . $image)
        : asset('default/email/newsletter.webp');
@endphp

<img src="{{ $url }}" alt="Image" style="max-width: 100%;">