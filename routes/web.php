<?php

use App\Http\Controllers\BiDashboardController;
use App\Http\Controllers\BiPublicController;
use App\Http\Controllers\CompanyLoginController;
use App\Http\Controllers\CompanyRegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\MagicLinkController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\AwardDrawController;
use App\Http\Controllers\WinnersController;
use App\Models\LandingPageSection;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.old');
Route::get('/vencedores', [WinnersController::class, 'index'])->name('winners');

// Tela de Sorteio para TV (somente admin logado)
Route::middleware(['auth'])->group(function () {
    Route::get('/sorteio', [AwardDrawController::class, 'index'])->name('sorteio.index');
    Route::post('/sorteio/{award}/sortear', [AwardDrawController::class, 'draw'])->name('sorteio.draw');
});

// BI Dashboard para TV
Route::get('/bi', [BiDashboardController::class, 'index'])->name('bi.dashboard');
Route::get('/bi/data', [BiDashboardController::class, 'data'])->name('bi.data');
Route::get('/bi/export', [BiDashboardController::class, 'export'])->middleware('auth')->name('bi.export');
Route::post('/bi/request-code', [BiDashboardController::class, 'requestCode'])->name('bi.request-code');
Route::get('/bi/check-auth', [BiDashboardController::class, 'checkAuth'])->name('bi.check-auth');

// BI Público (dados globais, sem empresas)
Route::get('/bi-publico', [BiPublicController::class, 'index'])->name('bi.public');
Route::get('/bi-publico/data', [BiPublicController::class, 'data'])->name('bi.public.data');
Route::get('/bi-publico/export', [BiPublicController::class, 'export'])->name('bi.public.export');
Route::post('/bi-publico/request-code', [BiPublicController::class, 'requestCode'])->name('bi.public.request-code');
Route::get('/bi-publico/check-auth', [BiPublicController::class, 'checkAuth'])->name('bi.public.check-auth');

Route::middleware('throttle:5,1')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::get('/auth/magic/{audience}', [MagicLinkController::class, 'authenticate'])->name('auth.magic');

Route::post('/logout', LogoutController::class)->name('logout');

Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');
Route::get('/vote/{category:slug}', [VoteController::class, 'show'])->name('vote.show');
Route::get('/votacao/{category:slug}', [VoteController::class, 'show'])->name('vote.category');

Route::get('/empresa/cadastro', [CompanyRegisterController::class, 'show'])->name('company.register');
Route::post('/empresa/cadastro', [CompanyRegisterController::class, 'store'])
    ->middleware('throttle:5,1')->name('company.register.store');

// DESABILITADO - Página Individual de Empresa
// Route::get('/empresa/{company:slug}', [VoteController::class, 'company'])->name('vote.company');

// DESABILITADO - Login de Empresa
// Route::middleware('throttle:5,1')->group(function () {
//     Route::get('/empresa/login', [CompanyLoginController::class, 'show'])->name('company.login');
//     Route::post('/empresa/login/enviar-codigo', [CompanyLoginController::class, 'sendCode'])->name('company.login.send-code');
//     Route::post('/empresa/login/verificar-codigo', [CompanyLoginController::class, 'verifyCode'])->name('company.login.verify-code');
// });

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/vote/{category:slug}/{company}', [VoteController::class, 'store'])->name('vote.store');
});

// Sitemap
Route::get('/sitemap.xml', function () {
    $categories = \App\Models\Category::where('is_active', true)->get();

    $content = '<?xml version="1.0" encoding="UTF-8"?>';
    $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Página inicial
    $content .= '<url>';
    $content .= '<loc>https://melhores.valedoxingu.com.br</loc>';
    $content .= '<changefreq>daily</changefreq>';
    $content .= '<priority>1.0</priority>';
    $content .= '</url>';

    if (LandingPageSection::isHomeMode(LandingPageSection::HOME_RESULTS)) {
        $content .= '<url>';
        $content .= '<loc>https://melhores.valedoxingu.com.br/vencedores</loc>';
        $content .= '<changefreq>weekly</changefreq>';
        $content .= '<priority>0.9</priority>';
        $content .= '</url>';
    }

    // Página de votação
    $content .= '<url>';
    $content .= '<loc>https://melhores.valedoxingu.com.br/vote</loc>';
    $content .= '<changefreq>daily</changefreq>';
    $content .= '<priority>0.9</priority>';
    $content .= '</url>';

    // Categorias
    foreach ($categories as $category) {
        $content .= '<url>';
        $content .= '<loc>https://melhores.valedoxingu.com.br/vote/' . $category->slug . '</loc>';
        $content .= '<changefreq>daily</changefreq>';
        $content .= '<priority>0.7</priority>';
        $content .= '</url>';
    }

    $content .= '</urlset>';

    return response($content, 200)->header('Content-Type', 'application/xml');
});
