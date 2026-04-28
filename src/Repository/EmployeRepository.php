<?php
namespace App\Repository;

use App\Entity\Employe;
use App\Entity\Departement;
use App\Config\Database;

/**
 * Repository pour l'entité Employe.
 * Classe purement statique.
 */
class EmployeRepository
{
    private function __construct()
    {
        throw new \Exception('EmployeRepository est une classe statique.');
    }

    /**
     * Insère un employé en base de données.
     *
     * @param Employe $employe
     * @return int Nombre de lignes affectées
     */
    public static function insert(Employe $employe): int
    {
        $sql  = "INSERT INTO employes (nom, prenom, departement_id) VALUES (:nom, :prenom, :departement_id)";
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'             => $employe->getNom(),
            ':prenom'          => $employe->getPrenom(),
            ':departement_id'  => $employe->getDepartementId(),
        ]);

        return $stmt->rowCount();
    }

    /**
     * Récupère les employés d'un département donné (avec jointure).
     *
     * @param int $departementId
     * @return Employe[]
     */
    public static function selectByDepartement(int $departementId): array
    {
        $sql = "SELECT e.id, e.nom, e.prenom, e.departement_id, d.code AS dept_code, d.nom AS dept_nom
                FROM employes e
                INNER JOIN departements d ON e.departement_id = d.id
                WHERE e.departement_id = :departement_id";

        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':departement_id' => $departementId]);

        $employes = [];
        while ($row = $stmt->fetch()) {
            $departement = new Departement();
            $departement->setId($row['departement_id']);
            $departement->setCode($row['dept_code']);
            $departement->setNom($row['dept_nom']);

            $employe = new Employe();
            $employe->setId($row['id']);
            $employe->setNom($row['nom']);
            $employe->setPrenom($row['prenom']);
            $employe->setDepartementId($row['departement_id']);
            $employe->setDepartement($departement);

            $employes[] = $employe;
        }

        return $employes;
    }
}
