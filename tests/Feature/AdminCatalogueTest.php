<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private array $temporaryFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        parent::tearDown();
    }

    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'portal-test-');
        $this->temporaryFiles[] = $path;
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, null, null, true);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['services.cloudinary' => ['cloud_name' => 'test-cloud', 'api_key' => 'test-key', 'api_secret' => 'test-secret']]);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();
        $this->actingAs($user);

        return $user;
    }

    private function category(): Category
    {
        return Category::create(['name' => 'Portuguesa', 'description' => 'Receitas portuguesas com ingredientes da época.']);
    }

    private function restaurantData(Category $category): array
    {
        return [
            'category_id' => $category->id, 'name' => 'Mesa de Teste',
            'description' => 'Um restaurante de teste com cozinha portuguesa.',
            'address' => 'Rua de Teste, 10', 'city' => 'Lisboa', 'phone' => '',
            'price_range' => 2,
        ];
    }

    private function image(): UploadedFile
    {
        return $this->upload('image.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
    }

    private function fakeCloudinary(bool $deleteFails = false): void
    {
        Http::fake(function (Request $request) use ($deleteFails) {
            if (str_ends_with($request->url(), '/upload')) {
                $data = array_column($request->data(), 'contents', 'name');

                return Http::response(['secure_url' => 'https://res.cloudinary.com/test-cloud/image/upload/test.png', 'public_id' => $data['public_id']]);
            }

            return $deleteFails ? Http::response([], 503) : Http::response(['result' => 'ok']);
        });
    }

    public function test_all_management_routes_require_an_administrator(): void
    {
        $category = $this->category();
        $restaurant = Restaurant::create($this->restaurantData($category));
        $requests = [];
        foreach (['categorias' => $category->id, 'restaurantes' => $restaurant->id] as $resource => $id) {
            foreach (['', '/create', '/'.$id.'/edit', '/'.$id.'/apagar'] as $suffix) {
                $requests[] = ['GET', '/admin/'.$resource.$suffix];
            }
            $requests[] = ['POST', '/admin/'.$resource];
            $requests[] = ['PUT', '/admin/'.$resource.'/'.$id];
            $requests[] = ['DELETE', '/admin/'.$resource.'/'.$id];
        }
        foreach ($requests as [$method, $url]) {
            $this->call($method, $url)->assertRedirect(route('login'));
        }
        $this->actingAs(User::factory()->create());
        foreach ($requests as [$method, $url]) {
            $this->call($method, $url)->assertForbidden();
        }
        $this->assertDatabaseCount('categories', 1);
        $this->assertDatabaseCount('restaurants', 1);
        Http::assertNothingSent();
    }

    public function test_admin_can_create_edit_and_delete_categories(): void
    {
        $this->admin();
        $this->get(route('admin.categories.create'))->assertOk();
        $this->post(route('admin.categories.store'), [
            'name' => 'Italiana', 'description' => 'Massas e pizzas tradicionais italianas.',
            'image_url' => 'https://untrusted.test/image.png', 'image_public_id' => 'untrusted',
        ])->assertRedirect(route('admin.categories.index'))->assertSessionHasNoErrors();
        $category = Category::firstOrFail();
        $this->assertNull($category->image_url);
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Italiana');
        $this->get(route('admin.categories.edit', $category))->assertOk();
        $this->put(route('admin.categories.update', $category), [
            'name' => 'Italiana', 'description' => 'Uma descrição atualizada para a cozinha italiana.',
        ])->assertSessionHasNoErrors();
        $this->get(route('admin.categories.confirm-delete', $category))->assertOk()->assertSee('Confirmar eliminação');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseCount('categories', 0);
        Http::assertNothingSent();
    }

    public function test_admin_can_manage_restaurants_and_move_them_between_categories(): void
    {
        $this->admin();
        $category = $this->category();
        $this->get(route('admin.restaurants.create'))->assertOk();
        $data = $this->restaurantData($category);
        $this->post(route('admin.restaurants.store'), $data)->assertSessionHasNoErrors();
        $restaurant = Restaurant::firstOrFail();
        $this->get(route('admin.restaurants.index'))->assertOk()->assertSee('Mesa de Teste');
        $this->get(route('admin.restaurants.edit', $restaurant))->assertOk();
        $newCategory = Category::create(['name' => 'Italiana', 'description' => 'Uma categoria de cozinha italiana.']);
        $this->put(route('admin.restaurants.update', $restaurant), array_merge($data, ['category_id' => $newCategory->id, 'name' => 'Nova Mesa']))->assertSessionHasNoErrors();
        $this->assertSame($newCategory->id, $restaurant->fresh()->category_id);
        $this->get(route('admin.restaurants.confirm-delete', $restaurant))->assertOk();
        $this->delete(route('admin.restaurants.destroy', $restaurant))->assertRedirect(route('admin.restaurants.index'));
        $this->assertDatabaseCount('restaurants', 0);
        $this->assertDatabaseCount('categories', 2);
    }

    public function test_occupied_categories_cannot_be_deleted_even_with_direct_delete_request(): void
    {
        $this->admin();
        $category = $this->category();
        Restaurant::create($this->restaurantData($category));
        $this->get(route('admin.categories.confirm-delete', $category))->assertOk()->assertDontSee('<button class="danger">', false);
        $this->delete(route('admin.categories.destroy', $category))->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        Http::assertNothingSent();
    }

    public function test_forms_validate_lengths_uniqueness_foreign_keys_and_prices(): void
    {
        $this->admin();
        $category = $this->category();
        $this->post(route('admin.categories.store'), ['name' => 'Portuguesa', 'description' => 'short'])
            ->assertSessionHasErrors(['name', 'description']);
        $this->post(route('admin.categories.store'), ['name' => 'A', 'description' => 'short'])
            ->assertSessionHasErrors(['name', 'description']);
        $this->post(route('admin.restaurants.store'), [
            'name' => 'A', 'category_id' => 9999, 'description' => 'short', 'address' => str_repeat('a', 256),
            'city' => '', 'phone' => str_repeat('1', 31), 'price_range' => 5,
        ])->assertSessionHasErrors(['name', 'category_id', 'description', 'address', 'city', 'phone', 'price_range']);
        $this->assertDatabaseCount('restaurants', 0);
        $this->assertDatabaseCount('categories', 1);
        $this->get(route('admin.restaurants.edit', 9999))->assertNotFound();
    }

    public function test_create_restaurant_explains_when_no_categories_exist(): void
    {
        $this->admin();
        $this->get(route('admin.restaurants.create'))->assertOk()->assertSee('Crie uma categoria')->assertDontSee('Guardar restaurante');
    }

    public function test_invalid_disguised_and_oversized_images_are_rejected_before_upload(): void
    {
        $this->admin();
        foreach ([
            $this->upload('fake.jpg', '<?php echo "not an image";'),
            UploadedFile::fake()->create('large.png', 2049, 'image/png'),
            $this->upload('image.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
        ] as $image) {
            $this->post(route('admin.categories.store'), ['name' => 'Teste', 'description' => 'Uma categoria para testar imagens.', 'image' => $image])
                ->assertSessionHasErrors('image');
        }
        Http::assertNothingSent();
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_signed_upload_replacement_and_removal_work_for_restaurants(): void
    {
        $this->admin();
        $this->fakeCloudinary();
        $data = $this->restaurantData($this->category());
        $this->post(route('admin.restaurants.store'), $data + ['image' => $this->image()])->assertSessionHasNoErrors();
        $restaurant = Restaurant::firstOrFail();
        $oldId = $restaurant->image_public_id;
        $this->assertNotNull($oldId);
        Http::assertSent(function (Request $request) {
            if (! str_ends_with($request->url(), '/upload')) {
                return false;
            }
            $data = array_column($request->data(), 'contents', 'name');
            $expected = sha1('public_id='.$data['public_id'].'&timestamp='.$data['timestamp'].'test-secret');

            return $data['signature'] === $expected && $data['api_key'] === 'test-key';
        });
        $this->put(route('admin.restaurants.update', $restaurant), $data + ['image' => $this->image()])->assertSessionHasNoErrors();
        $this->assertNotSame($oldId, $restaurant->fresh()->image_public_id);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/destroy') && $request['public_id'] === $oldId);
        $this->put(route('admin.restaurants.update', $restaurant), $data + ['remove_image' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($restaurant->fresh()->image_public_id);
        $this->assertNull($restaurant->fresh()->image_url);
    }

    public function test_category_images_are_saved_and_cleaned_on_delete(): void
    {
        $this->admin();
        $this->fakeCloudinary();
        $this->post(route('admin.categories.store'), ['name' => 'Teste', 'description' => 'Uma categoria para testar imagens.', 'image' => $this->image()])
            ->assertSessionHasNoErrors();
        $category = Category::firstOrFail();
        $publicId = $category->image_public_id;
        $this->assertNotNull($category->image_url);
        $this->delete(route('admin.categories.destroy', $category))->assertSessionHasNoErrors();
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/destroy') && $request['public_id'] === $publicId);
    }

    public function test_failed_upload_preserves_existing_data_and_image(): void
    {
        $this->admin();
        $category = $this->category();
        $category->update(['image_url' => 'https://example.com/old.png', 'image_public_id' => 'old']);
        Http::fake(['*' => Http::response([], 503)]);
        $this->from(route('admin.categories.edit', $category))->put(route('admin.categories.update', $category), [
            'name' => 'Changed', 'description' => 'Uma nova descrição para a categoria.', 'image' => $this->image(),
        ])->assertSessionHasErrors('image')->assertSessionHasInput('name', 'Changed');
        $this->assertSame('Portuguesa', $category->fresh()->name);
        $this->assertSame('old', $category->fresh()->image_public_id);
        Http::assertSentCount(1);
    }

    public function test_missing_cloudinary_settings_allow_text_only_saves_but_reject_uploads(): void
    {
        $this->admin();
        config(['services.cloudinary.api_secret' => null]);
        $data = ['name' => 'Teste', 'description' => 'Uma categoria para testar imagens.'];
        $this->post(route('admin.categories.store'), $data + ['image' => $this->image()])->assertSessionHasErrors('image');
        $this->assertDatabaseCount('categories', 0);
        $this->post(route('admin.categories.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('categories', 1);
        Http::assertNothingSent();
    }

    public function test_cleanup_failure_does_not_undo_saved_data_and_reports_a_warning(): void
    {
        $this->admin();
        $category = $this->category();
        $category->update(['image_public_id' => 'old', 'image_url' => 'https://example.com/old.png']);
        $this->fakeCloudinary(deleteFails: true);
        $this->put(route('admin.categories.update', $category), [
            'name' => 'Atualizada', 'description' => 'Uma descrição nova para testar a alteração.', 'image' => $this->image(),
        ])->assertSessionHas('warning')->assertSessionHasNoErrors();
        $this->assertSame('Atualizada', $category->fresh()->name);
        $this->assertNotSame('old', $category->fresh()->image_public_id);
    }

    public function test_upload_and_remove_image_cannot_be_requested_together(): void
    {
        $this->admin();
        $category = $this->category();
        $this->put(route('admin.categories.update', $category), [
            'name' => 'Teste', 'description' => 'Uma categoria para testar imagens.',
            'image' => $this->image(), 'remove_image' => '1',
        ])->assertSessionHasErrors('remove_image');
        Http::assertNothingSent();
    }
}
