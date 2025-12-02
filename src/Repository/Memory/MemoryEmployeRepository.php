<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Employe;
use App\Repository\EmployeRepository;

/**
 * Implémentation du repository d'Employé utilisant un stockage en mémoire
 * (tableau statique).
 */
class MemoryEmployeRepository implements EmployeRepository
{
    /** @var Employe[] La "base de données" en mémoire. */
    private static array $employes = [];

    /** @var int Compteur pour l'auto-incrémentation des IDs. */
    private static int $nextId = 1;

    public function findById(int $id): ?Employe
    {
        return self::$employes[$id] ?? null;
    }

    /**
     * @return Employe[]
     */
    public function findAll(): array
    {
        return self::$employes;
    }

    public function save(Employe $employe): Employe
    {
        // En PHP, les objets sont passés par référence. 
        // L'entité Employe a un ID en lecture seule (`readonly`).
        
        $reflection = new \ReflectionClass(Employe::class);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $currentId = $idProperty->getValue($employe);

        // Si l'ID est 0, c'est un nouvel employé.
        if ($currentId === 0) {
            $newId = self::$nextId++;
            
            // Création d'une nouvelle instance avec le nouvel ID
            $newEmploye = new Employe(
                $newId,
                $employe->getNom(),
                $employe->getTel(),
                $employe->getSalaire(),
                $employe->getSpecialite(),
                $employe->getDepartement()
            );

            self::$employes[$newId] = $newEmploye;
            return $newEmploye;

        } else {
            // Mise à jour d'un employé existant
            self::$employes[$currentId] = $employe;
            return $employe;
        }
    }

    /**
     * @return Employe[]
     */
    public function findByDepartement(int $departementId): array
    {
        $result = [];
        foreach (self::$employes as $employe) {
            if ($employe->getDepartement()->getId() === $departementId) {
                $result[] = $employe;
            }
        }
        return $result;
    }
}