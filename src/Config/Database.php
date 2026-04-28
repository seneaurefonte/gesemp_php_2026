<?php
namespace App\Config;

/**
 * Classe utilitaire statique — gestion centralisée de la connexion PDO.
 * Utilise le pattern Singleton via une propriété statique pour éviter
 * de recréer une connexion à chaque appel.
 */
class Database
{
    // -------------------------------------------------------
    // Configuration de la base de données
    // -------------------------------------------------------
    private static string $host     = 'localhost';
    private static int    $port     = 8889;
    private static string $dbname   = 'gesemp_ism_glra_2026';
    private static string $user     = 'root';
    private static string $password = 'root';

    /** Instance unique PDO (Singleton) */
    private static ?\PDO $pdo = null;

    /** Interdit l'instanciation — classe purement statique */
    private function __construct()
    {
        throw new \Exception('Database est une classe statique, elle ne peut pas être instanciée.');
    }

    /**
     * Retourne la connexion PDO (crée une seule fois).
     *
     * @return \PDO
     */
    public static function getConnection(): \PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s:%d;dbname=%s;charset=utf8mb4',
                self::$host,
                self::$port,
                self::$dbname
            );

            self::$pdo = new \PDO($dsn, self::$user, self::$password, [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]);
        }

        return self::$pdo;
    }

    /**
     * Ferme explicitement la connexion PDO.
     * Utile en fin de script ou pour les tests.
     */
    public static function closeConnection(): void
    {
        self::$pdo = null;
    }
}
