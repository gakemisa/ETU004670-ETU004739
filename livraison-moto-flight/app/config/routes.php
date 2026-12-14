<?php
use App\Controllers\IndexController;

// Tournées : saisie par tournée
Flight::route('GET /',[IndexController::class, 'index']);
