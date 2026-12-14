<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CvSectionsTest extends WebTestCase
{
    public function testFrenchCvHasTargetPositionAndRequiredSections(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cv');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('header.cv-entete h1', 'Mon CV');
        self::assertSelectorTextContains('header.cv-entete .cv-poste', 'Poste visé : Administrateur réseaux');

        self::assertSelectorTextContains('h2#formations', 'Formations');
        self::assertSelectorTextContains('h2#experiences', 'Expériences Professionnelles');
        self::assertSelectorTextContains('h2#competences', 'Compétences');
        self::assertAnySelectorTextContains('p', 'BUT Réseaux et Télécommunications');
        self::assertAnySelectorTextContains('p', 'Réseaux : configuration de switchs et de routeurs');
    }

    public function testEnglishCvHasTranslatedSections(): void
    {
        $client = static::createClient();
        $client->request('GET', '/cv/en');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.cv-poste', 'Target position : Network administrator');
        self::assertSelectorTextContains('h2#formations', 'Education');
        self::assertSelectorTextContains('h2#experiences', 'Professional Experience');
        self::assertSelectorTextContains('h2#competences', 'Skills');
    }
}
