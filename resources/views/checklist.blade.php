@php
    use App\Enums\Section;

    $isSeserahan = $section === Section::Seserahan;
    $left = $summary['budget'] - $summary['actual'];

    $lede = match (true) {
        $summary['total'] === 0 => 'Belum ada barang di daftar ini.',
        $summary['soon'] > 0 => "{$summary['checked']} dari {$summary['total']} barang sudah dibeli, {$summary['soon']} lagi perlu dibeli dalam waktu dekat.",
        default => "{$summary['checked']} dari {$summary['total']} barang sudah dibeli.",
    };
@endphp

<x-layouts.app :title="$section->label()" :section="$section">
    <header class="title-row">
        <div>
            <h1>{{ $section->label() }}</h1>
            <p class="lede">{{ $lede }}</p>
        </div>

        <div class="title-actions">
            @if ($isSeserahan)
                <a class="btn" href="{{ route('categories.create') }}">Tambah kategori</a>
            @endif
            @if ($categories->isNotEmpty())
                <a class="btn btn-primary" href="{{ route('items.create', ['kategori' => $categories->first()->id]) }}">Tambah barang</a>
            @endif
        </div>
    </header>

    <div class="board">
        <aside class="rail">
            <section class="card summary" aria-labelledby="ringkasan-judul">
                <div class="summary-total">
                    <h2 id="ringkasan-judul">Pengeluaran</h2>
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
                </div>

                @if ($isSeserahan && $categories->isNotEmpty())
                    <div class="boxes">
                        <h3 id="kotak-judul">Kotak hantaran</h3>
                        <ul class="breakdown" aria-labelledby="kotak-judul">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="#kategori-{{ $category->id }}">
                                        <x-kotak :done="$category->checkedCount()" :total="$category->items->count()" />
                                        <span class="bd-name">{{ $category->name }}</span>
                                        <span class="bd-count">{{ $category->checkedCount() }}/{{ $category->items->count() }}<span class="sr"> dibeli</span></span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </aside>

        <div class="lists">
            @forelse ($categories as $category)
                @php
                    $count = $category->items->count();
                @endphp

                <section class="card" id="kategori-{{ $category->id }}" aria-labelledby="kategori-{{ $category->id }}-judul">
                    <header class="card-head">
                        <x-kotak :done="$category->checkedCount()" :total="$count" />
                        <h2 id="kategori-{{ $category->id }}-judul">{{ $isSeserahan ? $category->name : 'Daftar mahar' }}</h2>
                        <p class="count">{{ $category->checkedCount() }}/{{ $count }} dibeli</p>

                        <div class="card-actions">
                            <a class="action" href="{{ route('items.create', ['kategori' => $category->id]) }}">Tambah barang<span class="sr"> ke {{ $category->name }}</span></a>
                            @if ($isSeserahan)
                                <a class="action" href="{{ route('categories.edit', $category) }}">Ubah kategori<span class="sr"> {{ $category->name }}</span></a>
                            @endif
                        </div>
                    </header>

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
                                    <tr id="barang-{{ $item->id }}" @class(['is-done' => $item->is_checked])>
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
                                            <span class="name">{{ $item->name }}</span>
                                            @if ($item->brand || $item->note)
                                                <span class="sub">{{ implode(' · ', array_filter([$item->brand, $item->note])) }}</span>
                                            @endif
                                        </td>
                                        <td class="c-shop">
                                            @if ($item->shopee_url)
                                                <a class="pill pill-shop" href="{{ $item->shopee_url }}" target="_blank" rel="noopener noreferrer">Shopee<span class="sr"> untuk {{ $item->name }}, buka di tab baru</span></a>
                                            @endif
                                            @if ($item->tiktok_url)
                                                <a class="pill pill-shop" href="{{ $item->tiktok_url }}" target="_blank" rel="noopener noreferrer">TikTok<span class="sr"> untuk {{ $item->name }}, buka di tab baru</span></a>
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
                                        <td class="c-budget num"><x-rp :value="$item->budget" /></td>
                                        <td class="c-actual num"><x-rp :value="$item->actual" /></td>
                                        <td class="c-edit">
                                            <a class="action" href="{{ route('items.edit', $item) }}">Ubah<span class="sr"> {{ $item->name }}</span></a>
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
