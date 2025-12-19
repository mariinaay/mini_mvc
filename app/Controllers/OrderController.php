<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Order;
use Mini\Models\Product;
use Mini\Models\Cart;

final class OrderController extends Controller
{
    /**
     * Page de validation de commande (checkout)
     */
    public function checkout(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté pour passer commande.",
                'title' => 'Connexion'
            ]);
            return;
        }

        if (Cart::isEmpty()) {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Votre panier est vide.",
                'title' => 'Panier'
            ]);
            return;
        }

        $cartDetails = Cart::getContents();
        $total = Cart::getTotal();
        $client = $_SESSION['client'];

        $this->render('orders/checkout', params: [
            'cartDetails' => $cartDetails,
            'total' => $total,
            'client' => $client,
            'title' => 'Validation de la commande'
        ]);
    }

    /**
     * Traiter la commande
     */
    public function process(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'title' => 'Panier'
            ]);
            return;
        }

        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté pour passer commande.",
                'title' => 'Connexion'
            ]);
            return;
        }

        if (Cart::isEmpty()) {
            $cartDetails = Cart::getContents();
            $total = Cart::getTotal();
            $this->render('cart/index', params: [
                'cartDetails' => $cartDetails,
                'total' => $total,
                'error' => "Votre panier est vide.",
                'title' => 'Panier'
            ]);
            return;
        }

        $clientId = $_SESSION['client']['id'];
        $client = $_SESSION['client'];

        $adresse = trim($_POST['adresse'] ?? $client['adresse']);
        $ville = trim($_POST['ville'] ?? $client['ville']);
        $codePostal = trim($_POST['code_postal'] ?? $client['code_postal']);
        $pays = trim($_POST['pays'] ?? $client['pays'] ?? 'France');

        if (empty($adresse) || empty($ville) || empty($codePostal)) {
            $this->render('orders/checkout', params: [
                'cartDetails' => Cart::getContents(),
                'total' => Cart::getTotal(),
                'client' => $client,
                'error' => "L'adresse de livraison est incomplète.",
                'title' => 'Validation de la commande'
            ]);
            return;
        }

        $errors = Cart::validateStock();
        if (!empty($errors)) {
            $this->render('cart/index', params: [
                'cartDetails' => Cart::getContents(),
                'total' => Cart::getTotal(),
                'error' => implode(' ', $errors),
                'title' => 'Panier'
            ]);
            return;
        }

        try {
            $total = Cart::getTotal();
            $cartItems = Cart::prepareForOrder();

            $commandeId = Order::create(
                $clientId,
                $total,
                $adresse,
                $ville,
                $codePostal,
                $pays
            );

            Order::addItems($commandeId, $cartItems);

            foreach ($cartItems as $item) {
                Product::updateStock($item['product_id'], $item['quantite']);
            }

            Cart::clear();

            $order = Order::findById($commandeId);
            $orderDetails = Order::getOrderDetails($commandeId);

            $this->render('orders/confirmation', params: [
                'order' => $order,
                'orderDetails' => $orderDetails,
                'success' => "Votre commande a été enregistrée avec succès !",
                'title' => 'Confirmation de commande'
            ]);

        } catch (\Exception $e) {
            $this->render('cart/index', params: [
                'cartDetails' => Cart::getContents(),
                'total' => Cart::getTotal(),
                'error' => "Une erreur est survenue lors de la commande : " . $e->getMessage(),
                'title' => 'Panier'
            ]);
        }
    }

    /**
     * Page de confirmation de commande
     */
    public function confirmation(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('home/index', params: [
                'error' => "Vous devez être connecté.",
                'title' => 'Accueil'
            ]);
            return;
        }

        $commandeId = $_GET['id'] ?? null;
        if (!$commandeId) {
            $this->render('home/index', params: [
                'error' => "Commande introuvable.",
                'title' => 'Accueil'
            ]);
            return;
        }

        $order = Order::findById((int)$commandeId);
        if (!$order || $order['client_id'] != $_SESSION['client']['id']) {
            $this->render('home/index', params: [
                'error' => "Commande introuvable.",
                'title' => 'Accueil'
            ]);
            return;
        }

        $orderDetails = Order::getOrderDetails((int)$commandeId);
        $this->render('orders/confirmation', params: [
            'order' => $order,
            'orderDetails' => $orderDetails,
            'title' => 'Confirmation de commande'
        ]);
    }

    /**
     * Historique des commandes du client
     */
    public function history(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté.",
                'title' => 'Connexion'
            ]);
            return;
        }

        $clientId = $_SESSION['client']['id'];
        $orders = Order::findByClient($clientId);

        $this->render('orders/history', params: [
            'orders' => $orders,
            'title' => 'Historique de mes commandes'
        ]);
    }

    /**
     * Détail d'une commande
     */
    public function show(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté.",
                'title' => 'Connexion'
            ]);
            return;
        }

        $commandeId = $_GET['id'] ?? null;
        if (!$commandeId) {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('orders/history', params: [
                'orders' => $orders,
                'title' => 'Historique de mes commandes'
            ]);
            return;
        }

        $order = Order::findById((int)$commandeId);
        if (!$order || $order['client_id'] != $_SESSION['client']['id']) {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('orders/history', params: [
                'orders' => $orders,
                'error' => "Commande introuvable.",
                'title' => 'Historique de mes commandes'
            ]);
            return;
        }

        $orderDetails = Order::getOrderDetails((int)$commandeId);
        $this->render('orders/detail', params: [
            'order' => $order,
            'orderDetails' => $orderDetails,
            'title' => 'Commande #' . $order['numero_commande']
        ]);
    }
}
