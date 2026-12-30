<?php

namespace Tests\Feature;

use App\Enums\CategoryIcon;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_category_stores_the_chosen_icon(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/kategori', ['name' => 'Wewangian', 'icon' => 'parfum'])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(CategoryIcon::Parfum, Category::where('name', 'Wewangian')->sole()->icon);
    }

    public function test_an_icon_outside_the_list_is_refused_and_nothing_is_created(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/kategori', ['name' => 'Wewangian', 'icon' => 'roket'])->assertSessionHasErrors('icon');

        $this->assertSame(0, Category::count());
    }

    public function test_a_category_without_an_icon_is_refused(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->category('tas');

        $this->post('/kategori', ['name' => 'Wewangian'])->assertSessionHasErrors('icon');
        $this->put("/kategori/{$category->id}", ['name' => 'Tas pesta'])->assertSessionHasErrors('icon');

        $this->assertSame(['name' => 'Aksesori', 'icon' => CategoryIcon::Tas], $category->fresh()->only('name', 'icon'));
        $this->assertSame(1, Category::count());
    }

    public function test_updating_changes_the_icon_and_keeps_the_name(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->category('tas');

        $this->put("/kategori/{$category->id}", ['name' => 'Aksesori', 'icon' => 'jam'])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['name' => 'Aksesori', 'icon' => CategoryIcon::Jam], $category->fresh()->only('name', 'icon'));
    }

    public function test_the_edit_form_checks_the_stored_icon_only(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->category('cincin');

        $html = $this->get("/kategori/{$category->id}/ubah")->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('/<input[^>]*\bchecked\b[^>]*>/', $html, $checked));
        $this->assertStringContainsString('value="cincin"', $checked[0][0]);
    }

    public function test_the_checklist_marks_each_category_with_its_icon(): void
    {
        $this->actingAs(User::factory()->create());
        $this->category('sepatu');

        $this->get('/seserahan')->assertOk()->assertSee('data-icon="sepatu"', false);
    }

    public function test_a_fresh_install_gives_each_starting_list_its_icon(): void
    {
        $this->seed();

        $this->assertSame(
            ['Prayer Set' => 'sajadah', 'Make Up' => 'lipstik', 'Accessories' => 'perhiasan', 'Mahar' => 'cincin'],
            Category::whereIn('name', ['Prayer Set', 'Make Up', 'Accessories', 'Mahar'])->get()
                ->mapWithKeys(fn (Category $category) => [$category->name => $category->icon->value])->all(),
        );
        $this->assertSame(0, Category::where('icon', 'kotak')->count());
    }

    public function test_a_stored_icon_that_no_longer_exists_shows_the_plain_box_instead_of_breaking_the_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $category = $this->category('jam');
        DB::table('categories')->where('id', $category->id)->update(['icon' => 'ikon-lama']);

        $this->get('/seserahan')->assertOk()->assertSee('data-icon="kotak"', false);
        $this->get("/kategori/{$category->id}/ubah")->assertOk();
    }

    private function category(string $icon): Category
    {
        return Category::create(['section' => 'seserahan', 'name' => 'Aksesori', 'icon' => $icon]);
    }
}
