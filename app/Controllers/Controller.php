<?php
namespace App\Controllers;

use App\Models\CategorieModel;
use Flight;

/** Contrôleur de base : fournit page(), le rendu commun header + contenu + footer dans le layout. */
abstract class Controller
{
    protected function page(string $vue, array $donnees = []): void
    {
        $categories = (new CategorieModel(Flight::db()))->liste_categories();

        Flight::render('partials/header', ['categories' => $categories], 'header');
        Flight::render('partials/footer', $donnees, 'footer');
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', $donnees);
    }
}
