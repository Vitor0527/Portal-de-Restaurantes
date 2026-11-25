<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Restaurant;
use Database\Seeders\RestaurantSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_data_can_be_seeded_twice_without_duplicates(): void
    {
        $this->seed(RestaurantSeeder::class);
        $this->seed(RestaurantSeeder::class);

        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('restaurants', 8);
        $this->assertDatabaseCount('users', 0);

        $category = Category::where('name', 'Portuguesa')->firstOrFail();

        $this->assertCount(2, $category->restaurants);
        $this->assertTrue($category->restaurants->first()->category->is($category));
    }

    public function test_a_category_with_restaurants_cannot_be_deleted(): void
    {
        $this->seed(RestaurantSeeder::class);

        $this->expectException(QueryException::class);

        Category::where('name', 'Portuguesa')->firstOrFail()->delete();
    }

    public function test_a_restaurant_cannot_reference_a_missing_category(): void
    {
        $this->seed(RestaurantSeeder::class);
        $restaurant = Restaurant::firstOrFail();

        $this->expectException(QueryException::class);

        $restaurant->update(['category_id' => Category::max('id') + 1]);
    }

    public function test_an_empty_category_can_be_deleted_without_affecting_other_restaurants(): void
    {
        $this->seed(RestaurantSeeder::class);
        $category = Category::where('name', 'Portuguesa')->firstOrFail();
        $category->restaurants()->delete();
        $category->delete();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseCount('restaurants', 6);
    }

    public function test_seeding_preserves_edits_to_existing_restaurants(): void
    {
        $this->seed(RestaurantSeeder::class);
        $restaurant = Restaurant::firstOrFail();
        $restaurant->update(['description' => 'Descrição atualizada pelo administrador.']);

        $this->seed(RestaurantSeeder::class);

        $this->assertSame('Descrição atualizada pelo administrador.', $restaurant->fresh()->description);
    }
}
