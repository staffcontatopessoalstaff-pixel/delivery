<?php
// ===================================================================
// ARQUIVO DE CONFIGURAÇÃO DE OPÇÕES DE PRODUTOS (VERSÃO COMPLETA)
// ===================================================================

// --- BLOCOS DE OPÇÕES REUTILIZÁVEIS ---

// Adicionais para Hambúrgueres Gourmet
$gourmetAddons = [
    ['name' => 'Bacon em Fatias', 'price' => 4.00],
    ['name' => 'Cheddar Cremoso', 'price' => 3.50],
    ['name' => 'Anéis de Cebola (4 un)', 'price' => 5.00],
    ['name' => 'Ovo', 'price' => 2.00],
    ['name' => 'Hambúrguer Extra 180g', 'price' => 10.00]
];

// Opções para remover de Hambúrgueres
$gourmetRemove = [
    ['name' => 'Sem Cebola'],
    ['name' => 'Sem Alface'],
    ['name' => 'Sem Tomate']
];

// Adicionais para Lanches Tradicionais
$lancheAdicionais = [
    ['name' => 'Bacon', 'price' => 4.00],
    ['name' => 'Ovo', 'price' => 2.00],
    ['name' => 'Hambúrguer Extra 120g', 'price' => 7.00],
    ['name' => 'Coração', 'price' => 5.00],
    ['name' => 'Calabresa', 'price' => 4.00],
    ['name' => 'Frango', 'price' => 5.00]
];

// Opções para remover de Lanches Tradicionais
$lancheRemove = [
    ['name' => 'Sem Alface'],
    ['name' => 'Sem Tomate'],
    ['name' => 'Sem Milho'],
    ['name' => 'Sem Ervilha'],
    ['name' => 'Sem Batata Palha']
];

// Sabores de Pastéis Tradicionais para Combos
$pastelFlavorsTradicionais = [
    ['name' => 'PASTEL QUEIJO'],
    ['name' => 'PASTEL CARNE'],
    ['name' => 'PASTEL FRANGO'],
    ['name' => 'PASTEL CARNE E OVOS'],
    ['name' => 'PASTEL PIZZA'],
    ['name' => 'PASTEL FRANGO COM QUEIJO'],
    ['name' => 'PASTEL CARNE COM QUEIJO'],
    ['name' => 'PASTEL VEGETARIANO']
];

// Sabores de Pizzas (Reutilizável)
$saboresTradicionais = [
    ['name' => 'Calabresa', 'description' => 'Molho, mussarela e calabresa'],
    ['name' => 'Mussarela', 'description' => 'Molho, mussarela e orégano'],
    ['name' => 'Marguerita', 'description' => 'Molho, mussarela, tomate e manjericão'],
    ['name' => 'Frango com Catupiry', 'description' => 'Molho, mussarela, frango e catupiry'],
    ['name' => 'Portuguesa', 'description' => 'Molho, mussarela, presunto, ovo, cebola e azeitona'],
    ['name' => 'Napolitana', 'description' => 'Molho, mussarela, tomate e parmesão']
];

$saboresEspeciais = [
    ['name' => 'Carne Seca com Catupiry', 'price' => 5.00, 'description' => 'Molho, mussarela, carne seca e catupiry'],
    ['name' => 'Camarão', 'price' => 10.00, 'description' => 'Molho, mussarela e camarão'],
    ['name' => 'Filé Mignon com Cheddar', 'price' => 8.00, 'description' => 'Molho, mussarela, filé e cheddar']
];

$saboresDoces = [
    ['name' => 'Chocolate', 'description' => 'Chocolate ao leite e granulado'],
    ['name' => 'Banana com Canela', 'description' => 'Banana, açúcar e canela'],
    ['name' => 'Prestígio', 'description' => 'Chocolate e coco ralado']
];

// Bordas (Reutilizável)
$bordasRecheadas = [
    ['name' => 'Sem Borda', 'price' => 0.00],
    ['name' => 'Catupiry', 'price' => 5.00],
    ['name' => 'Cheddar', 'price' => 5.00],
    ['name' => 'Chocolate', 'price' => 7.00]
];


// --- CONFIGURAÇÃO PRINCIPAL ---
$productOptions = [
    // --- GOURMET ---
    'gourmet-vip' => [
        ['title' => 'Deseja retirar algo?', 'type' => 'checkbox', 'required' => false, 'min' => 0, 'max' => 3, 'items' => $gourmetRemove],
        ['title' => 'Adicionais', 'type' => 'checkbox', 'required' => false, 'min' => 0, 'max' => 5, 'items' => $gourmetAddons]
    ],
    'gourmet-da-casa' => [
        ['title' => 'Pontos da Carne', 'type' => 'radio', 'required' => true, 'min' => 1, 'max' => 1, 'items' => [
            ['name' => 'Ao Ponto'],
            ['name' => 'Bem Passado'],
            ['name' => 'Mal Passado']
        ]],
        ['title' => 'Adicionais', 'type' => 'checkbox', 'required' => false, 'min' => 0, 'max' => 5, 'items' => $gourmetAddons]
    ],

    // --- LANCHES TRADICIONAIS ---
    'lanche-x-salada' => [
        ['title' => 'Remover', 'type' => 'checkbox', 'required' => false, 'min' => 0, 'max' => 5, 'items' => $lancheRemove],
        ['title' => 'Adicionais', 'type' => 'checkbox', 'required' => false, 'min' => 0, 'max' => 5, 'items' => $lancheAdicionais]
    ],

    // --- PIZZAS GIGANTES (16 FATIAS) ---
    'pizza-gigante-45cm' => [
        ['title' => 'Escolha a Borda', 'items' => $bordasRecheadas],
        ['title' => 'Escolha até 4 Sabores', 'min' => 1, 'max' => 4, 'type' => 'checkbox', 'items' => []] // Items preenchidos dinamicamente na view
    ],
    
    // --- PIZZAS FAMILIA (20 FATIAS) ---
    'pizza-familia-50cm' => [
        ['title' => 'Escolha a Borda', 'items' => $bordasRecheadas],
        ['title' => 'Escolha até 4 Sabores', 'min' => 1, 'max' => 4, 'type' => 'checkbox', 'items' => []]
    ],

    // --- COMBOS ---
    'combo-casal-vip' => [
        ['title' => 'Escolha o 1º Pastel', 'type' => 'radio', 'required' => true, 'min' => 1, 'max' => 1, 'items' => $pastelFlavorsTradicionais],
        ['title' => 'Escolha o 2º Pastel', 'type' => 'radio', 'required' => true, 'min' => 1, 'max' => 1, 'items' => $pastelFlavorsTradicionais]
    ]
];
?>
