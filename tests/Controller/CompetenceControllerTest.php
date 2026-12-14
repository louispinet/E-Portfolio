<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CompetenceControllerTest extends WebTestCase
{
    public function testDropdownLinksToEachCompetenceSection(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/competence');

        self::assertResponseIsSuccessful();

        // le menu deroulant contient un lien par sous-titre de la page
        $liens = $crawler->filter('nav .nav-dropdown-menu a');
        self::assertCount(3, $liens);

        foreach ($liens as $lien) {
            // la langue par defaut (fr) n'apparait pas dans l'URL : /competence#ancre
            [$url, $ancre] = explode('#', $lien->getAttribute('href'));
            self::assertSame('/competence', $url);
            // chaque lien pointe vers un h2 qui existe et porte le meme titre
            self::assertSelectorTextSame('h2#'.$ancre, trim($lien->textContent));
        }
    }

    public function testDropdownFollowsCurrentLanguage(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/index/en');

        $lien = $crawler->filter('nav .nav-dropdown-menu a')->first();
        self::assertSame('/competence/en#administrer', $lien->attr('href'));
        self::assertSame('Administer networks and the Internet', trim($lien->text()));
    }

    public function testEachCompetenceHasPhotoSection(): void
    {
        $client = static::createClient();

        foreach (['/competence', '/competence/en'] as $url) {
            $client->request('GET', $url);

            self::assertResponseIsSuccessful();
            self::assertSelectorCount(3, 'section.competence-photos');
        }

        self::assertSelectorTextContains('h2 + ul li', 'Wireshark');
    }

    public function testEachCompetenceShowsItsEvidencePhotosWithCaptions(): void
    {
        $client = static::createClient();
        $client->request('GET', '/competence');

        self::assertSelectorCount(2, 'section[aria-labelledby="administrer"] figure.competence-photo');
        self::assertSelectorCount(3, 'section[aria-labelledby="connecter"] figure.competence-photo');
        self::assertSelectorCount(2, 'section[aria-labelledby="programmer"] figure.competence-photo');
        self::assertSelectorTextContains('section[aria-labelledby="connecter"]', 'Fluke CableIQ');
        // la section connecter n'est plus vide
        self::assertSelectorTextContains('#connecter + ul', 'prises RJ45');

        $client->request('GET', '/competence/en');
        self::assertSelectorTextContains('section[aria-labelledby="programmer"] figcaption', 'matrix keypad');
    }

    public function testEvidencePhotosAreServedAndLinkToFullSize(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/competence');

        $images = $crawler->filter('figure.competence-photo');
        self::assertCount(7, $images);

        foreach ($images as $figure) {
            $img = $figure->getElementsByTagName('img')->item(0);
            $lien = $figure->getElementsByTagName('a')->item(0);
            self::assertSame($img->getAttribute('src'), $lien->getAttribute('href'));
            self::assertNotSame('', $img->getAttribute('alt'));

            $client->request('GET', $img->getAttribute('src'));
            self::assertResponseIsSuccessful();
        }
    }

    public function testFrenchSkillsAreSpelledCorrectly(): void
    {
        $client = static::createClient();
        $client->request('GET', '/competence');

        self::assertSelectorTextContains('#programmer + ul', 'Je maîtrise GitHub et les outils collaboratifs.');
        self::assertSelectorTextContains('#programmer + ul', 'Je peux créer des bases de données en SQL');
        self::assertSelectorTextContains('#administrer + ul', "notamment le codage de l'information");
    }
}
