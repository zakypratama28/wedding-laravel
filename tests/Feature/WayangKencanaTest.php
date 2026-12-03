<?php

namespace Tests\Feature;

use Tests\TestCase;

class WayangKencanaTest extends TestCase
{
    public function test_demo_renders_wayang_ornaments_and_animations(): void
    {
        $this->get(route('invitation.demo', 'wayang-kencana'))
            ->assertOk()
            ->assertSee('Wayang Kencana')
            ->assertSee('Sugeng Rawuh')
            ->assertSee('QS. Adz-Dzariyat: 49')
            ->assertSee('class="cover-wayang', false)
            ->assertSee('firefly', false)
            ->assertSee('data-reveal', false)
            ->assertSee('data-words', false)
            ->assertSee('id="couple"', false)
            ->assertSee('id="events"', false)
            ->assertSee('id="rsvp"', false);
    }
}
