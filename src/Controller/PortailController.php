<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/cv', name: 'app_cv')]
    
    public function cv(): Response{
       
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
            'time_MixTelecom' =>  $MixTelecomDuration->y === 0
                ? $MixTelecomDuration->format('%m mois')
                : $MixTelecomDuration->format('%y ans, %m mois'),

            'time_Hackcess' => $HackcessDuration->y === 0
                ? $HackcessDuration->format('%m mois')
                : $HackcessDuration->format('%y ans, %m mois'),
            
            'time_RCC_27' => $RCC27Duration->y === 0
                ? $RCC27Duration->format('%m mois')
                : $RCC27Duration->format('%y ans, %m mois'),
        
            'time_tir' => $TirDuration->y === 0
                ? $TirDuration->format('%m mois')
                : $TirDuration->format('%y ans, %m mois'),
    
            'time_patinoir' => $PatinoirDuration->y === 0
                ? $PatinoirDuration->format('%m mois')
                : $PatinoirDuration->format('%y ans, %m mois'),
        ]);
    }
    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response{
        return $this->render('portail/contact.html.twig', [
            'title' => 'Contactez-moi',
            'email' => 'discord.louis03@gmail.com'
        ]);
    }
    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response{
        return $this->render('portail/portfolio.html.twig', [
            'title' => 'Mon portfolio',
            'description' => "mes projets sont variés et nombreus allant de la creation de reseaux aux developpement web. mais egalement du CFA avec l'association hackess"
        ]);
    }
}
