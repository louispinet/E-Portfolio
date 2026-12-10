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
        self::assertSelectorTextContains('.home-subtitle', 'étudiant en BUT R&T');
        self::assertSelectorTextContains('.home-badge', 'groupe B2');
        self::assertSelectorCount(3, '.home-card');
        self::assertSelectorTextContains('.home-about', 'Je suis un étudiant en BUT Réseaux et Télécommunications');
    }

    public function testLanguageSwitchGoesToEnglishHome(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/index');

        $crawler = $client->click($crawler->filter('#switch-language')->link());
        self::assertResponseIsSuccessful();
        self::assertSame('/index/en', $client->getRequest()->getPathInfo());
        self::assertSelectorTextContains('.home-badge', 'group B2');
        self::assertSelectorTextContains('.home-about', 'About me');

        // le bouton "Voir mon CV" garde la langue courante
        self::assertSame('/cv/en', $crawler->selectLink('View my CV')->attr('href'));
    }

    public function testPortailRedirectsToHome(): void
    {
        $client = static::createClient();
        $client->request('GET', '/portail');

        self::assertResponseRedirects('/index');
    }

    public function testUnsupportedLocaleReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/index/de');

        self::assertResponseStatusCodeSame(404);
    }
}
