<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $featuredProducts = [
        ['id' => 3, 'name' => 'Gentle Balancing Toner', 'price' => 180000, 'short_description' => 'Balances and refreshes skin.', 'volume' => '100ml', 'stock_quantity' => 15, 'image_url' => 'assets/images/gentle-balancing-toner.png'],
        ['id' => 4, 'name' => 'Pure Micellar Cleansing Water', 'price' => 120000, 'short_description' => 'Gently cleanses and removes makeup.', 'volume' => '200ml', 'stock_quantity' => 20, 'image_url' => 'assets/images/pure-micellar-cleansing-water.png'],
    ];

    $pursleyProducts = [
        ['id' => 3, 'name' => 'Gentle Balancing Toner', 'price' => 180000, 'short_description' => 'Balances and refreshes skin.', 'volume' => '100ml', 'stock_quantity' => 15, 'image_url' => 'assets/images/gentle-balancing-toner.png'],
    ];

    $radianceProducts = [
        ['id' => 4, 'name' => 'Pure Micellar Cleansing Water', 'price' => 120000, 'short_description' => 'Gently cleanses and removes makeup.', 'volume' => '200ml', 'stock_quantity' => 20, 'image_url' => 'assets/images/pure-micellar-cleansing-water.png'],
    ];

    return view('beranda', [
        'featured_products' => $featuredProducts,
        'pursley_products' => $pursleyProducts,
        'radiance_products' => $radianceProducts,
    ]);
});

Route ::get('/posts', [App\Http\Controllers\PostController::class, 'index']);

