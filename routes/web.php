<?php


use App\Http\Livewire\Encaminhamento\Index as EncaminhamentoIndex;
use App\Http\Livewire\User\Index as UsuarioIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::get('/encaminhamento', EncaminhamentoIndex::class)->name('encaminhamento.index');
Route::get('/usuario', UsuarioIndex::class)->middleware('can:admin,App\Models\User')->name('usuario.index');

