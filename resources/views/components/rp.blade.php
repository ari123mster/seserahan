@props(['value'])

@if ($value === null)
    <span class="dash"><span aria-hidden="true">–</span><span class="sr">Belum diisi</span></span>
@else
    <span class="rp"><span class="cur">Rp</span>{{ \App\Support\Rupiah::format($value) }}</span>
@endif
