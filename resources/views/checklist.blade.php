@php
    use App\Enums\Section;
    use Illuminate\Support\Str;

    $isSeserahan = $section === Section::Seserahan;
    $left = $summary['budget'] - $summary['actual'];
    // Where "Mulai isi budget" lands while no amount has been typed anywhere yet.
    $firstItem = $categories->flatMap->items->first();

    $lede = match (true) {
        $summary['total'] === 0 => 'Belum ada barang di daftar ini.',
        $summary['soon'] > 0 => "{$summary['checked']} dari {$summary['total']} barang sudah dibeli, {$summary['soon']} lagi perlu dibeli dalam waktu dekat.",
        default => "{$summary['checked']} dari {$summary['total']} barang sudah dibeli.",
    };
@endphp

<x-layouts.app :title="$section->label()" :section="$section">
    <header class="title-row">
        <x-ornamen jenis="sudut" class="title-art" />
        <div>
            <h1>{{ $section->label() }}</h1>
            <p class="lede">{{ $lede }}</p>
        </div>

        <div class="title-actions">
            @if ($isSeserahan && $summary['total'] > 0)
                <x-share :categories="$categories" :summary="$summary" />
            @endif
            @if ($isSeserahan)
                <a class="btn" href="{{ route('categories.create') }}">Tambah kategori</a>
            @endif
            @if ($categories->isNotEmpty())
                <a class="btn btn-primary" href="{{ route('items.create', ['kategori' => $categories->first()->id]) }}">Tambah barang</a>
            @endif
        </div>
    </header>

    {{-- A budget or price typed into the list that the server refused; the script scrolls this into view. --}}
    @if ($errors->any())
        <p class="stamp stamp-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <div class="board">
        <aside class="rail">
            <section class="card summary" aria-labelledby="ringkasan-judul">
                <x-ornamen jenis="sudut" class="summary-art" />
                <div class="summary-total">
                    <h2 id="ringkasan-judul">Pengeluaran</h2>
                    @if ($summary['budget'] === 0 && $summary['actual'] === 0 && $firstItem)
                    <div class="money">
                        <p class="money-start">Budget belum diisi</p>
                        <p class="money-of">Isi budget tiap barang. Total, sisa, dan barang yang lewat budget langsung terhitung di sini.</p>
                        <a class="btn money-go" href="#barang-{{ $firstItem->id }}" data-mulai-budget>Mulai isi budget</a>
                    </div>
                    @else
                    <div class="money">
                        <p class="money-label">Total harga asli</p>
                        <p class="figure"><x-rp :value="$summary['actual']" /></p>
                        <p class="money-of">dari budget <x-rp :value="$summary['budget']" /></p>
                        <x-track :actual="$summary['actual']" :budget="$summary['budget']" />
                        <p class="balance">
                            @if ($summary['budget'] === 0)
                                Isi budget tiap barang untuk melihat sisanya di sini.
                            @elseif ($left >= 0)
                                Sisa <x-rp :value="$left" />
                            @else
                                <span class="over">Lebih <x-rp :value="-$left" /> dari budget</span>
                            @endif
                        </p>
                    </div>
                    @endif
                </div>

                @if ($isSeserahan && $categories->isNotEmpty())
                    <div class="boxes">
                        <h3 id="kotak-judul">Kotak hantaran</h3>
                        <ul class="breakdown" id="kotak-daftar" aria-labelledby="kotak-judul">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="#kategori-{{ $category->id }}">
                                        <x-kotak :done="$category->checkedCount()" :total="$category->items->count()" :icon="$category->icon" />
                                        <span class="bd-name">{{ $category->name }}</span>
                                        <span class="bd-count">{{ $category->checkedCount() }}/{{ $category->items->count() }}<span class="sr"> dibeli</span></span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        {{-- A phone shows the first four boxes; this button (a script feature) brings in the rest. --}}
                        @if ($categories->count() > 4)
                            <button type="button" class="action boxes-more" aria-controls="kotak-daftar" aria-expanded="false"
                                data-more="Lihat semua {{ $categories->count() }} kotak" data-less="Tampilkan 4 kotak saja" hidden>Lihat semua {{ $categories->count() }} kotak</button>
                        @endif
                    </div>
                @endif
            </section>
        </aside>

        <div class="lists">
            {{-- Filtering and the list or card switch both happen in the browser, so the bar stays hidden until the script that runs them has loaded.
                 A short list has nothing worth filtering: it gets the switch alone, in a plain div, because radios in a form with no submit handler would post on Enter. --}}
            @if ($summary['total'] > 0)
                @php
                    $filterable = $summary['total'] > 8;
                    $bar = $filterable ? 'form' : 'div';
                @endphp

                <{{ $bar }} class="filter" @if ($filterable) role="search" data-filter @endif hidden>
                    @if ($filterable)
                        <fieldset class="segments">
                            <legend class="sr">Tampilkan</legend>
                            <label><input type="radio" name="tampil" value="semua" checked><span>Semua</span></label>
                            <label><input type="radio" name="tampil" value="belum"><span>Belum dibeli</span></label>
                            <label><input type="radio" name="tampil" value="dekat"><span>Waktu dekat</span></label>
                        </fieldset>
                        <div class="search">
                            <label class="sr" for="cari">Cari barang</label>
                            <input type="search" id="cari" name="cari" placeholder="Cari barang atau brand" autocomplete="off">
                        </div>
                    @endif

                    <fieldset class="segments tampilan">
                        <legend class="sr">Tampilan</legend>
                        <label>
                            <input type="radio" name="tampilan" value="daftar" checked>
                            <span>
                                <svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">
                                    <path d="M3 4h10M3 8h10M3 12h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <span>Daftar</span>
                            </span>
                        </label>
                        <label>
                            <input type="radio" name="tampilan" value="kartu">
                            <span>
                                <svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">
                                    <path d="M3 3h3.5v3.5H3zM9.5 3H13v3.5H9.5zM3 9.5h3.5V13H3zM9.5 9.5H13V13H9.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                </svg>
                                <span>Kartu</span>
                            </span>
                        </label>
                    </fieldset>
                </{{ $bar }}>

                @if ($filterable)
                    <div class="card filter-empty" hidden>
                        <p class="empty">Tidak ada barang yang cocok dengan saringan ini.</p>
                        <button type="button" class="btn" data-filter-reset>Tampilkan semua barang</button>
                    </div>
                @endif
            @endif

            @forelse ($categories as $category)
                @php
                    $count = $category->items->count();
                    $complete = $count > 0 && $category->checkedCount() === $count;
                @endphp

                <section class="card" id="kategori-{{ $category->id }}" aria-labelledby="kategori-{{ $category->id }}-judul"
                    data-category data-complete="{{ $complete ? 1 : 0 }}">
                    <header class="card-head">
                        <x-kotak :done="$category->checkedCount()" :total="$count" :icon="$category->icon" />
                        <h2 id="kategori-{{ $category->id }}-judul">{{ $isSeserahan ? $category->name : 'Daftar mahar' }}</h2>
                        @if ($isSeserahan)
                            <a class="pencil-link" href="{{ route('categories.edit', $category) }}" aria-label="Ubah kategori {{ $category->name }}"><x-pencil /></a>
                        @endif
                        <p class="count">{{ $category->checkedCount() }}/{{ $count }} dibeli</p>

                        <div class="card-actions">
                            <a class="action" href="{{ route('items.create', ['kategori' => $category->id]) }}">Tambah barang<span class="sr"> ke {{ $category->name }}</span></a>
                        </div>

                        {{-- Folding is a script feature too: without it every list simply stays open. --}}
                        @if ($isSeserahan)
                            <button type="button" class="fold" aria-expanded="true" aria-controls="isi-{{ $category->id }}" hidden>
                                <svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">
                                    <path d="M3.5 6l4.5 4.5L12.5 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span class="sr">Isi {{ $category->name }}</span>
                            </button>
                        @endif
                    </header>

                    <div class="card-body" id="isi-{{ $category->id }}">
                        @if ($count === 0)
                            <p class="empty">Belum ada barang di {{ $category->name }}. Pakai "Tambah barang" di atas untuk mengisi yang pertama.</p>
                        @else
                            <table class="items">
                                <thead>
                                    <tr>
                                        <th scope="col" class="c-check"><span class="sr">Sudah dibeli</span></th>
                                        <th scope="col" class="c-name">Barang</th>
                                        <th scope="col" class="c-shop">Toko</th>
                                        <th scope="col" class="c-time">Waktu beli</th>
                                        <th scope="col" class="c-budget num">Budget</th>
                                        <th scope="col" class="c-actual num">Harga asli</th>
                                        <th scope="col" class="c-edit"><span class="sr">Ubah</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($category->items as $item)
                                        @php
                                            $initial = Str::upper(Str::substr($item->name, 0, 1));
                                        @endphp

                                        <tr id="barang-{{ $item->id }}" @class(['is-done' => $item->is_checked]) @if ($item->budget === null && $item->actual === null) data-harga-kosong @endif
                                            data-search="{{ Str::lower(implode(' ', array_filter([$item->name, $item->brand, $item->note]))) }}"
                                            data-checked="{{ $item->is_checked ? 1 : 0 }}" data-time="{{ $item->buy_time?->value }}">
                                            <td class="c-check">
                                                <form method="POST" action="{{ route('items.toggle', $item) }}" data-async>
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="is_checked" value="{{ $item->is_checked ? 0 : 1 }}">
                                                    <button type="submit" class="check" id="ceklis-{{ $item->id }}" role="checkbox"
                                                        aria-checked="{{ $item->is_checked ? 'true' : 'false' }}"
                                                        aria-label="{{ $item->name }} sudah dibeli">
                                                        <span class="check-box"><x-check /></span>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="c-name">
                                                <div class="item">
                                                    @if ($photo = $item->photoSrc())
                                                        <img class="thumb" src="{{ $photo }}" alt="" width="44" height="44" loading="lazy" decoding="async"
                                                            referrerpolicy="no-referrer" data-initial="{{ $initial }}">
                                                    @else
                                                        <span class="thumb thumb-empty" aria-hidden="true">{{ $initial }}</span>
                                                    @endif
                                                    {{-- Stands in for a missing photo in the card view, where a big initial letter would fill the card with nothing to read. --}}
                                                    <span class="thumb-mark" aria-hidden="true"><x-category-icon :icon="$category->icon" /></span>
                                                    <div class="item-text">
                                                        <span class="name">{{ $item->name }}</span>
                                                        @if ($item->brand || $item->note)
                                                            <span class="sub">{{ implode(' · ', array_filter([$item->brand, $item->note])) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="c-shop">
                                                @if ($item->shopee_url)
                                                    <a class="pill pill-shop" id="shopee-{{ $item->id }}" href="{{ $item->shopee_url }}" target="_blank" rel="noopener noreferrer">Shopee<span class="sr"> untuk {{ $item->name }}, buka di tab baru</span></a>
                                                @endif
                                                @if ($item->tiktok_url)
                                                    <a class="pill pill-shop" id="tiktok-{{ $item->id }}" href="{{ $item->tiktok_url }}" target="_blank" rel="noopener noreferrer">TikTok<span class="sr"> untuk {{ $item->name }}, buka di tab baru</span></a>
                                                @endif
                                                @if (! $item->shopee_url && ! $item->tiktok_url)
                                                    <span class="dash"><span aria-hidden="true">–</span><span class="sr">Belum ada link toko</span></span>
                                                @endif
                                            </td>
                                            <td class="c-time">
                                                @if ($item->buy_time)
                                                    <span class="pill pill-{{ $item->buy_time->value }}" title="{{ $item->buy_time->label() }}">{{ $item->buy_time->short() }}</span>
                                                @else
                                                    <span class="dash"><span aria-hidden="true">–</span><span class="sr">Belum ditentukan</span></span>
                                                @endif
                                            </td>
                                            <td class="c-budget num">
                                                {{-- Script feature: on a phone an item with neither amount shows this one button instead of a line of two empty boxes. --}}
                                                @if ($item->budget === null && $item->actual === null)
                                                    <button type="button" class="isi-harga" hidden>
                                                        <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false">
                                                            <path d="M8 3v10M3 8h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                        </svg>
                                                        <span><span class="sr">Isi </span>Budget<span class="sr"> {{ $item->name }}</span></span>
                                                    </button>
                                                @endif
                                                <x-amount :item="$item" field="budget" label="Budget" />
                                            </td>
                                            <td class="c-actual num"><x-amount :item="$item" field="actual" label="Harga asli" /></td>
                                            <td class="c-edit">
                                                <a class="action" id="ubah-{{ $item->id }}" href="{{ route('items.edit', $item) }}">Ubah<span class="sr"> {{ $item->name }}</span></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="c-check"></td>
                                        <th scope="row" class="c-name">Jumlah</th>
                                        <td class="c-shop"></td>
                                        <td class="c-time"></td>
                                        <td class="c-budget num"><x-rp :value="$category->budgetTotal()" /></td>
                                        <td class="c-actual num"><x-rp :value="$category->actualTotal()" /></td>
                                        <td class="c-edit"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        @endif
                    </div>
                </section>
            @empty
                <section class="card" aria-labelledby="kosong-judul">
                    <h2 id="kosong-judul">Belum ada kategori</h2>
                    <p class="empty">Buat kategori dulu, misalnya Skincare atau Make Up, lalu isi barangnya satu per satu.</p>
                    <a class="btn btn-primary" href="{{ route('categories.create') }}">Tambah kategori</a>
                </section>
            @endforelse
        </div>
    </div>
</x-layouts.app>
