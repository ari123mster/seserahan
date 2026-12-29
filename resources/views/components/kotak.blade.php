@props(['done', 'total'])

{{-- One hantaran box per list: it fills from the bottom as its items get bought, and the ribbon gets its knot once every item is in. The count next to it carries the same fact as text. --}}
<span {{ $attributes->class('kotak') }} style="--isi: {{ $total > 0 ? round($done / $total * 100) : 0 }}%"
    @if ($total > 0 && $done === $total) data-full @endif aria-hidden="true">
    <span class="kotak-isi"></span>
</span>
