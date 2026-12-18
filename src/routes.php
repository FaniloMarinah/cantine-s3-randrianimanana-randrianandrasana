<?php

declare(strict_types=1);

use App\Controllers\ReservationController;

$reservations = new ReservationController();

// T1 : réservation.
Flight::route('POST /reserver', [$reservations, 'reserver']);

// T6 (annulation), à ajouter ici :
// Flight::route('POST /annuler/@id', [$annulations, 'annuler']);