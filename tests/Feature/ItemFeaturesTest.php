<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_amount_typed_with_dots_is_stored_as_whole_rupiah_and_leaves_the_other_amount_alone(): void
    {
        $this->actingAs(User::factory()->create());
        $item = $this->item(['actual' => 90000]);

        $this->patch("/barang/{$item->id}/harga", ['budget' => '1.250.000'])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['budget' => 1250000, 'actual' => 90000], $item->fresh()->only('budget', 'actual'));
    }

    public function test_a_rupiah_formatted_amount_is_understood_and_an_empty_amount_clears_the_value(): void
    {
        $this->actingAs(User::factory()->create());
        $item = $this->item(['actual' => 90000]);

        $this->patch("/barang/{$item->id}/harga", ['budget' => 'Rp 150.000,00'])->assertSessionHasNoErrors();
        $this->patch("/barang/{$item->id}/harga", ['actual' => ''])->assertSessionHasNoErrors();

        $this->assertSame(['budget' => 150000, 'actual' => null], $item->fresh()->only('budget', 'actual'));
    }

    public function test_an_amount_that_is_not_a_number_is_refused_and_the_old_value_stays(): void
    {
        $this->actingAs(User::factory()->create());
        $item = $this->item(['budget' => 50000]);

        $this->patch("/barang/{$item->id}/harga", ['budget' => 'seratus'])->assertSessionHasErrors('budget');

        $this->assertSame(50000, $item->fresh()->budget);
    }

    public function test_a_guest_cannot_change_an_amount(): void
    {
        $item = $this->item(['budget' => 50000]);

        $this->patch("/barang/{$item->id}/harga", ['budget' => '75.000'])->assertRedirect('/login');

        $this->assertSame(50000, $item->fresh()->budget);
    }

    public function test_an_uploaded_photo_is_stored_as_one_downscaled_jpeg_and_becomes_the_photo_source(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->image('foto.png', 1200, 800)]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $files = Storage::disk('public')->files('items');
        $this->assertCount(1, $files);
        $this->assertSame($files[0], $item->fresh()->photo_path);

        [$width, $height, $type] = getimagesizefromstring(Storage::disk('public')->get($files[0]));
        $this->assertSame(IMAGETYPE_JPEG, $type);
        $this->assertSame(640, max($width, $height));
        $this->assertSame(asset('storage/'.$files[0]), $item->fresh()->photoSrc());
    }

    public function test_a_second_upload_replaces_the_first_photo(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->image('foto.png', 1200, 800)]));
        $first = $item->fresh()->photo_path;
        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->image('baru.png', 800, 1200)]));
        $second = $item->fresh()->photo_path;

        $this->assertNotNull($first);
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        $this->assertSame([$second], Storage::disk('public')->files('items'));
    }

    public function test_removing_the_photo_deletes_the_file_but_keeps_a_pasted_image_link(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();
        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->image('foto.png', 1200, 800)]));
        $path = $item->fresh()->photo_path;
        $this->assertNotNull($path);

        $this->put("/barang/{$item->id}", $this->payload($item, ['remove_photo' => '1', 'photo_url' => 'https://example.com/toner.jpg']))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($path);
        $item->refresh();
        $this->assertNull($item->photo_path);
        $this->assertSame('https://example.com/toner.jpg', $item->photo_url);
        $this->assertSame('https://example.com/toner.jpg', $item->photoSrc());
    }

    public function test_an_upload_that_is_not_an_image_is_refused_and_nothing_is_stored(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->create('catatan.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('photo');

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertNull($item->fresh()->photo_path);
    }

    public function test_an_image_whose_body_cannot_be_decoded_is_refused_with_a_message_on_the_photo_field(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();
        // A real PNG header followed by a cut-off body: it passes the header checks and fails only when decoded.
        $damaged = substr(UploadedFile::fake()->image('utuh.png', 300, 200)->getContent(), 0, 60);

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->createWithContent('rusak.png', $damaged)]))
            ->assertRedirect()
            ->assertSessionHasErrors('photo');

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertNull($item->fresh()->photo_path);
    }

    public function test_an_image_claiming_huge_pixel_dimensions_is_refused_before_it_is_decoded(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $item = $this->item();
        // Width and height live at bytes 16-23 of a PNG; rewriting them makes a tiny file claim 30000x30000.
        $huge = substr_replace(UploadedFile::fake()->image('kecil.png', 10, 10)->getContent(), pack('NN', 30000, 30000), 16, 8);

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->createWithContent('raksasa.png', $huge)]))
            ->assertRedirect()
            ->assertSessionHasErrors('photo');

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_amount_sent_as_a_list_is_refused_instead_of_crashing(): void
    {
        $this->actingAs(User::factory()->create());
        $item = $this->item(['budget' => 50000]);

        $this->patch("/barang/{$item->id}/harga", ['budget' => ['1']])->assertRedirect()->assertSessionHasErrors('budget');
        $this->put("/barang/{$item->id}", $this->payload($item, ['actual' => ['1']]))->assertRedirect()->assertSessionHasErrors('actual');

        $this->assertSame(['budget' => 50000, 'actual' => null], $item->fresh()->only('budget', 'actual'));
    }

    public function test_an_image_link_that_is_not_http_or_https_is_refused(): void
    {
        $this->actingAs(User::factory()->create());
        $item = $this->item();

        $this->put("/barang/{$item->id}", $this->payload($item, ['photo_url' => 'javascript:alert(1)']))
            ->assertSessionHasErrors('photo_url');

        $this->assertNull($item->fresh()->photo_url);
    }

    public function test_deleting_an_item_or_its_category_removes_the_photo_files(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $category = Category::create(['section' => 'seserahan', 'name' => 'Skincare']);
        $items = collect(['Toner', 'Serum', 'Sunscreen'])->map(fn (string $name) => $category->items()->create(['name' => $name]));
        $items->each(fn (Item $item) => $this->put("/barang/{$item->id}", $this->payload($item, ['photo' => UploadedFile::fake()->image('foto.png', 1200, 800)])));
        $this->assertCount(3, Storage::disk('public')->files('items'));

        $firstPath = $items[0]->fresh()->photo_path;

        $this->delete("/barang/{$items[0]->id}")->assertRedirect();

        Storage::disk('public')->assertMissing($firstPath);
        $this->assertNull(Item::find($items[0]->id));
        $this->assertCount(2, Storage::disk('public')->files('items'));

        $this->delete("/kategori/{$category->id}")->assertRedirect('/seserahan');

        $this->assertSame([], Storage::disk('public')->files('items'));
        $this->assertSame(0, Item::where('category_id', $category->id)->count());
        $this->assertNull(Category::find($category->id));
    }

    public function test_the_list_shows_the_stored_photo_or_the_initial_letter_tile(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $category = Category::create(['section' => 'seserahan', 'name' => 'Skincare']);
        $withPhoto = $category->items()->create(['name' => 'Toner']);
        $category->items()->create(['name' => 'Zamzam']);
        $this->put("/barang/{$withPhoto->id}", $this->payload($withPhoto, ['photo' => UploadedFile::fake()->image('foto.png', 1200, 800)]));

        $html = $this->get('/seserahan')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/<img\b[^>]*src="'.preg_quote(e($withPhoto->fresh()->photoSrc()), '/').'"/',
            $html,
        );
        $this->assertMatchesRegularExpression('/<span class="[^"]*\bthumb-empty\b[^"]*"[^>]*>\s*Z\s*<\/span>/', $html);
        $this->assertDoesNotMatchRegularExpression('/<span class="[^"]*\bthumb-empty\b[^"]*"[^>]*>\s*T\s*<\/span>/', $html);
    }

    private function item(array $attributes = []): Item
    {
        return Category::create(['section' => 'seserahan', 'name' => 'Skincare'])->items()->create(['name' => 'Toner'] + $attributes);
    }

    /** The update route validates the whole form, so every PUT carries the required fields. */
    private function payload(Item $item, array $extra = []): array
    {
        return ['category_id' => $item->category_id, 'name' => $item->name] + $extra;
    }
}
