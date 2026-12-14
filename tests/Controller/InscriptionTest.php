<?php

namespace App\Tests\Controller;

use App\Security\Visiteur;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class InscriptionTest extends WebTestCase
{
    public function testPdfIsRefusedWithoutSignUpAndRedirectsToTheFormInSameLanguage(): void
    {
        $client = static::createClient();

        $client->request('GET', '/cv/fr/pdf');
        self::assertResponseRedirects('/inscription');

        $client->request('GET', '/cv/en/pdf');
        self::assertResponseRedirects('/inscription/en');
    }

    public function testCvPageShowsSignUpButtonInsteadOfDownload(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cv');

        self::assertSelectorNotExists('#download-cv');
        self::assertSelectorExists('#inscription-cv[href="/inscription"]:not([download])');
        self::assertSelectorTextContains('#inscription-cv', "S'inscrire pour télécharger mon CV");
    }

    public function testInvalidFormShowsErrorsAndDoesNotSignIn(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/inscription');

        $client->submit($crawler->selectButton('Accéder au CV')->form([
            'inscription[prenom]' => '',
            'inscription[nom]' => 'Martin',
            'inscription[email]' => 'pas-un-email',
        ]));

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('#form-inscription', "Merci d'indiquer votre prénom.");
        self::assertSelectorTextContains('#form-inscription', "Cette adresse e-mail n'est pas valide.");
        self::assertSelectorTextContains('#form-inscription', 'Vous devez accepter pour accéder au CV.');

        $client->request('GET', '/cv/fr/pdf');
        self::assertResponseRedirects('/inscription');
    }

    public function testValidSignUpUnlocksThePdfDownload(): void
    {
        $client = static::createClient();
        $this->sInscrire($client, '/inscription');

        self::assertResponseRedirects('/cv');
        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('.cv-flash', 'Merci Alice, vous pouvez maintenant télécharger mon CV.');
        self::assertSelectorTextContains('.cv-visiteur', 'Alice');

        $client->click($crawler->filter('#download-cv')->link());
        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'application/pdf');
        self::assertStringStartsWith('%PDF-', (string) $client->getResponse()->getContent());
    }

    public function testEnglishSignUpGoesBackToEnglishCv(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/inscription/en');
        self::assertSelectorTextContains('h1', 'Download my CV');

        $client->submit($crawler->selectButton('Get the CV')->form($this->champsValides()));
        self::assertResponseRedirects('/cv/en');
    }

    public function testAlreadySignedUpVisitorSkipsTheForm(): void
    {
        $client = static::createClient();
        $client->loginUser(new Visiteur('Alice', 'Martin', 'alice@example.com'));

        $client->request('GET', '/inscription/en');
        self::assertResponseRedirects('/cv/en');
    }

    public function testLogoutLocksThePdfAgain(): void
    {
        $client = static::createClient();
        $this->sInscrire($client, '/inscription');
        $crawler = $client->followRedirect();

        $client->click($crawler->filter('#deconnexion')->link());
        $client->request('GET', '/cv/fr/pdf');
        self::assertResponseRedirects('/inscription');
    }

    private function sInscrire(KernelBrowser $client, string $url): void
    {
        $crawler = $client->request('GET', $url);
        $client->submit($crawler->selectButton('Accéder au CV')->form($this->champsValides()));
    }

    /**
     * @return array<string, string|bool>
     */
    private function champsValides(): array
    {
        return [
            'inscription[prenom]' => 'Alice',
            'inscription[nom]' => 'Martin',
            'inscription[email]' => 'alice@example.com',
            'inscription[organisation]' => 'Orange',
            'inscription[consentement]' => true,
        ];
    }
}
