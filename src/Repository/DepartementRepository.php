<?php
namespace App\Repository;

use App\Entity\Departement;
use App\Config\Database;

/**
 * Repository pour l'entité Departement.
 * Classe purement statique — l'instanciation est interdite.
 */
class DepartementRepository
{
    /** Interdit l'instanciation */
    private function __construct()
    {
        throw new \Exception('DepartementRepository est une classe statique, elle ne peut pas être instanciée.');
    }

    /**
     * Insère un département en base de données.
     *
     * @param Departement $departement
     * @return int  Nombre de lignes affectées
     */
    public static function insert(Departement $departement): int
    {
        $sql  = "INSERT INTO departements (code, nom) VALUES (:code, :nom)";
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':code' => $departement->getCode(),
            ':nom'  => $departement->getNom(),
        ]);

        return $stmt->rowCount();
    }

    /**
     * Récupère tous les départements de la base de données.
     *
     * @return Departement[]
     */
    public static function selectAll(): array
    {
        $sql  = "SELECT * FROM departements";
        $pdo  = Database::getConnection();
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(\PDO::FETCH_CLASS, Departement::class);
    }

    /**
     * Récupère un département par son ID.
     *
     * @param int $id
     * @return Departement|null
     */
    public static function selectById(int $id): ?Departement
    {
        $sql  = "SELECT * FROM departements WHERE id = :id";
        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $stmt->setFetchMode(\PDO::FETCH_CLASS, Departement::class);
        $result = $stmt->fetch();

        return $result ?: null;
    }
}