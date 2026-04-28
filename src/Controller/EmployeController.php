<?php
namespace App\Controller;

use App\Services\EmployeService;
use App\Services\DepartementService;
use App\Core\View;
use App\Entity\Employe;

/**
 * Contrôleur Web pour le module Employe.
 */
class EmployeController
{
    private function __construct() {}

    /**
     * Affiche la liste des employés.
     */
    public static function index(): void
    {
        $departements = DepartementService::getAllDepartements();
        $departementId = $_GET['departement_id'] ?? null;
        
        $employes = [];
        if ($departementId) {
            $employes = EmployeService::getEmployesByDepartement((int)$departementId);
        }

        View::render('employes/index', [
            'departements' => $departements,
            'employes' => $employes,
            'selectedDept' => $departementId
        ]);
    }

    /**
     * Affiche le formulaire d'ajout.
     */
    public static function create(): void
    {
        $departements = DepartementService::getAllDepartements();
        View::render('employes/create', ['departements' => $departements]);
    }

    /**
     * Traite la soumission du formulaire d'ajout.
     */
    public static function store(): void
    {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $departementId = $_POST['departement_id'] ?? null;

        if (!empty($nom) && !empty($prenom) && !empty($departementId)) {
            $employe = new Employe();
            $employe->setNom($nom);
            $employe->setPrenom($prenom);
            $employe->setDepartementId((int)$departementId);
            EmployeService::addEmploye($employe);
        }
        
        header('Location: /employes?departement_id=' . $departementId);
        exit;
    }
}
