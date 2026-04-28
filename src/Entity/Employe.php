<?php
namespace App\Entity;

use App\Repository\DepartementRepository;

class Employe
{
    private int $id;
    private string $nom;
    private string $prenom;
    private int $departement_id;

    /** Objet Departement associé (chargé lors du SELECT avec jointure) */
    private ?Departement $departement = null;

    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Get the value of nom
     */
    public function getNom(): string
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     */
    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    /**
     * Get the value of prenom
     */
    public function getPrenom(): string
    {
        return $this->prenom;
    }

    /**
     * Set the value of prenom
     */
    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    /**
     * Get the value of departement_id
     */
    public function getDepartementId(): int
    {
        return $this->departement_id;
    }

    /**
     * Set the value of departement_id
     */
    public function setDepartementId(int $departement_id): self
    {
        $this->departement_id = $departement_id;
        return $this;
    }

    /**
     * Get the Departement object.
     * Lazy loading : charge automatiquement depuis la BD si non encore chargé.
     */
    public function getDepartement(): ?Departement
    {
        if ($this->departement === null && isset($this->departement_id)) {
            $this->departement = DepartementRepository::selectById($this->departement_id);
        }
        return $this->departement;
    }

    /**
     * Set the Departement object
     */
    public function setDepartement(?Departement $departement): self
    {
        $this->departement = $departement;
        return $this;
    }

    public function __toString()
    {
        return "Nom : " . $this->nom . " | Prénom : " . $this->prenom . " | Dept : " . ($this->departement ? $this->departement->getNom() : $this->departement_id) . "\n";
    }
}
