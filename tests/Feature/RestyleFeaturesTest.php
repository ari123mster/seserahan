<?php

namespace Tests\Feature;

use App\Enums\Theme;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Models\Wedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestyleFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_seserahan_page_carries_the_names_and_counts_for_the_share_picture(): void
    {
        $this->actingAs(User::factory()->create());
        $skincare = $this->category('Skincare');
        $skincare->items()->create(['name' => 'Toner', 'is_checked' => true]);
        $skincare->items()->create(['name' => 'Serum']);
        $this->category('Make Up')->items()->create(['name' => 'Lipstik', 'is_checked' => true]);
        // Mahar items are not part of the Seserahan picture.
        $this->category('Mahar', 'mahar')->items()->create(['name' => 'Cincin', 'is_checked' => true]);

        $share = json_decode($this->shareJson($this->get('/seserahan')->assertOk()->getContent()), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Ari Imam Bukhori', $share['groom']);
        $this->assertSame('Inggar Dian Armita', $share['bride']);
        $this->assertSame(2, $share['checked']);
        $this->assertSame(3, $share['total']);
        $this->assertSame(
            [
                ['name' => 'Skincare', 'done' => 1, 'total' => 2],
                ['name' => 'Make Up', 'done' => 1, 'total' => 1],
            ],
            $share['categories'],
        );
    }

    public function test_the_share_data_holds_no_prices_links_notes_brands_or_email(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'pemilik-rahasia@contoh.test']));
        $this->category()->items()->create([
            'name' => 'Toner',
            'brand' => 'MerekRahasiaZz',
            'note' => 'catatan-rahasia-qq',
            'shopee_url' => 'https://shopee.co.id/toko-rahasia-xyz',
            'tiktok_url' => 'https://tiktok.com/toko-rahasia-abc',
            'budget' => 7654321,
            'actual' => 6543219,
        ]);

        $html = $this->get('/seserahan')->assertOk()->getContent();
        $json = $this->shareJson($html);

        // The page itself does show them, so a miss below is about the JSON and not about the setup.
        $this->assertStringContainsString('MerekRahasiaZz', $html);
        foreach (['MerekRahasiaZz', 'catatan-rahasia-qq', 'toko-rahasia-xyz', 'toko-rahasia-abc', 'shopee', 'tiktok', '7654321', '6543219', 'pemilik-rahasia', 'contoh.test'] as $private) {
            $this->assertStringNotContainsStringIgnoringCase($private, $json);
        }
    }

    public function test_a_name_containing_a_closing_script_tag_stays_inside_the_share_data(): void
    {
        $this->actingAs(User::factory()->create());
        Wedding::sole()->update(['groom' => 'Budi</script><b>x']);
        $this->category()->items()->create(['name' => 'Toner']);

        $html = $this->get('/seserahan')->assertOk()->getContent();

        $this->assertStringNotContainsString('</script><b>x', $html);
        $this->assertSame('Budi</script><b>x', json_decode($this->shareJson($html), true, flags: JSON_THROW_ON_ERROR)['groom']);
    }

    public function test_the_share_button_is_absent_on_mahar_and_on_a_seserahan_list_without_items(): void
    {
        $this->actingAs(User::factory()->create());
        $this->category()->items()->create(['name' => 'Toner']);
        $this->category('Mahar', 'mahar')->items()->create(['name' => 'Cincin']);

        $this->get('/seserahan')->assertOk()->assertSee('data-share', false);
        $this->get('/mahar')->assertOk()->assertDontSee('data-share', false);

        Item::query()->get()->each->delete();

        $this->get('/seserahan')->assertOk()->assertDontSee('data-share', false);
    }

    public function test_the_list_or_card_switch_needs_one_item_and_the_status_filter_more_than_eight(): void
    {
        $this->actingAs(User::factory()->create());
        $seserahan = $this->category();
        $this->category('Mahar', 'mahar')->items()->create(['name' => 'Cincin']);

        $this->get('/seserahan')->assertOk()->assertDontSee('name="tampilan"', false)->assertDontSee('name="tampil"', false);
        $this->get('/mahar')->assertOk()->assertSee('name="tampilan"', false)->assertDontSee('name="tampil"', false);

        foreach (range(1, 8) as $number) {
            $seserahan->items()->create(['name' => "Barang {$number}"]);
        }

        $this->get('/seserahan')->assertOk()->assertSee('name="tampilan"', false)->assertDontSee('name="tampil"', false);

        $seserahan->items()->create(['name' => 'Barang 9']);

        $this->get('/seserahan')->assertOk()->assertSee('name="tampilan"', false)->assertSee('name="tampil"', false);
    }

    public function test_each_category_tile_carries_its_own_icon(): void
    {
        $this->actingAs(User::factory()->create());
        $this->category('Aksesori', icon: 'jam');
        $this->category('Alas kaki', icon: 'sepatu');

        $this->post('/kategori', ['name' => 'Wewangian', 'icon' => 'parfum'])->assertRedirect()->assertSessionHasNoErrors();

        $html = $this->get('/seserahan')->assertOk()->getContent();

        // Each icon shows twice: on the tile in the summary and on the head of its own list.
        foreach (['jam', 'sepatu', 'parfum'] as $icon) {
            $this->assertSame(2, substr_count($html, 'data-icon="'.$icon.'"'), $icon);
        }
    }

    public function test_the_tab_bar_marks_the_list_being_viewed(): void
    {
        $this->actingAs(User::factory()->create());

        $onMahar = $this->tabbar($this->get('/mahar')->assertOk()->getContent());
        $onSeserahan = $this->tabbar($this->get('/seserahan')->assertOk()->getContent());

        $this->assertStringContainsString('aria-current="page"', $this->link($onMahar, url('/mahar')));
        $this->assertStringNotContainsString('aria-current', $this->link($onMahar, url('/seserahan')));
        $this->assertSame(1, substr_count($onMahar, 'aria-current'));

        $this->assertStringContainsString('aria-current="page"', $this->link($onSeserahan, url('/seserahan')));
        $this->assertStringNotContainsString('aria-current', $this->link($onSeserahan, url('/mahar')));
    }

    public function test_the_tab_bar_add_link_opens_the_item_form_of_the_first_category_of_the_section(): void
    {
        $this->actingAs(User::factory()->create());
        $first = $this->category('Skincare');
        $this->category('Make Up');
        $mahar = $this->category('Mahar', 'mahar');

        $onSeserahan = $this->tabbar($this->get('/seserahan')->assertOk()->getContent());
        $onMahar = $this->tabbar($this->get('/mahar')->assertOk()->getContent());

        $this->assertStringContainsString('href="'.url('/barang/buat').'?kategori='.$first->id.'"', $onSeserahan);
        $this->assertStringContainsString('href="'.url('/barang/buat').'?kategori='.$mahar->id.'"', $onMahar);
        $this->assertStringNotContainsString('?kategori='.$first->id.'"', $onMahar);
    }

    public function test_the_tab_bar_add_link_opens_the_category_form_when_seserahan_has_no_category(): void
    {
        $this->actingAs(User::factory()->create());
        $this->category('Mahar', 'mahar');
        $only = $this->category('Skincare');
        $this->delete("/kategori/{$only->id}")->assertRedirect('/seserahan');

        $tabbar = $this->tabbar($this->get('/seserahan')->assertOk()->getContent());

        $this->assertStringContainsString('href="'.url('/kategori/buat').'"', $tabbar);
        $this->assertStringNotContainsString('/barang/buat', $tabbar);
    }

    public function test_every_page_renders_the_saved_theme_light_mode_and_the_theme_chrome_colours(): void
    {
        Wedding::sole()->update(['theme' => 'navy']);
        $category = $this->category();
        $item = $category->items()->create(['name' => 'Toner']);

        $this->assertWearsTheme(Theme::Navy, '/login');

        $this->actingAs(User::factory()->create());

        foreach ([
            '/seserahan',
            '/mahar',
            '/pasangan/ubah',
            '/kategori/buat',
            "/kategori/{$category->id}/ubah",
            "/barang/buat?kategori={$category->id}",
            "/barang/{$item->id}/ubah",
        ] as $path) {
            $this->assertWearsTheme(Theme::Navy, $path);
        }
    }

    private function assertWearsTheme(Theme $theme, string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<html\b[^>]*>/', $html, $root), $path);
        $this->assertStringContainsString('data-theme="'.$theme->value.'"', $root[0], $path);
        $this->assertStringContainsString('data-mode="light"', $root[0], $path);

        $this->assertSame(1, preg_match('/<meta name="theme-color"[^>]*>/', $html, $meta), $path);
        $this->assertStringContainsString('content="'.$theme->chrome().'"', $meta[0], $path);
        $this->assertStringContainsString('data-light="'.$theme->chrome().'"', $meta[0], $path);
        $this->assertStringContainsString('data-dark="'.$theme->chrome(dark: true).'"', $meta[0], $path);
        $this->assertNotSame($theme->chrome(), $theme->chrome(dark: true));
    }

    private function category(string $name = 'Skincare', string $section = 'seserahan', string $icon = 'kotak'): Category
    {
        return Category::create(['section' => $section, 'name' => $name, 'icon' => $icon]);
    }

    /** The raw text between the share data tags, exactly as the browser would hand it to JSON.parse. */
    private function shareJson(string $html): string
    {
        $this->assertSame(1, preg_match('/<script type="application\/json" data-share-data>(.*?)<\/script>/s', $html, $found), 'The page has no share data.');

        return $found[1];
    }

    /** The sidebar repeats the same links, so tab bar assertions look at the tab bar's own markup only. */
    private function tabbar(string $html): string
    {
        $this->assertSame(1, preg_match('/<nav class="tabbar".*?<\/nav>/s', $html, $found), 'The page has no tab bar.');

        return $found[0];
    }

    /** The opening tag of the link to the given address. */
    private function link(string $html, string $href): string
    {
        $this->assertSame(1, preg_match('/<a\b[^>]*href="'.preg_quote($href, '/').'"[^>]*>/', $html, $found), "No link to {$href}.");

        return $found[0];
    }
}
