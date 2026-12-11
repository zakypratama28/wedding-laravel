<?php

namespace Tests\Feature;

use App\Models\InvitationTheme;
use Tests\TestCase;

class InvitationDemoTest extends TestCase
{
    public function test_all_demo_templates_render(): void
    {
        foreach (InvitationTheme::availableTemplates() as $template) {
            $this->get(route('invitation.demo', $template))->assertOk();
        }
    }

    public function test_all_templates_expose_mobile_button_navigation(): void
    {
        foreach (InvitationTheme::availableTemplates() as $template) {
            if ($template === 'maroon-3d') {
                continue;
            }

            $this->get(route('invitation.demo', $template))
                ->assertOk()
                ->assertSee('invitation-quick-nav', false);
        }
    }

    public function test_all_templates_include_the_motion_layer(): void
    {
        foreach (InvitationTheme::availableTemplates() as $template) {
            $this->get(route('invitation.demo', $template))
                ->assertOk()
                ->assertSee('motion-reveal', false);
        }
    }

    public function test_differentiated_section_orders(): void
    {
        $this->get(route('invitation.demo', 'elegant-minimalist'))
            ->assertOk()
            ->assertSeeInOrder(['id="gallery"', 'id="story"'], false);

        $this->get(route('invitation.demo', 'timeless-noir'))
            ->assertOk()
            ->assertSeeInOrder(['id="couple"', 'id="events"'], false)
            ->assertSeeInOrder(['id="story"', 'id="gallery"'], false);

        $this->get(route('invitation.demo', 'sage-green'))
            ->assertOk()
            ->assertSeeInOrder(['id="story"', 'id="couple"'], false);

        $this->get(route('invitation.demo', 'elegant-gold'))
            ->assertOk()
            ->assertSeeInOrder(['id="gallery"', 'id="story"'], false);
    }

    public function test_maroon_3d_uses_bottom_navigation(): void
    {
        $this->get(route('invitation.demo', 'maroon-3d'))
            ->assertOk()
            ->assertSee('class="bottom-nav"', false)
            ->assertDontSee('class="nav"', false);
    }

    public function test_demo_renders_selected_template(): void
    {
        $this->get(route('invitation.demo', 'rustic-garden'))
            ->assertOk()
            ->assertSee('Ayu Lestari')
            ->assertSee('Mode Pratinjau');
    }

    public function test_unknown_demo_template_returns_404(): void
    {
        $this->get(route('invitation.demo', 'tidak-ada'))->assertNotFound();
    }
}
