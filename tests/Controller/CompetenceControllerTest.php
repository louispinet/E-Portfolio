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
}
