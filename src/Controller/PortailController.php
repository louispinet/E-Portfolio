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
        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon Curriculum Vitae',
            'age' => 17,
            'description' => "je suis en 1er année de BUT Reseaux et Télécommunications. Je suis à la recherche d'une alternance pour la rentrée afin de valider mon experiance professionnelle.",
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
