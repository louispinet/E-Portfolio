<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface; #appel de la traduction

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(TranslatorInterface $translator): Response{
        return $this->render('portail/index.html.twig', [
        'controller_name' => 'PortailController',
        ]);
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
            'title' => $translator->trans('title'),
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
        ]);
    }


    #[Route('/contact', name: 'app_contact')]
    public function contact(TranslatorInterface $translator): Response{
        return $this->render('portail/contact.html.twig', [
            'title' => 'Contactez-moi',
            'email' => 'discord.louis03@gmail.com'
        ]);
    }


    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(TranslatorInterface $translator): Response{
        return $this->render('portail/portfolio.html.twig', [
            'title' => 'Mon portfolio',
            'description' => "mes projets sont variés et nombreus allant de la creation de reseaux aux developpement web. mais egalement du CFA avec l'association hackess"
        ]);
    }
}
