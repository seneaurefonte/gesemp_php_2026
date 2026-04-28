<?php
namespace App\Views;

use App\Entity\Departement;
use App\Entity\Employe;

class AdminView
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function saisieDepartement(): Departement
    {
        do {
            $code = readline("Entrer le code : ");
        } while (empty($code));
        do {
            $nom = readline("Entrer le nom : ");
        } while (empty($nom));

        $departement = new Departement();
        $departement->setNom($nom);
        $departement->setCode($code);
        return $departement;
    }

    public static function afiicheDepartement(array $departements): void
    {
        echo "--- Liste des Départements ---\n";
        foreach ($departements as $value) {
            echo $value;
        }
        echo "------------------------------\n";
    }

    /**
     * Saisie d'un employé.
     * Affiche la liste des départements et demande de choisir.
     *
     * @param Departement[] $departements
     * @return Employe
     */
    public static function saisieEmploye(array $departements): Employe
    {
        do {
            $nom = readline("Entrer le nom de l'employé : ");
        } while (empty($nom));
        do {
            $prenom = readline("Entrer le prénom de l'employé : ");
        } while (empty($prenom));

        $departementId = self::choixDepartement($departements);

        $employe = new Employe();
        $employe->setNom($nom);
        $employe->setPrenom($prenom);
        $employe->setDepartementId($departementId);
        return $employe;
    }

    /**
     * Demande à l'utilisateur de choisir un département par son ID.
     *
     * @param Departement[] $departements
     * @return int  L'ID du département choisi
     */
    public static function choixDepartement(array $departements): int
    {
        $ids = array_map(fn(Departement $d) => $d->getId(), $departements);

        do {
            $choix = (int) readline("Choisir l'ID du département : ");
            if (!in_array($choix, $ids)) {
                echo "❌ ID invalide. Veuillez réessayer.\n";
            }
        } while (!in_array($choix, $ids));

        return $choix;
    }

    /**
     * Affiche une liste d'employés.
     *
     * @param Employe[] $employes
     */
    public static function afficheEmployes(array $employes): void
    {
        echo "--- Liste des Employés ---\n";
        foreach ($employes as $employe) {
            echo $employe;
        }
        echo "--------------------------\n";
    }
}