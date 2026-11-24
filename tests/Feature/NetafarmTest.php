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
            ->assertSee(asset('css/netafarm.css'), false)
            ->assertSee(asset('images/golden-goals-logo.png'), false)
            ->assertSee(asset('videos/golden-goals-hero.mp4'), false)
            ->assertSee('updateHeader', false)
            ->assertSee("classList.toggle('scrolled'", false)
            ->assertSee('TESTIMONI ALUMNI')
            ->assertSee('Nama Alumni')
            ->assertSee('PTE Preparation');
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
            ->assertSee('href="' . route('products') . '"', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="product-open"'));
        $this->assertStringNotContainsString('Golden Community', $response->getContent());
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
