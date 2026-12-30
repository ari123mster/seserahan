<?php

namespace App\Enums;

use App\Models\Wedding;

/** The colour themes a couple can pick to match their wedding; the palettes themselves live in public/css/app.css. */
enum Theme: string
{
    case Rose = 'rose';
    case Sage = 'sage';
    case Navy = 'navy';
    case Terakota = 'terakota';

    public static function current(): self
    {
        return Wedding::sole()->theme;
    }

    public function label(): string
    {
        return match ($this) {
            self::Rose => 'Rose',
            self::Sage => 'Sage',
            self::Navy => 'Biru dongker',
            self::Terakota => 'Terakota',
        };
    }

    /**
     * Three colours that stand for the theme in the picker: its --ground, --bought and --heading in light mode.
     * Repeated from tokens.css because a swatch has to show a theme other than the one the page is wearing.
     *
     * @return list<string>
     */
    public function swatch(): array
    {
        return match ($this) {
            self::Rose => ['#fdf2f8', '#db2777', '#831843'],
            self::Sage => ['#f3f7f2', '#3d8a63', '#1f4d3a'],
            self::Navy => ['#f3f5fa', '#3b5bb0', '#1e2f5c'],
            self::Terakota => ['#faf1ee', '#c2572b', '#7c2d12'],
        };
    }

    /**
     * The colour the browser paints its own bars with (address bar on a phone, title bar of the installed app).
     * It has to be known before the stylesheet loads, so it is repeated here: light is the theme's --heading, dark its --ground.
     */
    public function chrome(bool $dark = false): string
    {
        return match ($this) {
            self::Rose => $dark ? '#1f1118' : '#831843',
            self::Sage => $dark ? '#121a15' : '#1f4d3a',
            self::Navy => $dark ? '#0f1524' : '#1e2f5c',
            self::Terakota => $dark ? '#1e1411' : '#7c2d12',
        };
    }
}
