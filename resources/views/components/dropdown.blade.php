@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
$menuAlignment = match ($align) {
    'left' => 'dropdown-menu-start',
    default => 'dropdown-menu-end',
};

$menuStyle = $width === '48' ? 'min-width: 12rem;' : '';
@endphp

<div class="dropdown">
    <div data-bs-toggle="dropdown" aria-expanded="false">
        {{ $trigger }}
    </div>

    <div class="dropdown-menu {{ $menuAlignment }}" style="{{ $menuStyle }}">
        {{ $content }}
    </div>
</div>
