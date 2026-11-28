<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser texto.',
    'email' => 'Introduza um endereço de email válido.',
    'lowercase' => 'O campo :attribute deve estar em minúsculas.',
    'unique' => 'Este :attribute já está registado.',
    'confirmed' => 'A confirmação de :attribute não coincide.',
    'min' => ['string' => 'O campo :attribute deve ter pelo menos :min caracteres.'],
    'max' => ['string' => 'O campo :attribute não pode ultrapassar :max caracteres.', 'file' => 'A imagem não pode ultrapassar 2 MB.'],
    'between' => ['numeric' => 'O campo :attribute deve estar entre :min e :max.'],
    'image' => 'O ficheiro deve ser uma imagem válida.',
    'mimes' => 'A imagem deve ser JPEG, PNG ou WebP.',
    'uploaded' => 'Não foi possível receber a imagem. Verifique o tamanho do ficheiro e tente novamente.',
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'prohibited' => 'Escolha apenas uma opção: enviar uma nova imagem ou remover a atual.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'exists' => 'A opção selecionada para :attribute não existe.',
    'in' => 'A opção selecionada para :attribute é inválida.',
    'attributes' => [
        'name' => 'nome', 'email' => 'email', 'password' => 'palavra-passe',
        'search' => 'pesquisa', 'category' => 'categoria', 'sort' => 'ordenação',
        'description' => 'descrição', 'category_id' => 'categoria', 'address' => 'morada',
        'city' => 'cidade', 'phone' => 'telefone', 'price_range' => 'nível de preço',
        'image' => 'imagem', 'remove_image' => 'remover imagem',
    ],
];
