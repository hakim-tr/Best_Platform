<?php

use App\Http\Controllers\AlphabetGameController;
use App\Http\Controllers\AnimalsGameController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PereController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MathGameController;
use App\Http\Controllers\ColorShapeGameController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FlowersController;
use App\Http\Controllers\FruitsGameController;
use App\Http\Controllers\GereLesroutedenfant;
use App\Http\Controllers\GreetingsController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\MonthController;
use App\Http\Controllers\NumberGameController;
use App\Http\Controllers\TransportGameController;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/register',
function (){
    return view('login.register');
})->name('register');
Route::get('/login',function (){
    return view('login.login');
})->name('login');

Route::view('/pere/create', 'pere.create')->name('pere.create');
Route::view('/child/create', 'child.create')->name('child.create');

Route::post('/peres/store', [PereController::class, 'store'])->name('peres.store');
Route::post('/children/store', [ChildController::class, 'store'])->name('children.store');

Route::view('/deconexion', 'deconexion.auth')->name('deconexion');

Route::post('/login-submit', [LoginController::class, 'login'])->name('login.submit');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('pere/dashboard/dashboarddetails', [PereController::class, 'index'])
    ->name('pere.dashboard');

Route::get('/logout',[LoginController::class,'Logout'])->name('logout');


Route::get('/login', function() {
    return view('login.login');
})->name('login');

Route::post('/login',[DashboardController::class,'index'])->name('login.submit');





Route::get('/game', [ColorShapeGameController::class, 'index'])->name('game.index');

// Jouer à un niveau spécifique pour un parent/enfant
Route::get('/game/{childId}/{level}', [ColorShapeGameController::class, 'play'])
     ->name('colorshapes.play');
Route::post('/gamees/colors/{childId}/reset', [ColorShapeGameController::class, 'resetGame'])->name('colors.reset');


// Vérification des réponses
Route::post('/game/check', [ColorShapeGameController::class, 'check'])->name('colorshapes.check');

Route::get('/alphabet/{childId}/{level?}', [AlphabetGameController::class,'play'])->name('alphabet.play');
Route::post('/alphabet/check', [AlphabetGameController::class,'check'])->name('alphabet.check');
Route::post('/games/alphabet/{childId}/reset', [AlphabetGameController::class, 'resetGame'])->name('alphabet.reset');


Route::get('/math/{childId}/{level?}', [MathGameController::class,'play'])->name('math.play');
Route::post('/math/check', [MathGameController::class,'check'])->name('math.check');
Route::get('/child/{child}/dashboard', [ChildController::class, 'dashboard'])->name('child.dashboard');
Route::post('/games/math/{childId}/reset', [MathGameController::class, 'resetGame'])->name('math.reset');


// Animals
Route::get('game/animals/{childId}/{level?}', [AnimalsGameController::class,'play'])->name('animals.play');
Route::post('game/animals/check', [AnimalsGameController::class,'check'])->name('animals.check');
Route::post('/gamees/animals/{childId}/reset', [AnimalsGameController::class, 'resetGame'])->name('animals.reset');

// Fruits
Route::get('game/fruits/{childId}/{level?}', [FruitsGameController::class,'play'])->name('fruits.play');
Route::post('game/fruits/check', [FruitsGameController::class,'check'])->name('fruits.check');
Route::post('/games/fruits/{childId}/reset', [FruitsGameController::class, 'resetGame'])->name('fruits.reset');

// Transport
Route::get('game/transport/{childId}/{level?}', [TransportGameController::class,'play'])->name('transport.play');
Route::post('game/transport/check', [TransportGameController::class,'check'])->name('transport.check');
Route::post('/games/transport/{childId}/reset', [TransportGameController::class, 'resetGame'])->name('transport.reset');
 

Route::get('/alphabet-fr',[GereLesroutedenfant::class,'index'])->name('alphabet.fr');
Route::get('/numbers-fr', [GereLesroutedenfant::class,'create'])->name('numbers.fr');

/* ===============================
|        Numbers Game Routes
================================= */
Route::get('/numbers/{childId}/{level?}', [NumberGameController::class, 'play'])->name('numbers.play');

Route::post('/numbers/check', [NumberGameController::class, 'check'])->name('numbers.check');

Route::get('/memory/{childId}/{level}', [MemoryController::class, 'play'])
    ->name('memory.play');

Route::post('/memory/check', [MemoryController::class, 'checkMatch'])
    ->name('memory.check');

Route::post('/memory/finish', [MemoryController::class, 'finish'])
    ->name('memory.finish');


    // صفحة اختيار المستوى أو الرجوع للعبة
Route::get('/colors/{childId}', [ColorShapeGameController::class, 'play'])
     ->name('colors.index');

// لعب مستوى محدد
Route::get('/colors/{childId}/{level}', [ColorShapeGameController::class, 'play'])
     ->name('colors.play');

// AJAX فحص الجواب
Route::post('/colors/check', [ColorShapeGameController::class, 'check'])
     ->name('colors.check');

Route::get('/gamegame/geertings/{childId}/{level?}', [GreetingsController::class, 'start'])
     ->name('animals.intro');

Route::post('/game/greetings/check', [GreetingsController::class, 'check'])
     ->name('greetings.check');

 Route::get('/game/greetings/{childId}/{level?}', [GreetingsController::class, 'start'])
     ->name('greetings.start');
 Route::post('/gamees/greetings/{childId}/reset', [GreetingsController::class, 'resetGame'])->name('greetings.reset');



// Afficher le jeu pour un enfant à un niveau
Route::get('/family/{childId}/{level}', [FamilyController::class, 'start'])
    ->name('family.start');

Route::post('/family/check', [FamilyController::class, 'check'])
    ->name('family.check');

Route::post('/family/reset/{childId}', [FamilyController::class, 'resetGame'])
    ->name('family.reset');

use App\Http\Controllers\WeekController;

// الصفحة الرئيسية للعبة أسبوعية: تبدأ اللعبة بمستوى سهل تلقائياً
Route::get('/week/{childId}/{level?}', [WeekController::class, 'start'])->name('week.start');

// تحقق من الإجابة (AJAX)
Route::post('/week/check', [WeekController::class, 'check'])->name('week.check');

// إعادة اللعبة لمستوى سهل
Route::post('/week/reset/{childId}', [WeekController::class, 'resetGame'])->name('week.reset');


Route::get('/months/{child}/{level?}', [MonthController::class, 'start'])->name('months.start');
Route::post('/months/check', [MonthController::class, 'check'])->name('months.check');
Route::post('/months/reset/{child}', [MonthController::class, 'reset'])->name('months.reset');


// 🌳🌼 لعبة الأشجار والزهور
Route::get('/flowers/{childId}/{level}', [FlowersController::class,'start'])->name('flowers.start');
Route::post('/flowers/check', [FlowersController::class,'check'])->name('flowers.check');
Route::post('/flowers/reset/{childId}', [FlowersController::class,'reset'])->name('flowers.reset');
