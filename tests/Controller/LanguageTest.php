<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LanguageTest extends WebTestCase
{
    // --- 14 : langue du navigateur ---

    public function testRootUsesEnglishBrowserLanguage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'en-US,en;q=0.9']);

        self::assertResponseRedirects('/index/en');
    }

    public function testRootUsesFrenchBrowserLanguage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'fr-FR,fr;q=0.9,en;q=0.8']);

        self::assertResponseRedirects('/index');
    }

    public function testRootFallsBackToFrenchForOtherLanguages(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'de-DE,de;q=0.9']);

        self::assertResponseRedirects('/index');
    }

    public function testChosenLanguageBeatsBrowserLanguage(): void
    {
        $client = static::createClient();

        // navigateur en anglais, mais le visiteur clique sur "Français"
        $crawler = $client->request('GET', '/index/en', server: ['HTTP_ACCEPT_LANGUAGE' => 'en']);
        $client->click($crawler->filter('#switch-language')->link());
        self::assertSame('/index', $client->getRequest()->getPathInfo());

        // en revenant sur la racine, son choix est respecte
        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'en']);
        self::assertResponseRedirects('/index');
    }

    // --- 13 : la langue suit le visiteur sur toutes les pages ---

    public function testEveryNavLinkKeepsEnglish(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/cv/en');

        $liens = $crawler->filter('nav a:not(#switch-language)')->each(fn ($a) => explode('#', $a->attr('href'))[0]);
        self::assertSame(
            ['/index/en', '/cv/en', '/competence/en', '/competence/en', '/competence/en', '/competence/en', '/en-savoir-plus/en', '/contact/en'],
            $liens,
        );
        self::assertSelectorExists('html[lang="en"]');
    }

    public function testEveryPageCanSwitchLanguage(): void
    {
        $client = static::createClient();

        foreach (['/index', '/cv', '/competence', '/en-savoir-plus', '/contact'] as $url) {
            $crawler = $client->request('GET', $url);
            self::assertResponseIsSuccessful();
            self::assertSelectorExists('html[lang="fr"]');

            $client->click($crawler->filter('#switch-language')->link());
            self::assertResponseIsSuccessful();
            self::assertSame($url.'/en', $client->getRequest()->getPathInfo());
            self::assertSelectorExists('html[lang="en"]');
        }
    }

    public function testContactPageIsTranslated(): void
    {
        $client = static::createClient();

        $client->request('GET', '/contact');
        self::assertSelectorTextContains('main, body', 'Vous pouvez me contacter');
        self::assertSelectorExists('#contact-mail a[href="mailto:pinet.louis.pro@gmail.com"]');
        self::assertSelectorExists('#contact-linkedin a[href="https://www.linkedin.com/in/louis-pinet/"][target="_blank"][rel~="noopener"]');
        self::assertSelectorExists('#contact-tel a[href="tel:+33675961970"]');
        self::assertSelectorTextContains('#contact-tel', 'Tél.');
        self::assertSelectorTextContains('#contact-tel', '06 75 96 19 70');
        self::assertSelectorExists('#contact-github a[href="https://github.com/louispinet"][target="_blank"]');
        self::assertSelectorExists('#contact-mixtelecom a[href="https://mixtelecom.fr/"][target="_blank"]');
        self::assertSelectorExists('#contact-mixheberg a[href="https://www.mixheberg.fr/"][target="_blank"]');
        self::assertSelectorTextContains('#contact-github', 'GitHub');
        self::assertSelectorTextContains('#contact-mixheberg', 'MixHeberg');

        $client->request('GET', '/contact/en');
        self::assertSelectorTextContains('main, body', 'You can reach me');
        self::assertSelectorTextContains('#contact-linkedin', 'LinkedIn');
        // le bouton du CV est aussi sur la page contact, dans la langue de la page (inscription d'abord)
        self::assertSelectorExists('#inscription-cv[href="/inscription/en"]');
        self::assertSelectorTextContains('#switch-language', 'Français');
    }
}
