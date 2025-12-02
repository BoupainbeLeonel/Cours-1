<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Departement;

/**
 * Définit les opérations métier pour la gestion des Départements.
 */
interface DepartementService
{
    /**
     * Enregistre un nouveau département.
     * @param string $nom Le nom du département.
     * @return Departement Le département nouvellement créé et enregistré.
     */
    public function creerDepartement(string $nom): Departement;

    /**
     * Liste tous les départements enregistrés.
     * @return Departement[] Un tableau de tous les départements.
     */
    public function listerTousLesDepartements(): array;

    /**
     * Récupère un département par son ID.
     * @param int $id
     * @return Departement|null
     */
    public function trouverDepartementParId(int $id): ?Departement;
}