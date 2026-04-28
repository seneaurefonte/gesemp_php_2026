<?php
namespace App;

use App\Controller\DepartementController;
use App\Controller\EmployeController;

class App
{
    private function __construct()
    {
    }

    public static function menu(): void
    {
        do {
            echo "\n========== MENU ==========\n";
            echo "1-Ajouter Departement\n";
            echo "2-Lister les Departements\n";
            echo "3-Enregistrer un Employe\n";
            echo "4-Lister les Employes par Departement\n";
            echo "5-Quitter\n";
            echo "==========================\n";
            $choix = readline("Faites votre choix : ");

            switch ($choix) {
                case '1':
                    DepartementController::ajouterDepartement();
                    break;

                case '2':
                    DepartementController::listerDepartements();
                    break;

                case '3':
                    EmployeController::enregistrerEmploye();
                    break;

                case '4':
                    EmployeController::listerEmployesParDepartement();
                    break;

                default:
                    break;
            }
        } while ($choix != 5);
    }
}
