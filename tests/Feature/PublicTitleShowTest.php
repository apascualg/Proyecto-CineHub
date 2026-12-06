<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Title;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTitleShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_open_a_public_title_and_see_its_runtime_and_related_titles(): void
    {
        $genre = Genre::factory()->create();
        $title = Title::factory()->published()->movie()->create([
            'title' => 'Película pública',
            'duration_minutes' => 125,
        ]);
        $related = Title::factory()->published()->create([
            'title' => 'Película relacionada',
        ]);
        $title->genres()->attach($genre);
        $related->genres()->attach($genre);

        $this->get(route('catalog.show', $title))
            ->assertOk()
            ->assertSee('Película pública')
            ->assertSee('Duración: 125 min')
            ->assertSee('Película relacionada');
    }
}
