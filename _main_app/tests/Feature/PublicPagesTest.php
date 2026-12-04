<?php

namespace Tests\Feature;

use Database\Seeders\GameModeSeeder;
use Database\Seeders\LuxuryEliteRosterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GameModeSeeder::class);
        $this->seed(LuxuryEliteRosterSeeder::class);
    }

    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('LUXURY');
        $response->assertSee('ELITE');
        $response->assertSee('PENGURUS');
    }

    public function test_home_landing_shows_management_partnership_and_phase_zero_sections(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('PENGURUS', false)
            ->assertSee('IronFist`lx', false)
            ->assertSee('Ravenix`lx', false)
            ->assertSee('iRzell`lx', false)
            ->assertDontSee('iRzelll`lx', false)
            ->assertSee('/images/Pengurus/Iron Fist.webp', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('object-top', false)
            ->assertSee('ELITE E-SPORT', false)
            ->assertSee('TBX', false)
            ->assertDontSee('LX ROSTER', false);
    }

    public function test_home_page_renders_intro_overlay_and_accessible_skip_control(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('id="lx-intro"', false)
            ->assertSee('id="lx-intro-skip"', false)
            ->assertSee('aria-label="Skip intro animation"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('keydown', false)
            ->assertSee('visualViewport', false)
            ->assertSee('lx-logo-breathe', false)
            ->assertSee('lx-intro-breathe', false)
            ->assertSee('prefers-reduced-motion: reduce', false)
            ->assertDontSee('lx-intro-seen', false)
            ->assertDontSee('animation: none !important', false)
            ->assertSee('Precision is Our Luxury.', false)
            ->assertSee('With Luxury Elite, We Rise.', false)
            ->assertSee('DELTA FORCE', false);

        $this->get('/roster')
            ->assertStatus(200)
            ->assertDontSee('id="lx-intro"', false);
    }

    public function test_roster_page_returns_all_modes_and_warfare_hierarchy(): void
    {
        $response = $this->get('/roster');

        $response->assertStatus(200);
        $response->assertSee('LX Warfare Battalion');
        $response->assertSee('LX Warfare - Team 1');
        $response->assertSee('LX Warfare - Team 5');
        $response->assertSee('UNLIMITED SUBSTITUTES');
        $response->assertSee('iRzell`LX');
        $response->assertSee('BLAZE');
    }

    public function test_roster_page_mode_filters(): void
    {
        $response = $this->get('/roster?mode=warfare');
        $response->assertStatus(200);
        $response->assertSee('PRIMARY WARFARE FORMATION');

        $responseCasual = $this->get('/roster?mode=casual');
        $responseCasual->assertStatus(200);
        $responseCasual->assertSee('STORM');
    }

    public function test_matches_page_returns_successful_response(): void
    {
        $response = $this->get('/matches');

        $response->assertStatus(200);
        $response->assertSee('MATCH CENTER');
        $response->assertSee('UPCOMING SCHEDULED ENGAGEMENTS');
    }
}
