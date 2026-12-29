@props(['actual', 'budget'])

@php
    // The track is as long as the larger of the two amounts, so an overrun shows as a red tail past the budget.
    $scale = max($actual, $budget);
    $spent = $scale > 0 ? round(min($actual, $budget) / $scale * 100, 2) : 0;
    $over = $budget > 0 && $actual > $budget ? round(($actual - $budget) / $scale * 100, 2) : 0;
@endphp

<div {{ $attributes->class('track') }} role="img"
    aria-label="Harga asli Rp{{ \App\Support\Rupiah::format($actual) }} dari budget Rp{{ \App\Support\Rupiah::format($budget) }}">
    <span class="track-spent" style="width: {{ $spent }}%"></span>
    <span class="track-over" style="width: {{ $over }}%"></span>
</div>
