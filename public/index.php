<?php
// Active le mode strict
declare(strict_types=1);

// Démarrer la session
session_start();

// Autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use Mini\Core\Router;
use Mini\Controllers\HomeController;
use Mini\Controllers\ProductController;
use Mini\Controllers\CartController;
use Mini\Controllers\AuthController;
use Mini\Controllers\OrderController;
use Mini\Controllers\UserController;
 
// Créer le router
$router = new Router();

// ==================== ROUTES ====================

// --- Home ---
$router->get('/', [HomeController::class, 'index']);

// --- Products ---
$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/detail', [ProductController::class, 'show']); // ?id=X


// --- Cart ---
$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/clear', [CartController::class, 'clear']);

// --- Auth ---
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// --- Orders ---
$router->get('/orders/checkout', [OrderController::class, 'checkout']);
$router->post('/orders/process', [OrderController::class, 'process']);
$router->get('/orders/confirmation', [OrderController::class, 'confirmation']); // ?id=X
$router->get('/orders/history', [OrderController::class, 'history']);
$router->get('/orders/detail', [OrderController::class, 'show']); // ?id=X

// --- User ---
$router->get('/account', [UserController::class, 'account']);
$router->get('/users', [UserController::class, 'list']); // Liste users (admin)
$router->post('/user/edit-profile', [UserController::class, 'editProfile']);
$router->post('/user/change-password', [UserController::class, 'changePassword']);

// ==================== DISPATCH ====================
$router->dispatch();