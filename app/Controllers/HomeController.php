<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;
use Mini\Models\Category;

final class HomeController extends Controller
{
    /**
     * Page d'accueil - Affiche les derniers produits
     */
    public function index(): void
    {
        // Récupérer les 8 derniers produits pour la page d'accueil
        $products = Product::getLatest(8);
        
        // Récupérer toutes les catégories
        $categories = Category::findAll();
        
        // Appelle le moteur de rendu avec la vue et ses paramètres
        $this->render('home/index', params: [
            'title' => 'Accueil - E-Commerce',
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}