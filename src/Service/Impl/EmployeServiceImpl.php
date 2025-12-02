<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Core\Specialite;
use App\Entity\Employe;
use App\Repository\EmployeRepository;
use App\Repository\DepartementRepository;
use App\Service\EmployeService;

/**
 * Implémentation du service métier pour la gestion des Employés.
 */
class EmployeServiceImpl implements EmployeService
{
    private EmployeRepository $employeRepository;
    private DepartementRepository $departementRepository;

    public function __construct(
        EmployeRepository $employeRepository,
        DepartementRepository $departementRepository
    ) {
        $this->employeRepository = $employeRepository;
        $this->departementRepository = $departementRepository;
    }

    public function creerEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe {
        $departement = $this->departementRepository->findById($departementId);

        if ($departement === null) {
            throw new \Exception("Le département avec l'ID $departementId n'existe pas.");
        }

        // 1. Création de la nouvelle instance d'Employe (ID temporaire 0)
        $nouvelEmploye = new Employe(
            0,
            $nom,
            $tel,
            $salaire,
            $specialite,
            $departement
        );

        // 2. Persistance de l'Employe (obtient l'ID auto-incrémenté)
        $nouvelEmploye = $this->employeRepository->save($nouvelEmploye);

        // 3. Gestion de la cohérence de la relation bidirectionnelle (comme en Java)
        // L'employé doit être ajouté à la liste interne du Département.
        $departement->addEmploye($nouvelEmploye);

        // Puisque $departement est un objet (passé par référence), toute modification
        // (comme l'ajout dans addEmploye) est persistée dans le MemoryDepartementRepository
        // tant que nous utilisons le même objet statique en mémoire.

        return $nouvelEmploye;
    }

    /**
     * @return Employe[]
     */
    public function listerEmployesParDepartement(int $departementId): array
    {
        // Nous pourrions utiliser:
        // 1. $departement->getEmployes() - Rapide si l'objet est déjà chargé.
        // 2. $this->employeRepository->findByDepartement() - Plus robuste et standard Repository.
        // Nous choisissons la 2e option pour respecter l'architecture Repository.

        $departement = $this->departementRepository->findById($departementId);

        if ($departement === null) {
            // Bien que la logique pourrait permettre de lister des employés même si le département est supprimé,
            // dans notre modèle simple, l'absence de département est une erreur.
            throw new \Exception("Le département avec l'ID $departementId n'existe pas.");
        }

        return $this->employeRepository->findByDepartement($departementId);
    }
}