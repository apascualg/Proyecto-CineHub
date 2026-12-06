<?php

namespace Tests\Feature\Admin;

use App\Models\Credit;
use App\Models\Genre;
use App\Models\Person;
use App\Models\Review;
use App\Models\Title;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_admin_lists_by_relevant_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Person::factory()->create(['name' => 'Ada Lovelace']);
        Person::factory()->create(['name' => 'Grace Hopper']);
        $this->actingAs($admin)
            ->get(route('admin.people.index', ['name' => 'Ada']))
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper');

        User::factory()->create(['name' => 'Ada Usuario', 'email' => 'ada@example.test']);
        User::factory()->create(['name' => 'Grace Usuario', 'email' => 'grace@example.test']);
        $this->get(route('admin.users.index', ['search' => 'ada@example.test']))
            ->assertOk()
            ->assertSee('Ada Usuario')
            ->assertDontSee('Grace Usuario');

        Genre::factory()->create(['name' => 'Drama especial', 'slug' => 'drama-especial']);
        Genre::factory()->create(['name' => 'Aventura', 'slug' => 'aventura']);
        $this->get(route('admin.genres.index', ['search' => 'drama-especial']))
            ->assertOk()
            ->assertSee('Drama especial')
            ->assertDontSee('Aventura');

        $title = Title::factory()->create(['title' => 'La película buscada']);
        $person = Person::factory()->create(['name' => 'Intérprete buscado']);
        Credit::factory()->create([
            'title_id' => $title->id,
            'person_id' => $person->id,
            'character_name' => 'Heroína lunar',
        ]);
        $this->get(route('admin.credits.index', ['search' => 'Heroína lunar']))
            ->assertOk()
            ->assertSee('La película buscada')
            ->assertSee('Intérprete buscado');

        $reviewer = User::factory()->create(['name' => 'Crítico buscado']);
        $reviewTitle = Title::factory()->create(['title' => 'Reseña clave']);
        Review::factory()->create([
            'user_id' => $reviewer->id,
            'title_id' => $reviewTitle->id,
            'headline' => 'El giro inesperado',
        ]);
        $this->get(route('admin.reviews.index', ['search' => 'inesperado']))
            ->assertOk()
            ->assertSee('Reseña clave')
            ->assertSee('Crítico buscado');
    }

    public function test_admin_list_pagination_uses_previous_and_next_buttons_and_keeps_search(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        foreach (range(1, 16) as $number) {
            Person::factory()->create(['name' => 'Listado Persona ' . $number]);
        }

        $response = $this->actingAs($admin)
            ->get(route('admin.people.index', ['name' => 'Listado Persona']));

        $response->assertOk()
            ->assertSee('aria-label="Paginación de personas"', false)
            ->assertSee('Anterior')
            ->assertSee('Siguiente')
            ->assertDontSee('<svg', false)
            ->assertSee('name=Listado%20Persona&amp;page=2', false);
    }
}
