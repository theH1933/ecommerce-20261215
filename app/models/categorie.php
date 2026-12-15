<?php

/** Retourne toutes les catégories de la boutique. */
function liste_categories(): array
{
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}
