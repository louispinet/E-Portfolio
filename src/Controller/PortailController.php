<?php

namespace App\Controller;

use App\Service\CvPdfGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// les textes sont traduits directement dans les templates avec le filtre |trans :
// le controleur ne passe plus que les donnees qui ne sont pas du texte.
final class PortailController extends AbstractController
{
    private const LANGUES = ['fr', 'en'];

    // page "Pour en savoir plus" : une photo par sujet, rangees par theme.
    // la photo d'un sujet est assets/images/en-savoir-plus/<sujet>.jpg (ou .jpeg, .png, .webp, .avif)
    // sujets et themes sans photo pour l'instant : en commentaire, a remettre une fois la photo ajoutee
    // (leurs legendes sont deja dans les traductions)
    private const PHOTOS = [
        'loisirs' => ['tir', 'hockey'],
        'passions' => [/* 'reseaux', */ 'jeux', 'minecraft'],
        'projets' => ['mixtelecom', 'hackcess', 'rcc'],
        // 'envies' => ['metier', 'alternance'],
    ];
    private const EXTENSIONS_PHOTO = ['jpg', 'jpeg', 'png', 'webp', 'avif'];

    // racine du site : on choisit la langue du visiteur (voir langueDuVisiteur)
    #[Route('/', name: 'app_racine')]
    public function racine(Request $request): Response
    {
        return $this->redirectToRoute('app_index', ['_locale' => $this->langueDuVisiteur($request)]);
    }

    #[Route('/portail', name: 'app_portail')]
    public function index(Request $request): Response
    {
        // l'ancienne page de demo a ete remplacee par l'accueil
        return $this->redirectToRoute('app_index', ['_locale' => $this->langueDuVisiteur($request)]);
    }

    // {_locale} est lu automatiquement par Symfony : /cv (fr par defaut) ou /cv/en
    #[Route('/cv/{_locale}', name: 'app_cv', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', ['debuts' => $this->debutsCv()]);
    }

    // PDF genere a chaque demande a partir du meme contenu que la page CV
    // reserve aux visiteurs inscrits : sinon redirection vers le formulaire (InscriptionAuthenticator::start)
    #[Route('/cv/{_locale}/pdf', name: 'app_cv_pdf', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    #[IsGranted('ROLE_VISITEUR')]
    public function cvPdf(Request $request, CvPdfGenerator $generateur): Response
    {
        $html = $this->renderView('portail/cv_pdf.html.twig', ['debuts' => $this->debutsCv()]);
        $nomFichier = sprintf('CV-Louis-Pinet-%s.pdf', $request->getLocale());

        return new Response($generateur->generer($html), Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $nomFichier),
            // jamais mis en cache : le PDF est toujours celui du jour
            'Cache-Control' => 'no-store',
        ]);
    }

    #[Route('/contact/{_locale}', name: 'app_contact', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function contact(): Response
    {
        // libelle = cle de traduction, texte = ce qui est affiche, lien = ou mene le clic
        return $this->render('portail/contact.html.twig', [
            'contacts' => [
                ['id' => 'mail', 'libelle' => 'mail', 'texte' => 'pinet.louis.pro@gmail.com', 'lien' => 'mailto:pinet.louis.pro@gmail.com'],
                ['id' => 'linkedin', 'libelle' => 'linkedin', 'texte' => 'linkedin.com/in/louis-pinet', 'lien' => 'https://www.linkedin.com/in/louis-pinet/'],
                ['id' => 'tel', 'libelle' => 'tel', 'texte' => '06 75 96 19 70', 'lien' => 'tel:+33675961970'],
                ['id' => 'github', 'libelle' => 'github', 'texte' => 'github.com/louispinet', 'lien' => 'https://github.com/louispinet'],
                ['id' => 'mixtelecom', 'libelle' => 'site_mixtelecom', 'texte' => 'mixtelecom.fr', 'lien' => 'https://mixtelecom.fr/'],
                ['id' => 'mixheberg', 'libelle' => 'site_mixheberg', 'texte' => 'mixheberg.fr', 'lien' => 'https://www.mixheberg.fr/'],
            ],
        ]);
    }

    // meme principe que le CV : /index (fr par defaut) ou /index/en
    #[Route('/index/{_locale}', name: 'app_index', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function home(): Response
    {
        return $this->render('portail/index.html.twig');
    }

    #[Route('/competence/{_locale}', name: 'app_competence', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function competence(): Response
    {
        return $this->render('portail/competence.html.twig');
    }

    #[Route('/en-savoir-plus/{_locale}', name: 'app_en_savoir_plus', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
    public function enSavoirPlus(#[Autowire(service: 'asset_mapper')] AssetMapperInterface $assetMapper): Response
    {
        // pour chaque sujet : le chemin de sa photo, ou null tant qu'elle n'a pas ete ajoutee
        $themes = [];
        foreach (self::PHOTOS as $theme => $sujets) {
            foreach ($sujets as $sujet) {
                $themes[$theme][] = ['id' => $sujet, 'image' => $this->photoDuSujet($assetMapper, $sujet)];
            }
        }

        return $this->render('portail/en_savoir_plus.html.twig', ['themes' => $themes]);
    }

    private function photoDuSujet(AssetMapperInterface $assetMapper, string $sujet): ?string
    {
        foreach (self::EXTENSIONS_PHOTO as $extension) {
            $chemin = sprintf('images/en-savoir-plus/%s.%s', $sujet, $extension);
            if (null !== $assetMapper->getAsset($chemin)) {
                return $chemin;
            }
        }

        return null;
    }

    /**
     * Dates de debut des experiences et activites du CV.
     * La duree ("1 ans, 4 mois") est calculee dans le template avec le filtre |duree.
     *
     * @return array<string, \DateTimeImmutable>
     */
    private function debutsCv(): array
    {
        return [
            'mixtelecom' => new \DateTimeImmutable('2025-08-01'),
            'hackcess' => new \DateTimeImmutable('2026-10-01'),
            'rcc_27' => new \DateTimeImmutable('2026-10-01'),
            'tir' => new \DateTimeImmutable('2026-09-01'),
            'patinoire' => new \DateTimeImmutable('2026-09-01'),
        ];
    }

    /**
     * Langue a utiliser quand l'URL n'en donne pas :
     * 1. celle que le visiteur a deja choisie (gardee en session par LocaleMemoListener)
     * 2. sinon celle de son navigateur (en-tete Accept-Language)
     * 3. sinon le francais
     */
    private function langueDuVisiteur(Request $request): string
    {
        $memorisee = $request->hasSession() ? $request->getSession()->get('_locale') : null;
        if (\in_array($memorisee, self::LANGUES, true)) {
            return $memorisee;
        }

        // renvoie la premiere langue de la liste (fr) si le navigateur ne demande ni fr ni en
        return $request->getPreferredLanguage(self::LANGUES) ?? 'fr';
    }
}
