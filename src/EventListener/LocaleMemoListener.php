<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Retient en session la langue de la derniere page visitee,
 * pour que "/" renvoie le visiteur dans la langue qu'il a choisie.
 */
final class LocaleMemoListener
{
    #[AsEventListener(event: KernelEvents::REQUEST)]
    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        // _locale n'existe que sur les routes traduites (cv, index, competence, contact)
        $locale = $request->attributes->get('_locale');

        if (null !== $locale && $request->hasSession()) {
            $request->getSession()->set('_locale', $locale);
        }
    }
}
