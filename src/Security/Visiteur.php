<?php

namespace App\Security;

use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Personne qui s'est inscrite pour telecharger le CV.
 * Pas de base de donnees : Symfony garde cet objet dans la session une fois connecte.
 */
final readonly class Visiteur implements UserInterface
{
    public function __construct(
        public string $prenom,
        public string $nom,
        public string $email,
        public ?string $organisation = null,
    ) {
    }

    public function getRoles(): array
    {
        return ['ROLE_VISITEUR'];
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }
}
