<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EnSavoirPlusTest extends WebTestCase
{
    public function testHomeContainerLeadsToLearnMorePageInCurrentLanguage(): void
    {
        $client = static::createClient();

        foreach (['/index' => '/en-savoir-plus', '/index/en' => '/en-savoir-plus/en'] as $accueil => $page) {
            $crawler = $client->request('GET', $accueil);
            self::assertSelectorExists('section.container#pour-en-savoir-plus');

            $client->click($crawler->filter('#home-en-savoir-plus')->link());
            self::assertResponseIsSuccessful();
            self::assertSame($page, $client->getRequest()->getPathInfo());
        }
    }

    public function testHomeContainerIsNamedPourEnSavoirPlus(): void
    {
        $client = static::createClient();
        $client->request('GET', '/index');

        self::assertSelectorTextContains('#pour-en-savoir-plus h2', 'Pour en savoir plus');
    }

    public function testPageShowsOnlyThemesAndSubjectsThatHavePhotos(): void
    {
        $client = static::createClient();
        $client->request('GET', '/en-savoir-plus');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Pour en savoir plus');
        self::assertSelectorTextContains('h2#loisirs', 'Loisirs');
        self::assertSelectorTextContains('h2#passions', 'Passions');

        // themes et sujets sans photo : en commentaire dans le controleur, donc absents
        self::assertSelectorTextContains('h2#projets', 'Projets');
        self::assertSelectorNotExists('h2#envies');
        self::assertSelectorNotExists('#photo-reseaux');
        self::assertSelectorNotExists('.plus-photo-vide');

        self::assertSelectorCount(7, 'figure.plus-photo');
        self::assertSelectorTextContains('#photo-tir figcaption', 'Le tir sportif');
        self::assertSelectorTextContains('#photo-minecraft figcaption', 'mod Create');
    }

    public function testEveryShownSubjectHasItsPhoto(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/en-savoir-plus');

        $sources = [];
        foreach (['tir', 'hockey', 'jeux', 'minecraft', 'mixtelecom', 'hackcess', 'rcc'] as $sujet) {
            self::assertSelectorExists('#photo-'.$sujet.' img');
            $sources[] = $crawler->filter('#photo-'.$sujet.' img')->attr('src');
        }

        // chaque photo est bien servie (y compris le .avif et le .webp)
        foreach ($sources as $src) {
            $client->request('GET', $src);
            self::assertResponseIsSuccessful();
        }
    }

    public function testEnglishPageIsTranslated(): void
    {
        $client = static::createClient();
        $client->request('GET', '/en-savoir-plus/en');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Learn more');
        self::assertSelectorTextContains('h2#passions', 'Passions');
        self::assertSelectorTextContains('#photo-minecraft figcaption', 'Create mod');
    }

    public function testMenuLinksToLearnMorePage(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/cv/en');

        self::assertSame('/en-savoir-plus/en', $crawler->filter('nav')->selectLink('Learn more')->attr('href'));
    }

    public function testUnsupportedLocaleReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/en-savoir-plus/de');

        self::assertResponseStatusCodeSame(404);
    }
}
