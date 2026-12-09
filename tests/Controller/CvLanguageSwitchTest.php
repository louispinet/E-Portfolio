<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CvLanguageSwitchTest extends WebTestCase
{
    public function testCvIsFrenchByDefaultAndButtonSwitchesToEnglishAndBack(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/cv');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Mon CV');
        self::assertSelectorTextContains('#switch-language', 'English');

        $crawler = $client->click($crawler->filter('#switch-language')->link());
        self::assertResponseIsSuccessful();
        self::assertSame('/cv/en', $client->getRequest()->getPathInfo());
        self::assertSelectorTextContains('h1', 'My CV');
        self::assertSelectorTextContains('#switch-language', 'Français');

        $client->click($crawler->filter('#switch-language')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Mon CV');
    }

    public function testUnsupportedLocaleReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cv/de');

        self::assertResponseStatusCodeSame(404);
    }
}
