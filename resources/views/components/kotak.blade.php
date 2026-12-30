@props(['done', 'total', 'icon' => \App\Enums\CategoryIcon::Kotak])

{{-- The mark of one list: its category icon on a tile, with a strip along the bottom that grows as items get bought. The count next to it carries the same fact as text. --}}
<span {{ $attributes->class('kotak') }} style="--isi: {{ $total > 0 ? round($done / $total * 100) : 0 }}%"
    data-icon="{{ $icon->value }}" @if ($total > 0 && $done === $total) data-full @endif aria-hidden="true">
    <x-category-icon :icon="$icon" />
    <span class="kotak-isi"></span>
</span>
