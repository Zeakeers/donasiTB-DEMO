<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $campaigns = require resource_path('dummy/campaign.php');
    return view('home.index', compact('campaigns'));
})->name('home');

Route::get('/laporan', function (\Illuminate\Http\Request $request) {
    $laporans = collect(require resource_path('dummy/laporan.php'));
    
    // Pagination logic (max 6 items per page)
    $perPage = 6;
    $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
    $currentItems = $laporans->slice(($currentPage - 1) * $perPage, $perPage)->values();
    
    $paginatedLaporans = new \Illuminate\Pagination\LengthAwarePaginator(
        $currentItems, 
        $laporans->count(), 
        $perPage, 
        $currentPage,
        [
            'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query() 
        ]
    );
    
    return view('laporan.index', ['laporans' => $paginatedLaporans]);
})->name('laporan');

Route::get('/campaign', function (\Illuminate\Http\Request $request) {
    $campaigns = collect(require resource_path('dummy/campaign.php'));
    
    $selectedCategory = $request->query('category');
    if ($selectedCategory) {
        $campaigns = $campaigns->where('category', $selectedCategory);
    }
    
    // Pagination logic (max 6 items per page)
    $perPage = 6;
    $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
    $currentItems = $campaigns->slice(($currentPage - 1) * $perPage, $perPage)->values();
    
    $paginatedCampaigns = new \Illuminate\Pagination\LengthAwarePaginator(
        $currentItems, 
        $campaigns->count(), 
        $perPage, 
        $currentPage,
        [
            'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query() 
        ]
    );
    
    return view('campaign.index', [
        'campaigns' => $paginatedCampaigns,
        'selectedCategory' => $selectedCategory
    ]);
})->name('campaign');

Route::get('/laporan/{id}', function ($id) {
    $laporans = require resource_path('dummy/laporan.php');
    $laporan = collect($laporans)->firstWhere('id', (int) $id);

    if (!$laporan) {
        abort(404);
    }

    // Cari laporan lain dengan tag yang sama sebagai rekomendasi   
    $related = collect($laporans)->filter(function ($item) use ($laporan) {
        return $item['id'] !== $laporan['id'] && count(array_intersect($item['tags'], $laporan['tags'])) > 0;
    })->take(2);

    // Jika tidak ada yang sama persis tagnya, ambil random
    if ($related->isEmpty()) {
        $related = collect($laporans)->filter(fn($item) => $item['id'] !== $laporan['id'])->take(2);
    }

    return view('laporan.show', compact('laporan', 'related'));
})->name('laporan.show');

Route::get('/profile', function () {
    return view('profile.index');
})->name('profile');
