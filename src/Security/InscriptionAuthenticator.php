<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

/**
 * Authenticator du pare-feu "main".
 *
 * 1. Point d'entree (start) : un visiteur non inscrit qui demande le CV en PDF
 *    est renvoye vers le formulaire d'inscription, dans sa langue.
 * 2. La connexion elle-meme est faite par InscriptionController avec Security::login(),
 *    une fois le formulaire valide : Symfony exige un authenticator sur le pare-feu pour ca,
 *    mais celui-ci ne lit jamais la requete lui-meme (supports() renvoie false).
 */
final class InscriptionAuthenticator extends AbstractAuthenticator implements AuthenticationEntryPointInterface
{
    public function __construct(private readonly UrlGeneratorInterface $urlGenerator)
    {
    }

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        $langue = $request->attributes->get('_locale', 'fr');

        return new RedirectResponse($this->urlGenerator->generate('app_inscription', ['_locale' => $langue]));
    }

    public function supports(Request $request): ?bool
    {
        return false;
    }

    public function authenticate(Request $request): Passport
    {
        throw new \LogicException('Connexion uniquement via le formulaire d\'inscription (Security::login).');
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // le controleur choisit lui-meme la page suivante
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return null;
    }
}
