<?php

declare(strict_types=1);

namespace App\Entity;

use App\Core\Specialite;

/**
 * Représente un employé.
 */
class Employe
{
    /**
     * Constructeur.
     */
    public function __construct(
        private readonly int $id,
        private string $nom,
        private string $tel,
        private float $salaire,
        private Specialite $specialite,
        private Departement $departement
    ) {}

    // --- Getters ---

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTel(): string
    {
        return $this->tel;
    }

    public function getSalaire(): float
    {
        return $this->salaire;
    }

    public function getSpecialite(): Specialite
    {
        return $this->specialite;
    }

    public function getDepartement(): Departement
    {
        return $this->departement;
    }

    // --- Setters (pour les propriétés modifiables) ---

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setTel(string $tel): void
    {
        $this->tel = $tel;
    }

    public function setSalaire(float $salaire): void
    {
        $this->salaire = $salaire;
    }

    public function setSpecialite(Specialite $specialite): void
    {
        $this->specialite = $specialite;
    }

    /**
     * Change le département de l'employé.
     * NOTE: La gestion de la suppression de l'ancien département et l'ajout au nouveau
     * est la responsabilité de la couche Service (cohérence des collections).
     */
    public function setDepartement(Departement $departement): void
    {
        $this->departement = $departement;
    }
}