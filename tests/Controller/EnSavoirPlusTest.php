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

    public function testPageShowsTheFourThemesWithAPhotoSlotPerSubject(): void
    {
        $client = static::createClient();
        $client->request('GET', '/en-savoir-plus');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Pour en savoir plus');
        foreach (['loisirs' => 'Loisirs', 'passions' => 'Passions', 'projets' => 'Projets', 'envies' => 'Envies'] as $id => $titre) {
            self::assertSelectorTextContains('h2#'.$id, $titre);
        }
        self::assertSelectorCount(9, 'figure.plus-photo');
        self::assertSelectorTextContains('#photo-tir figcaption', 'Le tir sportif');
    }

    public function testAddedPhotoReplacesEmptyFrame(): void
    {
        $dossier = \dirname(__DIR__, 2).'/assets/images/en-savoir-plus';
        $creeDossier = !is_dir($dossier);
        if ($creeDossier) {
            mkdir($dossier, 0o777, true);
        }
        $fichier = $dossier.'/jeux.png';
        self::assertFileDoesNotExist($fichier, 'une vraie photo jeux.png existe deja : test ignore pour ne pas l\'effacer');
        // PNG 1x1 transparent
        file_put_contents($fichier, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));

        try {
            $client = static::createClient();
            $client->request('GET', '/en-savoir-plus');

            self::assertSelectorExists('#photo-jeux img[alt="Les jeux vidéo d\'aventure, d\'exploration et d\'action."]');
            self::assertSelectorNotExists('#photo-jeux .plus-photo-vide');
            // les autres sujets gardent leur cadre vide
            self::assertSelectorExists('#photo-tir .plus-photo-vide');
        } finally {
            unlink($fichier);
            if ($creeDossier) {
                rmdir($dossier);
            }
        }
    }

    public function testEnglishPageIsTranslated(): void
    {
        $client = static::createClient();
        $client->request('GET', '/en-savoir-plus/en');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Learn more');
        self::assertSelectorTextContains('h2#envies', 'Ambitions');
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
