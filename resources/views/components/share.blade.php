@props(['categories', 'summary'])

@php
    $wedding = \App\Models\Wedding::sole();

    // Only what friends may see ends up in the picture, so only that is put in the page: names and counts, no prices.
    $share = [
        'groom' => $wedding->groom,
        'bride' => $wedding->bride,
        'checked' => $summary['checked'],
        'total' => $summary['total'],
        'categories' => $categories->map(fn ($category) => [
            'name' => $category->name,
            'done' => $category->checkedCount(),
            'total' => $category->items->count(),
        ])->values(),
    ];
@endphp

{{-- Hidden by share.css until share.js has run: without script there is nothing this button can do. --}}
<button type="button" class="btn" data-share>Bagikan</button>
{{-- Js::encode escapes < > & and quotes as \uXXXX, so a name containing </script> stays inside the JSON. --}}
<script type="application/json" data-share-data>{!! \Illuminate\Support\Js::encode($share) !!}</script>
