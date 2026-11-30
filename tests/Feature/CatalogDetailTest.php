<?php

namespace Tests\Feature;

use App\Models\Credit;
use App\Models\Genre;
use App\Models\Rating;
use App\Models\Review;
use App\Models\Title;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_view_a_published_title_with_its_catalog_data(): void
    {
        $user = User::factory()->create();
        $title = Title::factory()->published()->create([
            'title' => 'Ficha CineHub',
            'original_title' => 'CineHub Detail',
            'synopsis' => 'Sinopsis de la ficha de prueba.',
        ]);
        $genre = Genre::factory()->create(['name' => 'Genero ficha']);
        $actor = Credit::factory()->actor()->create([
            'title_id' => $title->id,
        ]);
        $title->genres()->attach($genre);
        Rating::factory()->create([
            'user_id' => $user->id,
            'title_id' => $title->id,
            'score' => 8,
        ]);
        $review = Review::factory()->approved()->create([
            'title_id' => $title->id,
            'body' => 'Resena aprobada visible en la ficha.',
        ]);

        $this->actingAs($user)
            ->get(route('titles.show', $title))
            ->assertOk()
            ->assertSee($title->title)
            ->assertSee($title->original_title)
            ->assertSee($title->synopsis)
            ->assertSee($genre->name)
            ->assertSee($actor->person->name)
            ->assertSee('8.0')
            ->assertSee($review->body);
    }

    public function test_movie_and_series_runtime_metadata_is_shown_on_public_and_user_details(): void
    {
        $user = User::factory()->create();
        $movie = Title::factory()->published()->create([
            'type' => 'movie',
            'duration_minutes' => 126,
        ]);
        $series = Title::factory()->published()->create([
            'type' => 'series',
            'duration_minutes' => 45,
            'seasons_count' => 3,
            'episodes_count' => 24,
        ]);

        $this->actingAs($user)
            ->get(route('titles.show', $movie))
            ->assertOk()
            ->assertSee('Duración: 126 min');

        $this->get(route('catalog.show', $movie))
            ->assertOk()
            ->assertSee('Duración: 126 min');

        $this->actingAs($user)
            ->get(route('titles.show', $series))
            ->assertOk()
            ->assertSee('3 temporadas')
            ->assertSee('24 episodios')
            ->assertSee('45 min por episodio');

        $this->get(route('catalog.show', $series))
            ->assertOk()
            ->assertSee('3 temporadas')
            ->assertSee('24 episodios')
            ->assertSee('45 min por episodio');
    }

    public function test_a_draft_title_is_not_available_in_the_public_detail(): void
    {
        $user = User::factory()->create();
        $title = Title::factory()->create(['status' => 'draft']);

        $this->actingAs($user)
            ->get(route('titles.show', $title))
            ->assertNotFound();
    }

    public function test_related_titles_are_shown_to_guests_and_after_reviews_for_users(): void
    {
        $user = User::factory()->create();
        $title = Title::factory()->published()->create();
        $genre = Genre::factory()->create();
        $title->genres()->attach($genre);

        $relatedTitles = Title::factory()->published()->count(6)->create();
        foreach ($relatedTitles as $relatedTitle) {
            $relatedTitle->genres()->attach($genre);
        }

        $unrelatedTitle = Title::factory()->published()->create();
        $unrelatedTitle->genres()->attach(Genre::factory()->create());

        $review = Review::factory()->approved()->create([
            'title_id' => $title->id,
            'body' => 'Reseña que aparece antes de los títulos relacionados.',
        ]);

        $publicResponse = $this->get(route('catalog.show', $title))
            ->assertOk()
            ->assertSee('Títulos relacionados');
        foreach ($relatedTitles as $relatedTitle) {
            $publicResponse->assertSee($relatedTitle->title);
        }
        $publicResponse->assertDontSee($unrelatedTitle->title);

        $userResponse = $this->actingAs($user)
            ->get(route('titles.show', $title))
            ->assertOk()
            ->assertSeeInOrder([
                $review->body,
                'Títulos relacionados',
                $relatedTitles->first()->title,
            ]);
        foreach ($relatedTitles as $relatedTitle) {
            $userResponse->assertSee($relatedTitle->title);
        }
        $userResponse->assertDontSee($unrelatedTitle->title);
    }

    public function test_the_detail_displays_configured_streaming_providers(): void
    {
        $user = User::factory()->create();
        $title = Title::factory()->published()->create([
            'streaming_providers' => [
                ['name' => 'Netflix', 'logo_url' => null],
                ['name' => 'Netflix Standard with Ads', 'logo_url' => null],
                ['name' => 'Amazon Prime Video', 'logo_url' => null],
                ['name' => 'Amazon Prime Video with Ads', 'logo_url' => null],
                [
                    'name' => 'SkyShowtime Amazon Channel',
                    'logo_url' => null,
                    'url' => 'https://www.themoviedb.org/tv/123/watch',
                ],
            ],
        ]);

        $this->actingAs($user)
            ->get(route('titles.show', $title))
            ->assertOk()
            ->assertSee('Plataformas de streaming')
            ->assertSee('Netflix')
            ->assertDontSee('Netflix Standard with Ads')
            ->assertSee('Amazon Prime Video')
            ->assertDontSee('Amazon Prime Video with Ads')
            ->assertSee('netflix.com')
            ->assertSee('primevideo.com')
            ->assertSee('https://www.skyshowtime.com/es')
            ->assertDontSee('themoviedb.org/tv/123/watch');

        $this->get(route('catalog.show', $title))
            ->assertOk()
            ->assertSee('Netflix')
            ->assertSee('Amazon Prime Video')
            ->assertSee('https://www.skyshowtime.com/es')
            ->assertDontSee('themoviedb.org/tv/123/watch');
    }
}
