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

    public function testFrenchSkillsAreSpelledCorrectly(): void
    {
        $client = static::createClient();
        $client->request('GET', '/competence');

        self::assertSelectorTextContains('#programmer + ul', 'Je maîtrise GitHub et les outils collaboratifs.');
        self::assertSelectorTextContains('#programmer + ul', 'Je peux créer des bases de données en SQL');
        self::assertSelectorTextContains('#administrer + ul', "notamment le codage de l'information");
    }
}
