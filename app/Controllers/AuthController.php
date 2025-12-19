<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\Client;

final class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function loginForm(): void
    {
        if (isset($_SESSION['client'])) {
            $this->render('home/index', params: [
                'success' => "Vous êtes déjà connecté.",
                'title' => 'Accueil'
            ]);
            return;
        }

        $this->render('auth/login', params: [
            'title' => 'Connexion'
        ]);
    }

    // Traiter la connexion
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('auth/login', params: [
                'error' => "Requête invalide.",
                'title' => 'Connexion'
            ]);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->render('auth/login', params: [
                'error' => "Tous les champs sont obligatoires.",
                'title' => 'Connexion'
            ]);
            return;
        }

        $client = Client::findByEmail($email);

        if (!$client || !password_verify($password, $client['mot_de_passe'])) {
            $this->render('auth/login', params: [
                'error' => "Identifiants incorrects.",
                'title' => 'Connexion'
            ]);
            return;
        }

        unset($client['mot_de_passe']);
        $_SESSION['client'] = $client;
        header("Location: /");

        $this->render('home/index', params: [
            'success' => "Bienvenue " . Client::getFullName($client) . " !",
            'title' => 'Accueil'
        ]);
    }

    // Afficher le formulaire d'inscription
    public function registerForm(): void
    {
        if (isset($_SESSION['client'])) {
            $this->render('home/index', params: [
                'success' => "Vous êtes déjà connecté.",
                'title' => 'Accueil'
            ]);
            return;
        }

        $this->render('auth/register', params: [
            'title' => 'Inscription'
        ]);
    }

    // Traiter l'inscription
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('auth/register', params: [
                'error' => "Requête invalide.",
                'title' => 'Inscription'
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
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (empty($nom) || empty($prenom) || empty($email) || empty($password) ||
            empty($adresse) || empty($ville) || empty($codePostal)) {
            $this->render('auth/register', params: [
                'error' => "Tous les champs obligatoires doivent être remplis.",
                'title' => 'Inscription'
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->render('auth/register', params: [
                'error' => "Email invalide.",
                'title' => 'Inscription'
            ]);
            return;
        }

        if (strlen($password) < 6) {
            $this->render('auth/register', params: [
                'error' => "Le mot de passe doit contenir au moins 6 caractères.",
                'title' => 'Inscription'
            ]);
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->render('auth/register', params: [
                'error' => "Les mots de passe ne correspondent pas.",
                'title' => 'Inscription'
            ]);
            return;
        }

        if (Client::findByEmail($email)) {
            $this->render('auth/register', params: [
                'error' => "Cet email est déjà utilisé.",
                'title' => 'Inscription'
            ]);
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $clientId = Client::create(
            $nom,
            $prenom,
            $email,
            $hashedPassword,
            $telephone,
            $adresse,
            $ville,
            $codePostal
        );

        if ($clientId) {
            $this->render('auth/login', params: [
                'success' => "Inscription réussie ! Vous pouvez maintenant vous connecter.",
                'title' => 'Connexion'
            ]);
        } else {
            $this->render('auth/register', params: [
                'error' => "Une erreur est survenue lors de l'inscription.",
                'title' => 'Inscription'
            ]);
        }
    }

    // Déconnexion
  public function logout(): void
{
    // Démarre la session si ce n'est pas déjà fait
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Détruit toutes les données de session
    session_unset();
    session_destroy();

    // Redirige vers la page d'accueil
    header("Location: /");
    exit; // très important pour arrêter le script
}


}
