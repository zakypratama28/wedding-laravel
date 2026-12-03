<?php

namespace Tests\Feature;

use Tests\TestCase;

class PeppyGardenTest extends TestCase
{
    public function test_demo_renders_card_sections_and_animations(): void
    {
        $this->get(route('invitation.demo', 'peppy-garden'))
            ->assertOk()
            ->assertSee('Peppy Garden')
            ->assertSee('Undangan Pernikahan')
            ->assertSee('QS. Adz-Dzariyat: 49')
            ->assertSee('id="couple"', false)
            ->assertSee('id="events"', false)
            ->assertSee('id="rsvp"', false)
            ->assertSee('Asset 5.png', false)
            ->assertSee('flower-1.png', false)
            ->assertSee('data-reveal', false);
    }
}
