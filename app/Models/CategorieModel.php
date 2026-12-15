<?php
namespace App\Models;

use PDO;

class CategorieModel
{
    public function __construct(private PDO $db) {}

    /** Retourne toutes les catégories (id, nom). */
    public function liste_categories(): array
    {
        return $this->db->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
    }
}
