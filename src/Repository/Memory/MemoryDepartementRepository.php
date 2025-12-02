<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Departement;
use App\Repository\DepartementRepository;

/**
 * Implémentation du repository de Département utilisant un stockage en mémoire
 * (tableau statique).
 */
class MemoryDepartementRepository implements DepartementRepository
{
    /** @var Departement[] La "base de données" en mémoire. */
    private static array $departements = [];

    /** @var int Compteur pour l'auto-incrémentation des IDs. */
    private static int $nextId = 1;

    public function findById(int $id): ?Departement
    {
        return self::$departements[$id] ?? null;
    }

    /**
     * @return Departement[]
     */
    public function findAll(): array
    {
        // Retourne les valeurs pour ignorer les clés (IDs) si on le souhaite,
        // mais ici nous renvoyons le tableau complet indexé par ID.
        return self::$departements;
    }

    public function save(Departement $departement): Departement
    {
        // En PHP, les objets sont passés par référence, mais l'entité Departement
        // a un ID en lecture seule (`readonly`). Nous devons donc créer une nouvelle
        // instance si l'ID est 0 (nouvelle entité).

        $reflection = new \ReflectionClass(Departement::class);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $currentId = $idProperty->getValue($departement);
        
        // Si l'ID est 0, c'est un nouveau département (similaire à un ID null en Java)
        if ($currentId === 0) {
            $newId = self::$nextId++;
            
            // Création d'une nouvelle instance avec le nouvel ID
            $newDepartement = new Departement($newId, $departement->getNom());

            // Copier les employés de l'ancien objet (si pertinent, bien que save soit pour l'ajout ici)
            // Pour simplifier et respecter l'immutabilité de l'ID, nous enregistrons la nouvelle instance.
            self::$departements[$newId] = $newDepartement;
            return $newDepartement;

        } else {
            // Mise à jour d'un département existant
            self::$departements[$currentId] = $departement;
            return $departement;
        }
    }
}