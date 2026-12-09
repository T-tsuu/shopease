<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

// Logout is a state change: require a POST with a valid CSRF token.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid_post()) {
    set_flash('error', 'Utilisez le bouton « Déconnexion » pour quitter votre compte.');
    redirect(is_logged_in() ? 'account.php' : 'index.php');
}

logout_user();
set_flash('success', 'Vous êtes déconnecté. À très vite !');
redirect('index.php');
