<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FooterTest extends WebTestCase
{
    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function pages(): iterable
    {
        foreach (['index', 'cv', 'competence', 'en-savoir-plus', 'contact'] as $page) {
            yield $page.' fr' => ['/'.$page, 'Sauf mention contraire', 'deed.fr'];
            yield $page.' en' => ['/'.$page.'/en', 'Unless otherwise stated', 'deed.en'];
        }
    }

    #[DataProvider('pages')]
    public function testEveryPageHasCopyrightAndCreativeCommonsFooter(string $url, string $texte, string $deed): void
    {
        $client = static::createClient();
        $client->request('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('footer.site-footer', '© '.date('Y').' Louis Pinet');
        self::assertSelectorTextContains('footer.site-footer', $texte);
        self::assertSelectorTextContains('footer.site-footer', 'CC BY-NC-ND 4.0');
        self::assertSelectorExists(sprintf(
            'footer.site-footer a[rel~="license"][href="https://creativecommons.org/licenses/by-nc-nd/4.0/%s"]',
            $deed,
        ));
    }
}
