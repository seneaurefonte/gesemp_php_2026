<?php
namespace App\Services;

use App\Entity\Employe;
use App\Repository\EmployeRepository;

class EmployeService
{
    public static function addEmploye(Employe $employe): bool
    {
        return EmployeRepository::insert($employe) != 0;
    }

    public static function getEmployesByDepartement(int $departementId): array
    {
        return EmployeRepository::selectByDepartement($departementId);
    }
}
