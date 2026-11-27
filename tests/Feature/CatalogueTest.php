<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Restaurant;
use Database\Seeders\RestaurantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_work_with_an_empty_catalogue(): void
    {
        foreach (['/', '/restaurantes', '/categorias', '/contactos'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/restaurantes')->assertSee('Não foram encontrados restaurantes');
        $this->get('/')->assertDontSee('Uma sugestão para descobrir');
    }

    public function test_catalogue_search_and_category_filters_work_together(): void
    {
        $this->seed(RestaurantSeeder::class);
        $category = Category::where('name', 'Portuguesa')->firstOrFail();

        $this->get('/restaurantes?search=Mesa&category='.$category->id)
            ->assertOk()
            ->assertViewHas('restaurants', fn ($items) => $items->total() === 1 && $items->first()->name === 'Mesa da Vila');

        $this->get('/restaurantes?search=Ramen&category='.$category->id)
            ->assertOk()
            ->assertViewHas('restaurants', fn ($items) => $items->isEmpty());
    }

    public function test_sorting_and_pagination_preserve_filters(): void
    {
        $this->seed(RestaurantSeeder::class);
        $this->get('/restaurantes?sort=asc')->assertViewHas('restaurants', fn ($items) => $items->first()->name === 'Balcão Sakura');
        $this->get('/restaurantes?sort=desc')->assertViewHas('restaurants', fn ($items) => $items->first()->name === 'Pátio da Massa');
        $this->get('/restaurantes?sort=desc&search=a')->assertViewHas('restaurants', function ($items) {
            return $items->count() === 6 && str_contains($items->nextPageUrl(), 'sort=desc')
                && str_contains($items->nextPageUrl(), 'search=a');
        });
        $this->get('/restaurantes?sort=asc&page=2')->assertViewHas('restaurants', fn ($items) => $items->count() === 2);
    }

    public function test_invalid_filters_are_rejected(): void
    {
        foreach (['sort=invalid', 'category=999999', 'search[]=Mesa'] as $query) {
            $this->getJson('/restaurantes?'.$query)->assertUnprocessable();
        }
    }

    public function test_category_details_only_list_related_restaurants(): void
    {
        $this->seed(RestaurantSeeder::class);
        $category = Category::where('name', 'Italiana')->firstOrFail();

        $this->get(route('categories.show', $category))->assertOk()
            ->assertViewHas('restaurants', fn ($items) => $items->total() === 2 && $items->every(fn ($restaurant) => $restaurant->category_id === $category->id));
    }

    public function test_details_render_images_and_missing_records_return_404(): void
    {
        $this->seed(RestaurantSeeder::class);
        $restaurant = Restaurant::firstOrFail();
        $restaurant->update(['image_url' => 'https://example.com/restaurant.jpg']);
        $restaurant->category->update(['image_url' => 'https://example.com/category.jpg']);

        $this->get(route('restaurants.show', $restaurant))->assertOk()->assertSee('https://example.com/restaurant.jpg')->assertSee($restaurant->address);
        $this->get(route('categories.show', $restaurant->category))->assertOk()->assertSee('https://example.com/category.jpg');
        $this->get('/restaurantes/999999')->assertNotFound();
        $this->get('/categorias/999999')->assertNotFound();
    }

    public function test_public_pages_include_a_random_restaurant_query_on_each_request(): void
    {
        $this->seed(RestaurantSeeder::class);
        $queries = [];
        DB::listen(function ($query) use (&$queries) {
            if (str_contains(strtolower($query->sql), 'random()')) {
                $queries[] = $query->sql;
            }
        });

        foreach (['/', '/restaurantes', '/categorias', '/restaurantes/1', '/categorias/1'] as $url) {
            $this->get($url)->assertOk()->assertSee('Uma sugestão para descobrir');
        }

        $this->assertCount(5, $queries);
    }
}
