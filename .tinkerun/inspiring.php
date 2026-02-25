<?php

use Illuminate\Foundation\Inspiring;
use App\Models\Categorie;
use App\Models\Plat;
Inspiring::quote();
// $categories = [
//     ["titre" => "Plats principaux", "photo" => null],
//     ["titre" => "Desserts", "photo" => null],
//     ["titre" => "Boissons", "photo" => null],
// ];

// foreach ($categories as $cat) {
//     $category = new Categorie();
//     $category->titre = $cat["titre"];
//     $category->photo = $cat["photo"];
//     $category->save();
// }
///////////////////////////////////
// $plats = [
//     [
//         "categorie_id" => 1,
//         "intitule" => "Steak Frites",
//         "description" => "Steak grillé avec frites",
//         "prix" => 12.50,
//         "photo" => null
//     ],
//     [
//         "categorie_id" => 2,
//         "intitule" => "Tiramisu",
//         "description" => "Dessert italien",
//         "prix" => 6.00,
//         "photo" => null
//     ],
// ];

// foreach ($plats as $p) {
//     $plat = new Plat();
//     $plat->categorie_id = $p["categorie_id"];
//     $plat->intitule = $p["intitule"];
//     $plat->description = $p["description"];
//     $plat->prix = $p["prix"];
//     $plat->photo = $p["photo"];
//     $plat->save();
// }
// Plat::all();