@props(['href', 'liveEdit' => false])

@if ($liveEdit)
    <span {{ $attributes }}>{{ $slot }}</span>
@else
    <a href="{{ $href }}" {{ $attributes }}>{{ $slot }}</a>
@endif
