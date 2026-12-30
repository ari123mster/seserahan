@props(['jenis'])

@php
    /*
     * Line drawings of melati, the jasmine threaded into Indonesian wedding garlands, and of a hantaran box on its tray.
     * Drawn in currentColor so each place picks its own colour token and every theme and mode follows; the strokes
     * keep one width at any size.
     */
    $n = fn (float $v): string => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');

    // Five pointed petals around a small heart.
    $bunga = function (float $x, float $y, float $r, float $putar = 0) use ($n): string {
        $kelopak = "M0 0C{$n(-.42 * $r)} {$n(-.38 * $r)} {$n(-.34 * $r)} {$n(-.9 * $r)} 0 {$n(-$r)}"
            . "C{$n(.34 * $r)} {$n(-.9 * $r)} {$n(.42 * $r)} {$n(-.38 * $r)} 0 0Z";
        $isi = '';
        foreach ([0, 72, 144, 216, 288] as $sudut) {
            $isi .= "<path d=\"{$kelopak}\" transform=\"rotate({$sudut})\"/>";
        }

        return "<g transform=\"translate({$n($x)} {$n($y)}) rotate({$n($putar)})\">{$isi}<circle r=\"{$n(.16 * $r)}\"/></g>";
    };

    // A closed bud, pointing along the given angle (0 is up).
    $kuncup = fn (float $x, float $y, float $s, float $putar) => "<path transform=\"translate({$n($x)} {$n($y)}) rotate({$n($putar)})\" "
        . "d=\"M0 0C{$n(-.35 * $s)} {$n(-.3 * $s)} {$n(-.25 * $s)} {$n(-.85 * $s)} 0 {$n(-$s)}C{$n(.25 * $s)} {$n(-.85 * $s)} {$n(.35 * $s)} {$n(-.3 * $s)} 0 0Z\"/>";

    // An almond leaf with its midrib, growing along the given angle (0 is to the right).
    $daun = fn (float $x, float $y, float $l, float $putar) => "<g transform=\"translate({$n($x)} {$n($y)}) rotate({$n($putar)})\">"
        . "<path d=\"M0 0C{$n(.3 * $l)} {$n(-.3 * $l)} {$n(.7 * $l)} {$n(-.3 * $l)} {$n($l)} 0C{$n(.7 * $l)} {$n(.3 * $l)} {$n(.3 * $l)} {$n(.3 * $l)} 0 0Z\"/>"
        . "<path d=\"M{$n(.12 * $l)} 0H{$n(.82 * $l)}\"/></g>";

    // One spray of melati in a 200 × 300 box, rooted at the bottom.
    $ranting = '<path d="M110 300C96 240 70 170 78 60"/>'
        . '<path d="M92 214C72 200 54 182 46 164"/>'
        . '<path d="M84 142C102 126 118 112 130 104"/>'
        . '<path d="M80 114C72 108 66 102 62 98"/>'
        . '<path d="M96 184C106 176 114 168 120 160"/>'
        . $bunga(78, 50, 17, 8) . $bunga(42, 154, 14, -20) . $bunga(138, 96, 12, 24)
        . $kuncup(62, 98, 13, -50) . $kuncup(120, 160, 12, 40)
        . $daun(102, 256, 34, -150) . $daun(100, 246, 30, -24) . $daun(84, 184, 28, -168)
        . $daun(86, 124, 26, -12) . $daun(76, 92, 22, -128);

    // Points along the garland's curve, for the threaded flowers.
    $tali = function (array $a, array $k, array $b, int $jumlah): array {
        $titik = [];
        for ($i = 1; $i < $jumlah; $i++) {
            $t = $i / $jumlah;
            $titik[] = [
                (1 - $t) ** 2 * $a[0] + 2 * (1 - $t) * $t * $k[0] + $t ** 2 * $b[0],
                (1 - $t) ** 2 * $a[1] + 2 * (1 - $t) * $t * $k[1] + $t ** 2 * $b[1],
            ];
        }

        return $titik;
    };
@endphp

@switch($jenis)
    {{-- The hantaran: a ribboned box on a footed tray, a melati garland across its front, a spray rising on each side. --}}
    @case('hantaran')
        <svg {{ $attributes->class('ornamen') }} viewBox="0 0 320 300" aria-hidden="true" focusable="false">
            <g fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <g transform="translate(-8 52) scale(.58)">{!! $ranting !!}</g>
                <g transform="translate(328 52) scale(-.58 .58)">{!! $ranting !!}</g>
                <path d="M48 226H272"/>
                <path d="M56 226C70 246 250 246 264 226"/>
                <path d="M136 241L124 262H196L184 241"/>
                <rect x="104" y="128" width="112" height="98" rx="2"/>
                <rect x="96" y="106" width="128" height="24" rx="3"/>
                <path d="M153 106V226M167 106V226"/>
                <path d="M160 104C142 76 112 82 124 100C130 108 148 106 160 104Z"/>
                <path d="M160 104C178 76 208 82 196 100C190 108 172 106 160 104Z"/>
                <circle cx="160" cy="104" r="5"/>
                <path d="M104 150Q160 204 216 150"/>
                @foreach ($tali([104, 150], [160, 204], [216, 150], 14) as [$x, $y])
                    <circle cx="{{ $n($x) }}" cy="{{ $n($y) }}" r="3"/>
                @endforeach
                @foreach ([110, 210] as $x)
                    <path d="M{{ $x }} 154V196"/>
                    @foreach ([162, 172, 182] as $y)
                        <circle cx="{{ $x }}" cy="{{ $y }}" r="2.6"/>
                    @endforeach
                    {!! $bunga($x, 204, 8) !!}
                @endforeach
                {!! $bunga(160, 177, 9) !!}
            </g>
        </svg>
        @break

    {{-- A flourish with one flower at its centre, the divider of a wedding invitation. --}}
    @case('pemisah')
        <svg {{ $attributes->class('ornamen') }} viewBox="0 0 160 24" aria-hidden="true" focusable="false">
            <g fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                @foreach (['', 'translate(160 0) scale(-1 1)'] as $sisi)
                    <g transform="{{ $sisi }}">
                        <path d="M69 13C61 6 52 6 45 12C38 18 26 18 14 12"/>
                        {!! $daun(54, 8, 9, -160) !!}
                        {!! $daun(34, 16, 8, 20) !!}
                        <circle cx="9" cy="12" r="1.6"/>
                    </g>
                @endforeach
                {!! $bunga(80, 12, 8) !!}
            </g>
        </svg>
        @break

    {{-- A spray lying on its side, growing in from the right edge: for a card's top corner. --}}
    @case('sudut')
        <svg {{ $attributes->class('ornamen') }} viewBox="0 0 300 200" aria-hidden="true" focusable="false">
            <g transform="matrix(0 1 1 0 0 0)" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                {!! $ranting !!}
            </g>
        </svg>
        @break

    {{-- One upright spray; mirrored with a class where it should lean the other way. --}}
    @case('ranting')
        <svg {{ $attributes->class('ornamen') }} viewBox="0 0 200 300" aria-hidden="true" focusable="false">
            <g fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                {!! $ranting !!}
            </g>
        </svg>
        @break
@endswitch
