<?php
namespace App\Controllers;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->page('home', ['titre' => 'Accueil']);
    }
}
