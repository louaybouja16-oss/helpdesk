<?php

namespace App\Entity;

use InvalidArgumentException;

class Technician extends User
{
    public const SPECIALITIES = ['Reseau', 'Systeme', 'Support utilisateur', 'Materiel informatique'];

    private string $speciality;

    public function __construct(int $id, string $name, string $email, string $speciality)
    {
        parent::__construct($id, $name, $email);

        if (!in_array($speciality, self::SPECIALITIES, true)) {
            throw new InvalidArgumentException('Specialite invalide : ' . $speciality);
        }

        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
