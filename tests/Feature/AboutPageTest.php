<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_displays_leadership_carousel_and_cmo(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('about'));

        $response->assertOk();
        $response->assertSee('leadership-carousel', false);
        $response->assertSee('Jonsi Savani');
        $response->assertSee('Chief Marketing Officer (CMO)');
        $response->assertSee('jonsi.jpg');
        $response->assertSee('Sahaj Thummar');
        $response->assertSee('sahaj.jpg');
        $response->assertDontSee('VERTEX Team', false);
        $response->assertDontSee('Quality Excellence', false);
    }
}
