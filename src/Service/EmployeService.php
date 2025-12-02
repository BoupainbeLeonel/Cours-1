<?php

declare(strict_types=1);

namespace App\Service;

use App\Core\Specialite;
use App\Entity\Employe;

/**
 * Définit les opérations métier pour la gestion des Employés.
 */
interface EmployeService
{
    /**
     * Crée et enregistre un nouvel employé et l'affecte à un département.
     * Gère la cohérence de la relation bidirectionnelle.
     *
     * @param string $nom
     * @param string $tel
     * @param float $salaire
     * @param Specialite $specialite
     * @param int $departementId L'ID du département auquel affecter l'employé.
     * @return Employe L'employé nouvellement créé.
     * @throws \Exception Si le département n'existe pas.
     */
    public function creerEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe;

    /**
     * Liste tous les employés d'un département donné.
     *
     * @param int $departementId
     * @return Employe[]
     * @throws \Exception Si le département n'existe pas.
     */
    public function listerEmployesParDepartement(int $departementId): array;
}