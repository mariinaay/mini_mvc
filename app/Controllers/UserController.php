<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Order;
use Mini\Models\Client;

final class UserController extends Controller
{
    /**
     * Espace client / Mon compte
     */
    public function account(): void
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

        $this->render('user/account', params: [
            'title' => 'Mon compte',
            'orders' => $orders,
        ]);
    }

    /**
     * Liste de tous les clients (ADMIN ou DEBUG)
     */
    public function list(): void
    {
        $clients = Client::findAll();

        $this->render('user/list', params: [
            'title' => 'Liste des clients',
            'clients' => $clients,
        ]);
    }

    /**
     * Modifier le profil
     */
    public function editProfile(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté.",
                'title' => 'Connexion'
            ]);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('user/account', params: [
                'title' => 'Mon compte',
                'orders' => $orders,
            ]);
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $ville = trim($_POST['ville'] ?? '');
        $codePostal = trim($_POST['code_postal'] ?? '');

        if (empty($nom) || empty($prenom) || empty($email)) {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('user/account', params: [
                'title' => 'Mon compte',
                'orders' => $orders,
                'error' => "Les champs nom, prénom et email sont obligatoires."
            ]);
            return;
        }

        $existingClient = Client::findByEmail($email);
        if ($existingClient && $existingClient['id'] != $_SESSION['client']['id']) {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('user/account', params: [
                'title' => 'Mon compte',
                'orders' => $orders,
                'error' => "Cet email est déjà utilisé."
            ]);
            return;
        }

        $updated = Client::update(
            $_SESSION['client']['id'], 
            $nom, 
            $prenom, 
            $email, 
            $telephone, 
            $adresse, 
            $ville, 
            $codePostal
        );

        if ($updated) {
            $_SESSION['client']['nom'] = $nom;
            $_SESSION['client']['prenom'] = $prenom;
            $_SESSION['client']['email'] = $email;
            $_SESSION['client']['telephone'] = $telephone;
            $_SESSION['client']['adresse'] = $adresse;
            $_SESSION['client']['ville'] = $ville;
            $_SESSION['client']['code_postal'] = $codePostal;

            $message = "Profil mis à jour avec succès.";
        } else {
            $message = "Erreur lors de la mise à jour.";
        }

        $clientId = $_SESSION['client']['id'];
        $orders = Order::findByClient($clientId);
        $this->render('user/account', params: [
            'title' => 'Mon compte',
            'orders' => $orders,
            'success' => $updated ? $message : null,
            'error' => !$updated ? $message : null
        ]);
    }

    /**
     * Modifier le mot de passe
     */
    public function changePassword(): void
    {
        if (!isset($_SESSION['client'])) {
            $this->render('user/login', params: [
                'error' => "Vous devez être connecté.",
                'title' => 'Connexion'
            ]);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('user/account', params: [
                'title' => 'Mon compte',
                'orders' => $orders,
            ]);
            return;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $client = Client::findById($_SESSION['client']['id']);

        $error = null;
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $error = "Tous les champs sont obligatoires.";
        } elseif (!password_verify($currentPassword, $client['mot_de_passe'])) {
            $error = "Mot de passe actuel incorrect.";
        } elseif (strlen($newPassword) < 6) {
            $error = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "Les mots de passe ne correspondent pas.";
        }

        if ($error) {
            $clientId = $_SESSION['client']['id'];
            $orders = Order::findByClient($clientId);
            $this->render('user/account', params: [
                'title' => 'Mon compte',
                'orders' => $orders,
                'error' => $error
            ]);
            return;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updated = Client::updatePassword($_SESSION['client']['id'], $hashedPassword);

        $clientId = $_SESSION['client']['id'];
        $orders = Order::findByClient($clientId);
        $this->render('user/account', params: [
            'title' => 'Mon compte',
            'orders' => $orders,
            'success' => $updated ? "Mot de passe modifié avec succès." : null,
            'error' => !$updated ? "Erreur lors de la modification." : null
        ]);
    }
}
