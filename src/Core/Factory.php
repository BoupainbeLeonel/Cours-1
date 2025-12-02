<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\DepartementRepository;
use App\Repository\EmployeRepository;
use App\Repository\Memory\MemoryDepartementRepository;
use App\Repository\Memory\MemoryEmployeRepository;
use App\Service\DepartementService;
use App\Service\EmployeService;
use App\Service\Impl\DepartementServiceImpl;
use App\Service\Impl\EmployeServiceImpl;

/**
 * Factory centralisée pour l'instanciation et l'injection des dépendances
 * (Repositories et Services).
 */
class Factory
{
    // --- Instances partagées des Repositories ---
    private static ?DepartementRepository $departementRepository = null;
    private static ?EmployeRepository $employeRepository = null;

    // --- Instances partagées des Services ---
    private static ?DepartementService $departementService = null;
    private static ?EmployeService $employeService = null;

    // --- Repositories Getters (Singleton) ---

    private static function getDepartementRepository(): DepartementRepository
    {
        if (self::$departementRepository === null) {
            // Instanciation de l'implémentation en mémoire
            self::$departementRepository = new MemoryDepartementRepository();
        }
        return self::$departementRepository;
    }

    private static function getEmployeRepository(): EmployeRepository
    {
        if (self::$employeRepository === null) {
            // Instanciation de l'implémentation en mémoire
            self::$employeRepository = new MemoryEmployeRepository();
        }
        return self::$employeRepository;
    }

    // --- Services Getters (Singleton avec Injection de Dépendances) ---

    public static function getDepartementService(): DepartementService
    {
        if (self::$departementService === null) {
            // Le service a besoin de son Repository pour fonctionner
            self::$departementService = new DepartementServiceImpl(
                self::getDepartementRepository()
            );
        }
        return self::$departementService;
    }

    public static function getEmployeService(): EmployeService
    {
        if (self::$employeService === null) {
            // Le service Employe a besoin à la fois du Repository Employe et Departement
            self::$employeService = new EmployeServiceImpl(
                self::getEmployeRepository(),
                self::getDepartementRepository()
            );
        }
        return self::$employeService;
    }
}