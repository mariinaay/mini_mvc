<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Cart;
use Mini\Models\Product;

final class CartController extends Controller
{
    // Afficher le panier
    public function index(): void
    {
        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();

        $this->render('cart/index', params: [
            'cartDetails' => $cartDetails,
            'total' => $total,
            'title' => 'Mon Panier'
        ]);
    }

    // Ajouter un produit au panier
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $products = Product::findAll();
            $this->render('products/index', params: [
                'products' => $products,
                'error' => "Requête invalide.",
                'title' => 'Nos Produits'
            ]);
            return;
        }

        $productId = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);

        if ($productId <= 0 || $quantity < 1) {
            $products = Product::findAll();
            $this->render('products/index', params: [
                'products' => $products,
                'error' => "Données invalides.",
                'title' => 'Nos Produits'
            ]);
            return;
        }

        $added = Cart::add($productId, $quantity);

        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();

        if ($added) {
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'success' => "Produit ajouté au panier !",
                'title' => 'Mon Panier'
            ]);
        } else {
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Impossible d'ajouter ce produit (stock insuffisant).",
                'title' => 'Mon Panier'
            ]);
        }
    }

    // Mettre à jour la quantité d'un produit
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Requête invalide.",
                'title' => 'Mon Panier'
            ]);
            return;
        }

        $productId = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 0);

        if ($productId <= 0) {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Produit introuvable.",
                'title' => 'Mon Panier'
            ]);
            return;
        }

        $updated = Cart::update($productId, $quantity);
        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();

        if ($updated) {
            $message = $quantity > 0 ? "Panier mis à jour." : "Produit retiré du panier.";
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'success' => $message,
                'title' => 'Mon Panier'
            ]);
        } else {
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Stock insuffisant.",
                'title' => 'Mon Panier'
            ]);
        }
    }

    // Supprimer un produit du panier
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Requête invalide.",
                'title' => 'Mon Panier'
            ]);
            return;
        }

        $productId = intval($_POST['product_id'] ?? 0);
        $removed = Cart::remove($productId);

        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();

        if ($removed) {
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'success' => "Produit retiré du panier.",
                'title' => 'Mon Panier'
            ]);
        } else {
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Produit introuvable.",
                'title' => 'Mon Panier'
            ]);
        }
    }

    // Vider le panier
    public function clear(): void
    {
        Cart::clear();
        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();

        $this->render('cart/index', params: [
            'cartDetails' => $cartDetails,
            'total' => $total,
            'success' => "Panier vidé.",
            'title' => 'Mon Panier'
        ]);
    }

}