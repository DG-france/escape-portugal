<?php

namespace Tests;

use App\Models\Setting;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\PagesSeeder;
use Database\Seeders\QuizSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush(); // settings are memoised per process
    }

    /** Seed content plus the 30 copied packages and the posts, without the (slow) photo downloads. */
    protected function seedContent(): void
    {
        $this->seed([PagesSeeder::class, CatalogSeeder::class, QuizSeeder::class, ContentSeeder::class]);
        $this->artisan('source:import', ['--only' => 'packages,posts', '--no-images' => true])->assertSuccessful();
    }
}
