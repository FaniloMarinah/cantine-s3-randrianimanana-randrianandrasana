<?php

declare(strict_types=1);

namespace App\Validation;

use App\Models\Menu;
use DateTime;

/**
 * Contrôles R1 et R2 (T2).
 * Chaque méthode renvoie null si tout est correct, sinon le message d'erreur
 * (qui commence par le numéro de la règle).
 */
final class ReservationValidation
{
    private const NOM_MAX = 40;
    private const COUVERTS_MIN = 1;
    private const COUVERTS_MAX = 50;
    private const DUREE_MAX_JOURS = 5;

    /** R1 : nom du client, couverts par jour, menu. */
    public static function r1(string $client, string $menu, string $couverts): ?string
    {
        // Nom : de 1 à 40 caractères une fois les espaces du début et de la fin enlevés.
        // (Le drapeau « u » compte une lettre accentuée comme un seul caractère.)
        $nom = trim($client);
        if (preg_match('/^.{1,' . self::NOM_MAX . '}$/su', $nom) !== 1) {
            return 'R1 : le nom du client doit compter de 1 à ' . self::NOM_MAX . ' caractères.';
        }

        // Couverts : seulement des chiffres (refuse « abc », « 12,5 », « -3 »), entre 1 et 50.
        $nombre = trim($couverts);
        if (
            preg_match('/^[0-9]{1,3}$/D', $nombre) !== 1
            || (int) $nombre < self::COUVERTS_MIN
            || (int) $nombre > self::COUVERTS_MAX
        ) {
            return 'R1 : le nombre de couverts par jour doit être un entier de '
                . self::COUVERTS_MIN . ' à ' . self::COUVERTS_MAX . '.';
        }

        // Menu : il doit exister dans la table menus.
        $codes = array_column(Menu::tous(), 'code');
        if (!in_array($menu, $codes, true)) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /** R2 : dates au bon format et existantes, fin pas avant début, durée de 5 jours au plus. */
    public static function r2(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        // Les dates AAAA-MM-JJ se comparent comme du texte.
        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        // Durée en jours, premier et dernier jour compris.
        $duree = $debut->diff($fin)->days + 1;
        if ($duree > self::DUREE_MAX_JOURS) {
            return 'R2 : la durée est de ' . $duree . ' jours, le maximum est '
                . self::DUREE_MAX_JOURS . ' jours.';
        }

        return null;
    }

    /**
     * Transforme « AAAA-MM-JJ » en date, ou renvoie null si le format est faux
     * ou si la date n'existe pas (2026-02-30).
     */
    private static function lireDate(string $texte): ?DateTime
    {
        if (preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $texte) !== 1) {
            return null;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        // createFromFormat transforme le 2026-02-30 en 2 mars : on compare avec le texte saisi.
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}