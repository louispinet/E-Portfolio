<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;

final class CvPdfTest extends WebTestCase
{
    public function testCvPageHasDownloadButtonInCurrentLanguage(): void
    {
        $client = static::createClient();

        $client->request('GET', '/cv');
        self::assertSelectorTextContains('#download-cv', 'Télécharger mon CV');
        self::assertSelectorExists('#download-cv[href="/cv/fr/pdf"]');

        $client->request('GET', '/cv/en');
        self::assertSelectorTextContains('#download-cv', 'Download my CV');
        self::assertSelectorExists('#download-cv[href="/cv/en/pdf"]');
    }

    public function testDownloadButtonReturnsAFreshPdf(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/cv/en');

        $client->click($crawler->filter('#download-cv')->link());
        $response = $client->getResponse();

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'application/pdf');
        self::assertResponseHeaderSame('Content-Disposition', 'attachment; filename=CV-Louis-Pinet-en.pdf');
        // genere a chaque fois : jamais mis en cache
        self::assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        self::assertStringStartsWith('%PDF-', (string) $response->getContent());
    }

    public function testPdfHtmlContainsTheTranslatedCv(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        // on simule la requete /cv/en/pdf pour rendre le HTML envoye a dompdf
        $request = Request::create('/cv/en/pdf');
        $request->setLocale('en');
        $container->get('request_stack')->push($request);
        $container->get('translator')->setLocale('en');

        $html = $container->get('twig')->render('portail/cv_pdf.html.twig', [
            'debuts' => array_fill_keys(['mixtelecom', 'hackcess', 'rcc_27', 'tir', 'patinoire'], new \DateTimeImmutable('-14 months')),
        ]);

        self::assertStringContainsString('<html lang="en">', $html);
        self::assertStringContainsString('My CV', $html);
        self::assertStringContainsString('1 years, 2 months', $html);
        self::assertStringContainsString('CV generated on '.date('d/m/Y'), $html);
        self::assertStringContainsString('Target position', $html);
        self::assertStringContainsString('Professional Experience', $html);
        // copyright + licence aussi en bas du PDF
        self::assertStringContainsString('© '.date('Y').' Louis Pinet - CC BY-NC-ND 4.0', $html);
        // pas de menu ni de bouton dans le PDF
        self::assertStringNotContainsString('<nav', $html);
        self::assertStringNotContainsString('download-cv', $html);
    }

    public function testUnsupportedLocaleReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cv/de/pdf');

        self::assertResponseStatusCodeSame(404);
    }
}
