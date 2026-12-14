<?php
namespace App\Controllers;
use Flight;

class IndexController
{
    public function index(): void
    { 
        try {
            // Récupère l'instance PDO enregistrée dans Flight
            $db = Flight::db();
            
            // Exécute une requête légère pour valider la connexion
            $stmt = $db->query('SELECT 1');
            
            if ($stmt) {
                Flight::render('index',['message'=>'On est arrive base']);
            }
        } catch (PDOException $e) {
            // Capture l'erreur si les identifiants sont faux ou le serveur éteint
            Flight::render('index',[
                'message' => 'Échec de la connexion : ' . $e->getMessage()
            ]);
        }
    }
    }
