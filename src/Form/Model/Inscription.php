<?php

namespace App\Form\Model;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Donnees saisies dans le formulaire d'inscription.
 * Pas "readonly" : le composant Form remplit les proprietes une par une.
 * Les messages d'erreur sont des cles de traduction (domaine "validators").
 */
final class Inscription
{
    #[Assert\NotBlank(message: 'inscription.prenom_vide')]
    #[Assert\Length(max: 50)]
    public ?string $prenom = null;

    #[Assert\NotBlank(message: 'inscription.nom_vide')]
    #[Assert\Length(max: 50)]
    public ?string $nom = null;

    #[Assert\NotBlank(message: 'inscription.email_vide')]
    #[Assert\Email(message: 'inscription.email_invalide')]
    #[Assert\Length(max: 180)]
    public ?string $email = null;

    #[Assert\Length(max: 100)]
    public ?string $organisation = null;

    #[Assert\IsTrue(message: 'inscription.consentement_requis')]
    public bool $consentement = false;
}
