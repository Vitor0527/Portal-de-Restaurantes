<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser texto.',
    'email' => 'Introduza um endereço de email válido.',
    'lowercase' => 'O campo :attribute deve estar em minúsculas.',
    'unique' => 'Este :attribute já está registado.',
    'confirmed' => 'A confirmação de :attribute não coincide.',
    'min' => ['string' => 'O campo :attribute deve ter pelo menos :min caracteres.'],
    'max' => ['string' => 'O campo :attribute não pode ultrapassar :max caracteres.'],
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'exists' => 'A opção selecionada para :attribute não existe.',
    'in' => 'A opção selecionada para :attribute é inválida.',
    'attributes' => [
        'name' => 'nome', 'email' => 'email', 'password' => 'palavra-passe',
        'search' => 'pesquisa', 'category' => 'categoria', 'sort' => 'ordenação',
    ],
];
