<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Entity\Departement;
use App\Repository\DepartementRepository;
use App\Service\DepartementService;

/**
 * Implémentation du service métier pour la gestion des Départements.
 */
class DepartementServiceImpl implements DepartementService
{
    private DepartementRepository $departementRepository;

    public function __construct(DepartementRepository $departementRepository)
    {
        $this->departementRepository = $departementRepository;
    }

    public function creerDepartement(string $nom): Departement
    {
        // En PHP, nous ne pouvons pas créer directement une entité avec un ID auto-incrémenté
        // en lecture seule. Nous utilisons 0 comme ID temporaire.
        $nouveauDepartement = new Departement(0, $nom);

        // Le Repository se charge de lui assigner l'ID réel et de l'enregistrer.
        return $this->departementRepository->save($nouveauDepartement);
    }

    /**
     * @return Departement[]
     */
    public function listerTousLesDepartements(): array
    {
        return $this->departementRepository->findAll();
    }

    public function trouverDepartementParId(int $id): ?Departement
    {
        return $this->departementRepository->findById($id);
    }
}