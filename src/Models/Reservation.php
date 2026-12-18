<?php

declare(strict_types=1);

namespace App\Models;
use DateInterval;
use DatePeriod;
use DateTimeImmutable;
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
public static function verifierDelaiEtDisponibilite(
        string $dateDebutStr,
        string $dateFinStr,
        string $dateJourStr,
        int $couverts
    ): ?string {
        $dateJour = self::parseDateYmd($dateJourStr);
        $dateDebut = self::parseDateYmd($dateDebutStr);
        $dateFin = self::parseDateYmd($dateFinStr);

        if ($dateJour === null || $dateDebut === null || $dateFin === null) {
            return 'Format de date invalide (attendu : AAAA-MM-JJ).';
        }

        $dateMin = $dateJour->modify('+2 days');
        if ($dateDebut < $dateMin) {
            return 'Le premier jour doit être au moins 2 jours après la date du jour.';
        }

        $pdo = Database::connexion();
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );

        $periode = new DatePeriod(
            $dateDebut,
            new DateInterval('P1D'),
            $dateFin->modify('+1 day')
        );

        foreach ($periode as $jour) {
            $jourStr = $jour->format('Y-m-d');
            $stmt->execute([':jour' => $jourStr]);
            $dejaReserves = (int) $stmt->fetchColumn();

            if ($dejaReserves + $couverts > self::CAPACITE_MAX) {
                return "Capacité dépassée le {$jourStr}.";
            }
        }

        return null;
    }
    private static function parseDateYmd(string $value): ?DateTimeImmutable
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $trimmed);
        $errors = DateTimeImmutable::getLastErrors();

        if ($dt === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $dt->setTime(0, 0, 0);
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