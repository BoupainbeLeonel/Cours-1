<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Employe;

/**
 * Interface définissant le contrat pour l'accès aux données des Employés.
 */
interface EmployeRepository
{
    /**
     * Recherche un employé par son identifiant.
     * @param int $id L'identifiant de l'employé.
     * @return Employe|null L'employé trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Employe;

    /**
     * Retourne tous les employés.
     * @return Employe[] Un tableau de tous les employés.
     */
    public function findAll(): array;

    /**
     * Enregistre un nouvel employé ou met à jour un employé existant.
     * L'implémentation doit gérer l'auto-incrémentation de l'ID.
     * @param Employe $employe L'employé à enregistrer.
     * @return Employe L'employé enregistré avec son ID final.
     */
    public function save(Employe $employe): Employe;

    /**
     * Recherche tous les employés d'un département spécifique.
     * @param int $departementId L'identifiant du département.
     * @return Employe[] Un tableau des employés du département.
     */
    public function findByDepartement(int $departementId): array;
}