@props(['field', 'value', 'liveEdit' => false])

@if ($liveEdit)
    @livewire('admin.inline-editor', ['recordType' => 'content', 'field' => $field, 'value' => $value], key('public-text-'.$field))
@else
    {{ $value }}
@endif
