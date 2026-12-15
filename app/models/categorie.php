<?php

declare(strict_types=1);

function liste_categories(PDO $pdo): array
{
    $statement = $pdo->query('SELECT id, nom, description FROM categorie ORDER BY nom');
    return $statement->fetchAll();
}
