@props(['user' => null, 'size' => 'sm'])
@php
    $name = $user?->name ?? '?';
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $url = $user?->avatarUrl();
@endphp
<span class="er-avatar er-avatar-{{ $size }}">
    @if ($url)
        <img src="{{ $url }}" alt="{{ $name }}"
             onerror="this.replaceWith(document.createTextNode(@js($initial)))">
    @else
        {{ $initial }}
    @endif
</span>
