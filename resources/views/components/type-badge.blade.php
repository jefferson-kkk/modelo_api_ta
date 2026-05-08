@props(['type'])

<span class="type-badge type-{{ $type }}">
    {{ str_replace('-', ' ', $type) }}
</span>
