<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Reservation
{
    /** Toutes les réservations, triées par date de début. */
    public static function toutes(): array
    {
        return Database::connexion()
            ->query('SELECT * FROM reservations ORDER BY date_debut, id')
            ->fetchAll();
    }

    /** Enregistre une réservation confirmée et renvoie son numéro. */
    public static function creer(
        string $client,
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        int $montant,
        string $dateReservation
    ): int {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare(
            'INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, :montant, \'confirmee\', :date_reservation)'
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':montant' => $montant,
            ':date_reservation' => $dateReservation,
        ]);

        return (int) $pdo->lastInsertId();
    }
}