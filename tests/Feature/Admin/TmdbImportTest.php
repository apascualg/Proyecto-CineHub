<?php

namespace Tests\Feature\Admin;

use App\Models\Credit;
use App\Models\Genre;
use App\Models\Person;
use App\Models\Title;
use App\Models\User;
use App\Services\TmdbTitleImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TmdbImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'tmdb.token' => 'test-token',
            'tmdb.api_key' => null,
            'tmdb.base_url' => 'https://api.themoviedb.org/3',
            'tmdb.image_base_url' => 'https://image.tmdb.org/t/p',
        ]);
    }

    public function test_admin_can_search_and_import_a_movie_from_tmdb(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Http::fake([
            'api.themoviedb.org/3/search/movie*' => Http::response([
                'results' => [
                    [
                        'id' => 123456,
                        'title' => 'Película desde TMDB',
                        'original_title' => 'TMDB Movie',
                        'release_date' => '2025-01-10',
                    ],
                ],
            ], 200),
            'api.themoviedb.org/3/movie/123456*' => Http::response([
                'id' => 123456,
                'title' => 'Película desde TMDB',
                'original_title' => 'TMDB Movie',
                'overview' => 'Sinopsis importada desde TMDB.',
                'release_date' => '2025-01-10',
                'runtime' => 125,
                'vote_average' => 6.0,
                'poster_path' => '/poster.jpg',
                'backdrop_path' => '/backdrop.jpg',
                'genres' => [
                    ['id' => 18, 'name' => 'Drama'],
                ],
                'credits' => [
                    'cast' => [
                        [
                            'id' => 22,
                            'name' => 'Actor TMDB',
                            'character' => 'Protagonista',
                            'profile_path' => '/actor.jpg',
                        ],
                    ],
                    'crew' => [
                        [
                            'id' => 33,
                            'name' => 'Director TMDB',
                            'job' => 'Director',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tmdb.search', [
                'query' => 'Película',
                'type' => 'movie',
            ]))
            ->assertOk()
            ->assertSee('Película desde TMDB');

        $this->actingAs($admin)
            ->post(route('admin.tmdb.import'), [
                'tmdb_id' => 123456,
                'type' => 'movie',
            ])
            ->assertRedirect();

        $title = Title::where('tmdb_id', 123456)->firstOrFail();
        $this->assertSame('movie', $title->type);
        $this->assertSame('tmdb', $title->source);
        $this->assertSame(125, $title->duration_minutes);
        $this->assertEquals(6.0, (float) $title->tmdb_rating);
        $this->assertDatabaseHas('genres', ['tmdb_id' => 18, 'name' => 'Drama']);
        $this->assertDatabaseHas('people', ['tmdb_id' => 22, 'name' => 'Actor TMDB']);
        $this->assertDatabaseHas('people', ['tmdb_id' => 33, 'name' => 'Director TMDB']);
        $this->assertDatabaseHas('credits', [
            'title_id' => $title->id,
            'role_type' => 'actor',
        ]);
        $this->assertDatabaseHas('credits', [
            'title_id' => $title->id,
            'role_type' => 'director',
        ]);
    }

    public function test_tmdb_rating_is_weighted_as_the_first_rating(): void
    {
        $title = app(TmdbTitleImporter::class)->import([
            'id' => 777,
            'title' => 'Nota inicial',
            'vote_average' => 6.0,
            'release_date' => '2025-01-10',
            'runtime' => 100,
            'genres' => [],
            'credits' => [],
        ], 'movie');

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->actingAs($firstUser)
            ->post(route('titles.ratings.store', $title), ['score' => 4])
            ->assertRedirect(route('titles.show', $title));

        $summary = Title::query()->withRatingsSummary()->findOrFail($title->id);
        $this->assertEquals(5.0, (float) $summary->ratings_avg_score);
        $this->assertSame(2, (int) $summary->ratings_count);

        $this->actingAs($secondUser)
            ->post(route('titles.ratings.store', $title), ['score' => 8])
            ->assertRedirect(route('titles.show', $title));

        $summary = Title::query()->withRatingsSummary()->findOrFail($title->id);
        $this->assertEquals(6.0, (float) $summary->ratings_avg_score);
        $this->assertSame(3, (int) $summary->ratings_count);
    }

    public function test_reimporting_a_tmdb_title_updates_it_without_duplicates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $title = Title::factory()->create([
            'tmdb_id' => 555,
            'source' => 'tmdb',
            'title' => 'Título antiguo',
        ]);

        Http::fake([
            'api.themoviedb.org/3/movie/555*' => Http::response([
                'id' => 555,
                'title' => 'Título actualizado',
                'original_title' => 'Updated title',
                'overview' => 'Sinopsis nueva.',
                'release_date' => '2024-02-01',
                'runtime' => 98,
                'genres' => [],
                'credits' => [],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tmdb.import'), [
                'tmdb_id' => 555,
                'type' => 'movie',
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('titles', 1);
        $this->assertDatabaseHas('titles', [
            'id' => $title->id,
            'tmdb_id' => 555,
            'title' => 'Título actualizado',
            'duration_minutes' => 98,
        ]);
    }

    public function test_a_regular_user_cannot_search_or_import_tmdb_data(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.tmdb.search'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.tmdb.import'), [
                'tmdb_id' => 1,
                'type' => 'movie',
            ])
            ->assertForbidden();
    }

    public function test_missing_tmdb_token_returns_a_search_error(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config([
            'tmdb.token' => null,
            'tmdb.api_key' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tmdb.search', [
                'query' => 'Matrix',
                'type' => 'movie',
            ]))
            ->assertOk()
            ->assertSee('Configura TMDB_API_KEY o TMDB_API_TOKEN');
    }

    public function test_api_key_mode_is_supported(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config([
            'tmdb.token' => null,
            'tmdb.api_key' => 'test-v3-key',
        ]);

        Http::fake([
            'api.themoviedb.org/3/search/movie*' => Http::response([
                'results' => [],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tmdb.search', [
                'query' => 'Matrix',
                'type' => 'movie',
            ]))
            ->assertOk();
    }

    public function test_api_key_is_added_to_every_tmdb_request(): void
    {
        config([
            'tmdb.token' => null,
            'tmdb.api_key' => 'test-v3-key',
        ]);

        Http::fake([
            '*' => Http::response(['results' => []], 200),
        ]);

        $results = app(\App\Services\TmdbService::class)->search('Matrix', 'movie');

        $this->assertSame([], $results);
        Http::assertSent(function ($request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return ($query['api_key'] ?? null) === 'test-v3-key';
        });
    }

    public function test_tmdb_uses_the_bundled_ca_when_env_path_is_from_another_computer(): void
    {
        config([
            'tmdb.token' => null,
            'tmdb.api_key' => 'test-v3-key',
            'tmdb.ca_bundle' => 'Z:\\old-computer\\certs\\cacert.pem',
        ]);

        Http::fake([
            '*' => Http::response(['results' => []], 200),
        ]);

        $results = app(\App\Services\TmdbService::class)->search('Matrix', 'movie');

        $this->assertSame([], $results);
        Http::assertSent(fn ($request): bool => str_contains($request->url(), '/search/movie'));
    }

    public function test_discover_can_filter_by_genre_and_sort_by_rating(): void
    {
        config([
            'tmdb.token' => null,
            'tmdb.api_key' => 'test-v3-key',
        ]);

        Http::fake([
            '*' => Http::response([
                'results' => [
                    ['id' => 1, 'title' => 'Película mejor valorada'],
                ],
            ], 200),
        ]);

        $results = app(\App\Services\TmdbService::class)->discover('movie', [
            'with_genres' => 18,
            'page' => 1,
        ]);

        $this->assertCount(1, $results);
        Http::assertSent(function ($request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return str_contains($request->url(), '/discover/movie')
                && ($query['with_genres'] ?? null) === '18'
                && ($query['sort_by'] ?? null) === 'vote_average.desc'
                && ($query['api_key'] ?? null) === 'test-v3-key';
        });
    }

}
