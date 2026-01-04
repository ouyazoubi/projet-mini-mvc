<?php
declare(strict_types=1);

namespace Mini\Controllers;

use Mini\Core\Controller;
use Mini\Models\User;

final class AuthController extends Controller
{
    // Affiche le formulaire d'inscription
    public function signup(): void
    {
        $this->render('auth/signup', ['title' => 'Inscription']);
    }

    // Traite l'inscription
    public function doSignup(): void
    {
        $user = new User();
        $user->setNom($_POST['nom']);
        $user->setEmail($_POST['email']);
        $user->setPassword($_POST['password']);

        if ($user->register()) {
            header('Location: /login');
        }
    }

    // Affiche le formulaire de connexion
    public function login(): void
    {
        $this->render('auth/login', ['title' => 'Connexion']);
    }

    // Traite la connexion et crée la session
    public function doLogin(): void
    {
        $userData = User::findByEmail($_POST['email']);

        if ($userData && password_verify($_POST['password'], $userData['password'])) {
            session_start();
            $_SESSION['user'] = $userData;
            header('Location: /accueil');
        } else {
            echo "Identifiants incorrects";
        }
    }

    public function logout(): void
    {
        session_start();
        session_destroy();
        header('Location: /accueil');
    }
}