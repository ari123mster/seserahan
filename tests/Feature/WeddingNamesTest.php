<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeddingNamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_edited_names_replace_the_old_ones_inside_the_app(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah', 'theme' => 'rose'])->assertRedirect('/seserahan');

        $this->get('/seserahan')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertDontSee('Ari Imam Bukhori');
    }

    public function test_the_chosen_theme_is_worn_by_every_page_including_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah', 'theme' => 'sage'])
            ->assertSessionHasNoErrors();

        $this->get('/mahar')->assertSee('data-theme="sage"', false);
        $this->get('/pasangan/ubah')->assertSee('value="sage" checked', false);

        auth()->logout();
        $this->get('/login')->assertOk()->assertSee('data-theme="sage"', false);
    }

    public function test_a_theme_that_does_not_exist_is_refused_and_the_old_one_stays(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah', 'theme' => 'ungu'])->assertSessionHasErrors('theme');
        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah'])->assertSessionHasErrors('theme');

        $this->assertSame('rose', Wedding::sole()->theme->value);
        $this->assertSame('Ari Imam Bukhori', Wedding::sole()->groom);
    }

    public function test_the_login_page_never_shows_the_names(): void
    {
        Wedding::sole()->update(['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah']);

        $this->get('/login')->assertOk()->assertDontSee('Budi Santoso')->assertDontSee('Siti Aminah');
    }

    public function test_a_blank_name_is_rejected_and_the_old_names_stay(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/pasangan', ['groom' => '   ', 'bride' => 'Siti Aminah', 'theme' => 'rose'])->assertSessionHasErrors('groom');

        $this->assertSame(['groom' => 'Ari Imam Bukhori', 'bride' => 'Inggar Dian Armita'], Wedding::sole()->only('groom', 'bride'));
    }

    public function test_a_guest_cannot_change_the_names(): void
    {
        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah', 'theme' => 'sage'])->assertRedirect('/login');

        $this->assertSame('Ari Imam Bukhori', Wedding::sole()->groom);
    }
}
