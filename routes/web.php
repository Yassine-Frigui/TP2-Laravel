<?php
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return view('test');
});
Route::get('/bonjour' , function ()
{
return '<h1> Bonjour Laravel <h1>';
});

Route::get('/utilisateur/{nom}', function($nom){
return "Bonjour , $nom ! ";
});

Route::get('/utilisateur/{nom}', function ($nom) { 
    return "<h1>Profil de $nom</h1> 
            <p>Bienvenue sur votre page !</p>"; 
}); 
 
Route::get('/profile', function () { 
    return view('profile', [ 
        'nom'   => 'Yassine', 
        'age'   => 22, 
        'ville' => 'Tunis' 
    ]); 
}); 
Route::get('/article/{id}/{titre}', function ($id, $titre) { 
    return "<h1>Article #$id : $titre</h1>"; 
}); 
Route::get('/bonjour/{nom?}', function ($nom = 'Visiteur') { 
return "<h1>Bonjour, $nom !</h1>"; 
}); 

Route::get('/produit/{id}', function ($id) { 
return "<h1>Produit #$id</h1>"; 
})->where('id', '[0-9]+');

Route::get('/produits', function () { 
 
    $produits = [ 
        ['nom' => 'Ordinateur', 'prix' => 899], 
        ['nom' => 'Souris', 'prix' => 25], 
        ['nom' => 'Clavier', 'prix' => 65], 
        ['nom' => 'Écran', 'prix' => 299], 
    ]; 
 
    return view('produits', ['produits' => $produits]); 
}); 
Route::get ('calc/{a}/{b}',
function($a,$b)
{
$somme=$a+$b;

return "La somme de $a et $b est $somme";
}

);


Route::get ('age/{age}',
function($age)
{
if ($age < 18) { 
    $res = "Mineur";
    }
else {
    $res="Majeur";
}
return "vous êtes $res";

}
);


Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/services', [PageController::class, 'services']);
