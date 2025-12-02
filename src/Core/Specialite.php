<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Représente les spécialités possibles pour un employé.
 * Utilise l'Enum natif de PHP 8.1+.
 */
enum Specialite: string
{
    case FULLSTACK = 'FullStack';
    case BACKEND = 'Back-End';
    case FRONTEND = 'Front-End';
}