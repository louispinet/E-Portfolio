<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface; #appel de la traduction

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response{
        // l'ancienne page de demo a ete remplacee par l'accueil
        return $this->redirectToRoute('app_index');
    }
    

    // {_locale} est lu automatiquement par Symfony : /cv (fr par defaut) ou /cv/en
    #[Route('/cv/{_locale}', name: 'app_cv', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function cv(TranslatorInterface $translator): Response{

        $MixTelecomDuration = date_diff(
            new \DateTime('2025-08-01'),
            new \DateTime()
        );

        $HackcessDuration = date_diff(
            new \DateTime('2026-10-01'),
            new \DateTime()
        );

        $RCC27Duration = date_diff(
            new \DateTime('2026-10-01'),
            new \DateTime()
        );

        $TirDuration = date_diff(
            new \DateTime('2026-10-01'),
            new \DateTime()
        );

        $PatinoirDuration = date_diff(
            new \DateTime('2026-10-01'),
            new \DateTime()
        );

        return $this->render('portail/cv.html.twig', [
            'title_cv' => $translator->trans('title_cv'),
            'nom' => $translator->trans('nom'),
            'adresse' => $translator->trans('adresse'),
            'mail' => $translator->trans('mail'),
            'tel' => $translator->trans('tel'),
            'date_naissance1' => $translator->trans('date_naissance1'),
            'date_naissance2' => $translator->trans('date_naissance2'),
            'assr2' => $translator->trans('assr2'),
            'diplomes' => $translator->trans('diplomes'),
            'brevet' => $translator->trans('brevet'),
            'bac' => $translator->trans('bac'),
            'experience_professionnelle' => $translator->trans('experience_professionnelle'),
            'mixtelecom' => $translator->trans('MixTelecom'),
            'hackcess' => $translator->trans('Hackcess'),
            'rcc_27' => $translator->trans('RCC'),
            'activites' => $translator->trans('activites'),
            'tir' => $translator->trans('tir'),
            'patin' => $translator->trans('patin'),
            'centre_interet' => $translator->trans('centre_interet'),
            'informatique' => $translator->trans('informatique'),
            'jeux' => $translator->trans('jeux'),
            'langues' => $translator->trans('langues'),
            'francais' => $translator->trans('francais'),
            'mother_tongue' => $translator->trans('mother_tongue'),
            'anglais' => $translator->trans('anglais'),
            'level' => $translator->trans('level'),
            
            'time_MixTelecom' =>  $translator->trans($MixTelecomDuration->y === 0 ? 'duree_mois' : 'duree_ans_mois', ['%y%' => $MixTelecomDuration->y, '%m%' => $MixTelecomDuration->m]),

            'time_Hackcess' => $translator->trans($HackcessDuration->y === 0 ? 'duree_mois' : 'duree_ans_mois', ['%y%' => $HackcessDuration->y, '%m%' => $HackcessDuration->m]),
            
            'time_RCC_27' => $translator->trans($RCC27Duration->y === 0 ? 'duree_mois' : 'duree_ans_mois', ['%y%' => $RCC27Duration->y, '%m%' => $RCC27Duration->m]),
        
            'time_tir' => $translator->trans($TirDuration->y === 0 ? 'duree_mois' : 'duree_ans_mois', ['%y%' => $TirDuration->y, '%m%' => $TirDuration->m]),
    
            'time_patinoir' => $translator->trans($PatinoirDuration->y === 0 ? 'duree_mois' : 'duree_ans_mois', ['%y%' => $PatinoirDuration->y, '%m%' => $PatinoirDuration->m]),
            
            'title_home' => $translator->trans('title_home'),
            'title_competence' => $translator->trans('title_competence'),
        ]);
    }


    #[Route('/contact', name: 'app_contact')]
    public function contact(TranslatorInterface $translator): Response{
        return $this->render('portail/contact.html.twig', [
            'title' => 'Contactez-moi',
            'email' => 'discord.louis03@gmail.com'
        ]);
    }


    // meme principe que le CV : /index (fr par defaut) ou /index/en
    #[Route('/index/{_locale}', name: 'app_index', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function home(TranslatorInterface $translator): Response{
        return $this->render('portail/index.html.twig', [
            'title_home' => $translator->trans('title_home'),
            'etude' => $translator->trans('etude'),
            'groupe' => $translator->trans('groupe'),
            // phrase_presentation est une liste dans le YAML : Symfony la range en phrase_presentation.0, .1, .2
            'phrases_presentation' => array_map(
                fn (int $i) => $translator->trans('phrase_presentation.'.$i),
                range(0, 2)
            ),
            'voir_cv' => $translator->trans('voir_cv'),
            'me_contacter' => $translator->trans('me_contacter'),
            'a_propos' => $translator->trans('a_propos'),
            'title_cv' => $translator->trans('title_cv'),
            'title_competence' => $translator->trans('title_competence'),
        ]);
    }

    #[Route('/competence/{_locale}', name: 'app_competence', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function competence(TranslatorInterface $translator): Response{
        return $this->render('portail/competence.html.twig', [
            'title_competence' => $translator->trans('title_competence'),
            'administer' => $translator->trans('administrer'),
            'connecter' => $translator->trans('connecter'),
            'programer' => $translator->trans('programmer'),
        ]);
    }

}
