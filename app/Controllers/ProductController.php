<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Product;
use Mini\Models\Category;

final class ProductController extends Controller
{
    /**
     * Liste de tous les produits
     */
    public function index(): void
    {
        // Récupérer le filtre par catégorie ou recherche si présent
        $categoryId = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;
        
        if ($search) {
            $products = Product::search($search);
        } elseif ($categoryId) {
            $products = Product::findByCategory((int)$categoryId);
        } else {
            $products = Product::findAll();
        }
        
        $categories = Category::findAll();
        
        $this->render('products/index', params: [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $categoryId,
            'searchTerm' => $search,
            'title' => 'Nos Produits'
        ]);
    }

    /**
     * Détail d'un produit
     */
    public function show(): void
    {
        // Récupérer l'ID depuis l'URL
        $id = $_GET['id'] ?? null;

        // Vérification de l'ID
        if (!$id) {
            $products = Product::findAll();
            $categories = Category::findAll();
            $this->render('products/index', params: [
                'products' => $products,
                'categories' => $categories,
                'error' => "Produit introuvable.",
                'title' => 'Nos Produits'
            ]);
            return;
        }

        $product = Product::findById((int)$id);

        // Vérification que le produit existe
        if (!$product) {
            $products = Product::findAll();
            $categories = Category::findAll();
            $this->render('products/index', params: [
                'products' => $products,
                'categories' => $categories,
                'error' => "Ce produit n'existe pas.",
                'title' => 'Nos Produits'
            ]);
            return;
        }

        $this->render('products/detail', params: [
            'product' => $product,
            'title' => $product['nom']
        ]);
    }
}
