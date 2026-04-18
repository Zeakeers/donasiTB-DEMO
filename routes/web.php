<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $campaigns = require resource_path('dummy/campaign.php');
    return view('home.index', compact('campaigns'));
});

Route::get('/laporan', function () {
    $laporans = require resource_path('dummy/laporan.php');
    return view('laporan.index', compact('laporans'));
});

Route::get('/campaign', function () {
    $campaigns = require resource_path('dummy/campaign.php');
    return view('campaign.index', compact('campaigns'));
});

Route::get('/laporan/{id}', function ($id) {
    $laporans = require resource_path('dummy/laporan.php');
    $laporan = collect($laporans)->firstWhere('id', (int)$id);

    if (!$laporan) {
        abort(404);
    }

    // Cari laporan lain dengan tag yang sama sebagai rekomendasi (kecuali laporan ini)
    $related = collect($laporans)->filter(function ($item) use ($laporan) {
        return $item['id'] !== $laporan['id'] && count(array_intersect($item['tags'], $laporan['tags'])) > 0;
    })->take(2);

    // Jika tidak ada yang sama persis tagnya, ambil random (atau 2 pertama)
    if ($related->isEmpty()) {
        $related = collect($laporans)->filter(fn($item) => $item['id'] !== $laporan['id'])->take(2);
    }

    return view('laporan.show', compact('laporan', 'related'));
});
