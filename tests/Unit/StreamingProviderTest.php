<?php

namespace Tests\Unit;

use App\Support\StreamingProvider;
use PHPUnit\Framework\TestCase;

class StreamingProviderTest extends TestCase
{
    public function test_it_merges_netflix_and_ad_variants(): void
    {
        $providers = StreamingProvider::normalize([
            ['name' => 'Netflix', 'logo_url' => null],
            ['name' => 'Netflix Standard with Ads', 'logo_url' => null],
        ]);

        $this->assertCount(1, $providers);
        $this->assertSame('Netflix', $providers[0]['name']);
        $this->assertStringContainsString('netflix.com', $providers[0]['url']);
    }

    public function test_it_merges_amazon_prime_video_variants(): void
    {
        $providers = StreamingProvider::normalize([
            ['name' => 'Amazon Prime Video', 'logo_url' => null],
            ['name' => 'Amazon Prime Video with Ads', 'logo_url' => null],
        ]);

        $this->assertCount(1, $providers);
        $this->assertSame('Amazon Prime Video', $providers[0]['name']);
        $this->assertStringContainsString('primevideo.com', $providers[0]['url']);
    }

    public function test_disney_plus_links_to_its_homepage_instead_of_a_broken_search_page(): void
    {
        $providers = StreamingProvider::normalize([
            ['name' => 'Disney+', 'logo_url' => null],
        ]);

        $this->assertSame(
            'https://www.disneyplus.com/es-es/',
            $providers[0]['url'],
        );
    }

    public function test_it_uses_the_official_platform_url_instead_of_a_tmdb_url(): void
    {
        $providers = StreamingProvider::normalize([
            [
                'name' => 'SkyShowtime Amazon Channel',
                'logo_url' => null,
                'url' => 'https://www.themoviedb.org/movie/123/watch',
            ],
        ]);

        $this->assertSame(
            'https://www.skyshowtime.com/es',
            $providers[0]['url'],
        );
    }

    public function test_amazon_channel_variants_link_to_prime_video(): void
    {
        $providers = StreamingProvider::normalize([
            ['name' => 'Planet Earth Amazon Channel', 'logo_url' => null],
        ]);

        $this->assertSame(
            'https://www.primevideo.com/',
            $providers[0]['url'],
        );
    }

    public function test_less_common_platforms_link_to_their_own_sites(): void
    {
        $providers = StreamingProvider::normalize([
            ['name' => 'Acontra Plus', 'logo_url' => null],
            ['name' => 'Artify', 'logo_url' => null],
            ['name' => 'Bloodstream', 'logo_url' => null],
            ['name' => 'Darkroom', 'logo_url' => null],
        ]);

        $this->assertSame([
            'https://acontraplus.com/',
            'https://artify.tv/en/',
            'https://home.bloodstreamtv.com/',
            'https://www.darkroom.film/',
        ], array_column($providers, 'url'));
    }

    public function test_it_does_not_link_unknown_providers_to_tmdb(): void
    {
        $providers = StreamingProvider::normalize([
            [
                'name' => 'Proveedor desconocido',
                'logo_url' => null,
                'url' => 'https://www.themoviedb.org/movie/123/watch',
            ],
        ]);

        $this->assertNull($providers[0]['url']);
    }
}
