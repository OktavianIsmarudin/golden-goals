<?php

namespace Tests\Feature;

use Tests\TestCase;

class NetafarmTest extends TestCase
{
    public function test_netafarm_homepage_contains_catalog_video_and_testimonials(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('netafarm')
            ->assertSee('Golden Goals — Belajar, Bertumbuh, Mendunia')
            ->assertSee(asset('css/netafarm.css').'?v='.filemtime(public_path('css/netafarm.css')), false)
            ->assertSee(asset('images/golden-goals-logo.png'), false)
            ->assertSee(asset('videos/golden-goals-hero.mp4'), false)
            ->assertSee('updateHeader', false)
            ->assertSee("classList.toggle('scrolled'", false)
            ->assertSee('TESTIMONI ALUMNI')
            ->assertSee('Contoh Alumni 1')
            ->assertSee('PTE WHV · Contoh');
    }

    public function test_about_page_contains_golden_goals_profile_sections(): void
    {
        $this->get('/tentang-kami')
            ->assertOk()
            ->assertViewIs('about')
            ->assertSee('VISI')
            ->assertSee('MISI')
            ->assertSee('PROFILE GOLDEN GOALS')
            ->assertSee('PROGRAM DAN LAYANAN');
    }

    public function test_homepage_shows_three_product_cards_and_links_to_product_page(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('href="'.route('products').'"', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="product-open"'));
        $this->assertStringNotContainsString('Golden Community', $response->getContent());
    }

    public function test_homepage_shows_alumni_and_whv_sections_in_requested_order(): void
    {
        $content = $this->get('/')->assertOk()->getContent();
        $sections = [
            'id="testimoni"',
            'id="komunitas-whv"',
            'id="berita"',
            'id="program-whv"',
        ];
        $positions = array_map(fn (string $section) => strpos($content, $section), $sections);

        foreach ($positions as $position) {
            $this->assertNotFalse($position);
        }

        $this->assertSame($positions, array_values(array_unique($positions)));
        $this->assertSame($positions, collect($positions)->sort()->values()->all());
        $this->assertStringContainsString('PTE WHV SIAP TEST [ONLINE]', $content);
        $this->assertStringContainsString('PTE WHV PRIVATE', $content);
        $this->assertStringContainsString('PTE WHV SIAP TEST [OFFLINE]', $content);
        $this->assertStringNotContainsString('PTE PROSTUDY, SPONSOR 482, PR', $content);
        $this->assertStringNotContainsString('PTE TERUPDATE', $content);
        $this->assertStringNotContainsString('PTE PREPARATION', $content);
        $this->assertStringNotContainsString('BANGUN KERJA SAMA', $content);
    }

    public function test_testimonials_have_six_scrollable_choices_and_update_the_detail_panel(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        $this->assertSame(6, substr_count($content, 'class="testimonial-select"'));
        $this->assertSame(6, substr_count($content, '<article class="testimonial-option'));
        $this->assertStringContainsString('class="testimonial-list"', $content);
        $this->assertStringContainsString('class="testimonial-detail"', $content);
        $this->assertStringContainsString('alt="Foto contoh Contoh Alumni 1"', $content);
        $this->assertStringContainsString('data-name="Contoh Alumni 6"', $content);
        $this->assertSame(1, substr_count($content, 'aria-pressed="true"'));
        $this->assertStringContainsString("testimonialDetail.querySelector('blockquote').textContent=button.dataset.quote", $content);

        for ($number = 1; $number <= 6; $number++) {
            $this->assertFileExists(public_path("images/alumni-placeholder-{$number}.svg"));
        }
    }

    public function test_products_page_contains_full_catalog_and_detail_modal(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertViewIs('products')
            ->assertSee('PRODUK GOLDEN GOALS')
            ->assertSee('PTE PRO STUDY, SPONSOR 482, PR')
            ->assertSee('PTE WHV [ONLINE]')
            ->assertSee('DETAIL PRODUK')
            ->assertSee(asset('css/product-modal.css'), false);
    }
}
