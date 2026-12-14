<?php

namespace App\Security;

use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * Fournisseur d'utilisateurs sans base de donnees.
 *
 * Habituellement, Symfony recharge l'utilisateur depuis la base a chaque page (refreshUser).
 * Ici toutes les informations sont deja dans l'objet garde en session : on le renvoie tel quel.
 *
 * @implements UserProviderInterface<Visiteur>
 */
final class VisiteurUserProvider implements UserProviderInterface
{
    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof Visiteur) {
            throw new UnsupportedUserException(sprintf('Utilisateur "%s" non pris en charge.', $user::class));
        }

        return $user;
    }

    public function supportsClass(string $class): bool
    {
        return Visiteur::class === $class;
    }

    // aucun compte enregistre : on ne peut retrouver personne a partir d'un identifiant
    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        throw new UserNotFoundException(sprintf('Aucun visiteur enregistre pour "%s" (pas de base de donnees).', $identifier));
    }
}
