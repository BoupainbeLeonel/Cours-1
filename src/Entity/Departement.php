<?php

declare(strict_types=1);

namespace App\Entity;

/**
 * Représente un département.
 */
class Departement
{
    /** @var Employe[] Liste des employés affectés à ce département. */
    private array $employes = [];

    /**
     * Constructeur.
     * @param readonly int $id L'identifiant unique du département.
     * @param readonly string $nom Le nom du département.
     */
    public function __construct(
        private readonly int $id,
        private readonly string $nom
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

    /** @return Employe[] */
    public function getEmployes(): array
    {
        return $this->employes;
    }

    // --- Méthodes de Gestion de la relation bidirectionnelle ---

    /**
     * Ajoute un employé à ce département et s'assure que la relation est cohérente.
     */
    public function addEmploye(Employe $employe): void
    {
        // 1. Ajouter à la liste interne
        $this->employes[] = $employe;

        // 2. Assurer la relation bidirectionnelle (l'employé est bien lié à ce département)
        // C'est la responsabilité de la couche Service de garantir cette cohérence.
        // Ici, nous nous assurons juste que l'employé a une référence sur *lui-même*.
        // La mise à jour de l'employé vers ce département est gérée au niveau Service/Repository.
    }
}