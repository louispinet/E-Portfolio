<?php

namespace App\Twig;

use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Attribute\AsTwigFilter;

/**
 * Filtre Twig "duree" : {{ date_debut|duree }} affiche "1 ans, 4 mois" / "4 months"
 * dans la langue de la page. Remplace les date_diff() qui etaient dans le controleur.
 */
final class DureeExtension
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    #[AsTwigFilter('duree')]
    public function duree(\DateTimeInterface $debut): string
    {
        $diff = $debut->diff(new \DateTimeImmutable());

        return $this->translator->trans(
            0 === $diff->y ? 'duree_mois' : 'duree_ans_mois',
            ['%y%' => $diff->y, '%m%' => $diff->m],
        );
    }
}
