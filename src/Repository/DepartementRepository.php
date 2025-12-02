<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Departement;

/**
 * Interface définissant le contrat pour l'accès aux données des Départements.
 */
interface DepartementRepository
{
    /**
     * Recherche un département par son identifiant.
     * @param int $id L'identifiant du département.
     * @return Departement|null Le département trouvé ou null s'il n'existe pas.
     */
    public function findById(int $id): ?Departement;

    /**
     * Retourne tous les départements existants.
     * @return Departement[] Un tableau de tous les départements.
     */
    public function findAll(): array;

    /**
     * Enregistre un nouveau département.
     * L'implémentation doit gérer l'auto-incrémentation de l'ID.
     * @param Departement $departement Le département à enregistrer (l'ID sera mis à jour s'il est nouveau).
     * @return Departement Le département enregistré avec son ID final.
     */
    public function save(Departement $departement): Departement;
}