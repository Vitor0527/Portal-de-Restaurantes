<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Portuguesa',
                'description' => 'Sabores tradicionais portugueses, com pratos regionais e receitas caseiras.',
                'restaurants' => [
                    ['name' => 'Mesa da Vila', 'description' => 'Cozinha portuguesa com bacalhau no forno e pratos do dia preparados com produtos da época.', 'address' => 'Rua de Exemplo, 12', 'city' => 'Lisboa', 'price_range' => 2],
                    ['name' => 'Cantinho do Largo', 'description' => 'Um espaço acolhedor dedicado aos petiscos tradicionais e aos assados de domingo.', 'address' => 'Largo de Exemplo, 8', 'city' => 'Porto', 'price_range' => 2],
                ],
            ],
            [
                'name' => 'Italiana',
                'description' => 'Massas, pizzas e outras especialidades inspiradas na cozinha italiana.',
                'restaurants' => [
                    ['name' => 'Forno e Manjericão', 'description' => 'Pizzas de massa fina feitas no forno e massas frescas com molhos preparados na casa.', 'address' => 'Rua de Exemplo, 25', 'city' => 'Braga', 'price_range' => 2],
                    ['name' => 'Pátio da Massa', 'description' => 'Risotos cremosos e massas recheadas num ambiente tranquilo para jantar em família.', 'address' => 'Travessa de Exemplo, 4', 'city' => 'Coimbra', 'price_range' => 3],
                ],
            ],
            [
                'name' => 'Vegetariana',
                'description' => 'Pratos sem carne nem peixe, com legumes, cereais e ingredientes da estação.',
                'restaurants' => [
                    ['name' => 'Horta à Mesa', 'description' => 'Refeições vegetarianas com legumes da estação, sopas caseiras e opções veganas.', 'address' => 'Rua de Exemplo, 31', 'city' => 'Lisboa', 'price_range' => 1],
                    ['name' => 'Folha Verde', 'description' => 'Hambúrgueres de leguminosas, saladas completas e pratos vegetarianos para partilhar.', 'address' => 'Praça de Exemplo, 6', 'city' => 'Aveiro', 'price_range' => 2],
                ],
            ],
            [
                'name' => 'Japonesa',
                'description' => 'Especialidades japonesas, desde sushi e sashimi a pratos quentes e ramen.',
                'restaurants' => [
                    ['name' => 'Jardim do Ramen', 'description' => 'Tigelas de ramen com caldos preparados lentamente e acompanhamentos tradicionais.', 'address' => 'Rua de Exemplo, 42', 'city' => 'Porto', 'price_range' => 2],
                    ['name' => 'Balcão Sakura', 'description' => 'Uma seleção de sushi e sashimi servida ao balcão, com menus de degustação ao jantar.', 'address' => 'Avenida de Exemplo, 15', 'city' => 'Faro', 'price_range' => 4],
                ],
            ],
        ];

        foreach ($categories as $data) {
            $category = Category::firstOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description']],
            );

            foreach ($data['restaurants'] as $restaurant) {
                $category->restaurants()->firstOrCreate(
                    ['name' => $restaurant['name']],
                    $restaurant,
                );
            }
        }
    }
}
