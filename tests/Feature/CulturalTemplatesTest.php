<?php

namespace Tests\Feature;

use Tests\TestCase;

class CulturalTemplatesTest extends TestCase
{
    public function test_javanese_demo_renders_adat_section_and_ornaments(): void
    {
        $this->get(route('invitation.demo', 'traditional-javanese'))
            ->assertOk()
            ->assertSee('ꦱꦸꦒꦼꦁ ꦫꦮꦸꦃ')
            ->assertSee('Adat Jawi')
            ->assertSee('Siraman')
            ->assertSee('batik.svg', false)
            ->assertSee('gunungan.svg', false)
            ->assertSeeInOrder(['id="couple"', 'id="events"', 'id="adat"', 'id="story"'], false);
    }

    public function test_bugis_demo_renders_adat_section_and_ornaments(): void
    {
        $this->get(route('invitation.demo', 'basic-bugis'))
            ->assertOk()
            ->assertSee('ᨒᨚᨈᨑ')
            ->assertSee('Adat Bugis')
            ->assertSee('Mappacci')
            ->assertSee('tenun.svg', false)
            ->assertSee('pinisi.svg', false)
            ->assertSeeInOrder(['id="couple"', 'id="events"', 'id="adat"', 'id="story"'], false);
    }
}
