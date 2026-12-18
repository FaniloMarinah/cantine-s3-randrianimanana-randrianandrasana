<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Menu;
use App\Models\Reservation;
use App\Validation\ReservationValidation;

final class ReservationController
{
    /** POST /reserver : contrôles puis enregistrement. */
    public function reserver(): void
    {
        $donnees = \Flight::request()->data->getData();

        $client = (string) ($donnees['client'] ?? '');
        $menu = (string) ($donnees['menu'] ?? '');
        $couverts = (string) ($donnees['couverts'] ?? '');
        $dateDebut = (string) ($donnees['date_debut'] ?? '');
        $dateFin = (string) ($donnees['date_fin'] ?? '');
        $dateJour = (string) ($donnees['date_jour'] ?? '');

        $saisie = [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ];

        // Contrôles, dans l'ordre : le premier refus s'affiche seul.
        $erreur = ReservationValidation::r1($client, $menu, $couverts);
        $erreur ??= ReservationValidation::r2($dateDebut, $dateFin);

        if ($erreur === null) {
            $erreur = Reservation::verifierDelaiEtDisponibilite(
                $saisie['date_debut'],
                $saisie['date_fin'],
                $dateJour,
                (int) $saisie['couverts']
            );
        }

        if ($erreur !== null) {
            $this->afficher($erreur, 'erreur', $saisie, $dateJour);
            return;
        }

        // Montant 0 pour l'instant : le prix arrive au niveau 2.
        $numero = Reservation::creer(
            trim($client),
            $menu,
            (int) $couverts,
            $dateDebut,
            $dateFin,
            0,
            $dateJour
        );

        $this->afficher("Réservation n° $numero enregistrée pour " . trim($client) . '.', 'succes', [], $dateJour);
    }

    /** Réaffiche la page unique avec un éventuel message. */
    private function afficher(?string $message, string $type, array $saisie, string $dateJour): void
    {
        \Flight::render('accueil', [
            'reservations' => Reservation::toutes(),
            'menus' => Menu::tous(),
            'message' => $message,
            'type' => $type,
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
    }
}