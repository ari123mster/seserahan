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

        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah'])->assertRedirect('/seserahan');

        $this->get('/seserahan')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertDontSee('Ari Imam Bukhori');
    }

    public function test_the_login_page_never_shows_the_names(): void
    {
        Wedding::sole()->update(['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah']);

        $this->get('/login')->assertOk()->assertDontSee('Budi Santoso')->assertDontSee('Siti Aminah');
    }

    public function test_a_blank_name_is_rejected_and_the_old_names_stay(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put('/pasangan', ['groom' => '   ', 'bride' => 'Siti Aminah'])->assertSessionHasErrors('groom');

        $this->assertSame(['groom' => 'Ari Imam Bukhori', 'bride' => 'Inggar Dian Armita'], Wedding::sole()->only('groom', 'bride'));
    }

    public function test_a_guest_cannot_change_the_names(): void
    {
        $this->put('/pasangan', ['groom' => 'Budi Santoso', 'bride' => 'Siti Aminah'])->assertRedirect('/login');

        $this->assertSame('Ari Imam Bukhori', Wedding::sole()->groom);
    }
}
