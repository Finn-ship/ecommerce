<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/models/categorie.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/** Affiche une vue dans le layout commun. */
function renderPage(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../app/views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../app/views/layout.php';
}

Flight::route('/', function (): void {
    renderPage('home', [
        'title' => 'HexaShop — Accueil',
        'description' => 'Découvrez les catégories et les produits HexaShop.',
        'categories' => liste_categories(database()),
    ]);
});

Flight::start();
