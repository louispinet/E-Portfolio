<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testHomeIsFrenchByDefault(): void
    {
        $client = static::createClient();
        $client->request('GET', '/index');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Louis PINET - E-Portfolio');
        self::assertSelectorTextContains('.home-subtitle', 'Étudiant en BUT R&T');
        self::assertSelectorTextContains('.home-badge', 'Groupe B2');
        self::assertSelectorCount(3, '.home-card');
        self::assertSelectorTextContains('.home-about', 'Étudiant en première année de BUT Réseaux et Télécommunications');
    }

    public function testLanguageSwitchGoesToEnglishHome(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/index');

        $crawler = $client->click($crawler->filter('#switch-language')->link());
        self::assertResponseIsSuccessful();
        self::assertSame('/index/en', $client->getRequest()->getPathInfo());
        self::assertSelectorTextContains('.home-badge', 'Group B2');
        self::assertSelectorTextContains('.home-about', 'About me');

        // le bouton "Voir mon CV" garde la langue courante
        self::assertSame('/cv/en', $crawler->selectLink('View my CV')->attr('href'));
    }

    public function testContactButtonOpensContactPageInCurrentLanguage(): void
    {
        $client = static::createClient();

        foreach (['/index' => '/contact', '/index/en' => '/contact/en'] as $accueil => $contact) {
            $crawler = $client->request('GET', $accueil);
            $client->click($crawler->filter('#home-contact')->link());

            self::assertResponseIsSuccessful();
            self::assertSame($contact, $client->getRequest()->getPathInfo());
        }
    }

    public function testFaviconIsTheLpLogo(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/index');

        $href = $crawler->filter('link[rel="icon"]')->attr('href');
        self::assertMatchesRegularExpression('#^/assets/images/favicon-[\w-]+\.svg$#', $href);

        // le fichier est bien servi par AssetMapper et contient les initiales
        $client->request('GET', $href);
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('>LP</text>', (string) $client->getInternalResponse()->getContent());
    }

    public function testPortailRedirectsToHome(): void
    {
        $client = static::createClient();
        // le client de test envoie "en-us" par defaut : on simule un navigateur francais
        $client->request('GET', '/portail', server: ['HTTP_ACCEPT_LANGUAGE' => 'fr-FR']);

        self::assertResponseRedirects('/index');
    }

    public function testUnsupportedLocaleReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/index/de');

        self::assertResponseStatusCodeSame(404);
    }
}
