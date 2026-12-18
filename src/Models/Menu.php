<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Menu
{
    /** Tous les menus, du moins cher au plus cher. */
    public static function tous(): array
    {
        return Database::connexion()
            ->query('SELECT code, libelle, prix FROM menus ORDER BY prix')
            ->fetchAll();
    }
}