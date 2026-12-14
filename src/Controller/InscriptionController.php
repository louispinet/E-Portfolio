<?php

namespace App\Controller;

use App\Form\InscriptionType;
use App\Form\Model\Inscription;
use App\Security\Visiteur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InscriptionController extends AbstractController
{
    // formulaire a remplir avant de pouvoir telecharger le CV (voir #[IsGranted] sur PortailController::cvPdf)
    #[Route('/inscription/{_locale}', name: 'app_inscription', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function inscription(Request $request, Security $security): Response
    {
        // deja inscrit : directement le CV
        if ($this->isGranted('ROLE_VISITEUR')) {
            return $this->redirectToRoute('app_cv', ['_locale' => $request->getLocale()]);
        }

        $inscription = new Inscription();
        $form = $this->createForm(InscriptionType::class, $inscription);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // connexion sans base de donnees : l'utilisateur est cree a partir du formulaire
            // et Symfony le garde dans la session jusqu'a la deconnexion
            $security->login(new Visiteur(
                trim((string) $inscription->prenom),
                trim((string) $inscription->nom),
                trim((string) $inscription->email),
                '' === trim((string) $inscription->organisation) ? null : trim((string) $inscription->organisation),
            ), firewallName: 'main');

            $this->addFlash('success', 'inscription.merci');

            return $this->redirectToRoute('app_cv', ['_locale' => $request->getLocale()]);
        }

        // render() repond automatiquement 422 si le formulaire envoye contient des erreurs
        return $this->render('portail/inscription.html.twig', ['form' => $form]);
    }
}
