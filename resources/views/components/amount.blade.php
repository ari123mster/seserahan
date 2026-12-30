@props(['item', 'field', 'label'])

{{-- One amount, editable where it stands: Enter (or leaving the box) saves, Escape puts the old value back. Works as a plain form without JavaScript. --}}
<form class="amount" method="POST" action="{{ route('items.amounts', $item) }}" data-async>
    @csrf
    @method('PATCH')
    <input class="amount-input" id="{{ $field }}-{{ $item->id }}" name="{{ $field }}"
        value="{{ $item->$field === null ? '' : \App\Support\Rupiah::format($item->$field) }}"
        inputmode="numeric" autocomplete="off" placeholder="Isi"
        pattern="(?:[Rr][Pp]\.?)?\s*\d[\d.,\s]*" title="Angka rupiah, misalnya 150000 atau 150.000"
        aria-label="{{ $label }} {{ $item->name }}">
</form>
