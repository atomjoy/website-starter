@props([
    'newsletter' => null,
    'user' => null
])

@if($newsletter && $user)
<img class="trimg" src="{{ route('track.newsletter.open', [$newsletter->id, $user->id]) }}?r={{ time() }}" width="1" height="1" style="display:none !important;" alt="" />
@endif