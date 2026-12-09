<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_users_without_tmdb_titles(): void
    {
        $this->seed();
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('titles', 0);
    }

    public function test_database_seeder_is_repeatable(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('titles', 0);
    }
}
