<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

logout_user();
set_flash('success', 'Vous êtes déconnecté. À très vite !');
redirect('index.php');
