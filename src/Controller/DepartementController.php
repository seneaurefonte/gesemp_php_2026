<?php
namespace App\Controller;

use App\Services\DepartementService;
use App\Core\View;
use App\Entity\Departement;

/**
 * Contrôleur Web pour le module Département.
 */
class DepartementController
{
    private function __construct() {}

    /**
     * Affiche la liste des départements.
     */
    public static function index(): void
    {
        $departements = DepartementService::getAllDepartements();
        View::render('departements/index', ['departements' => $departements]);
    }

    /**
     * Affiche le formulaire d'ajout.
     */
    public static function create(): void
    {
        View::render('departements/create');
    }

    /**
     * Traite la soumission du formulaire d'ajout.
     */
    public static function store(): void
    {
        $code = $_POST['code'] ?? '';
        $nom = $_POST['nom'] ?? '';

        if (!empty($code) && !empty($nom)) {
            $departement = new Departement();
            $departement->setCode($code);
            $departement->setNom($nom);
            DepartementService::addDepartement($departement);
        }
        
        header('Location: /departements');
        exit;
    }
}
