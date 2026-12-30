<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Tests\Unit\Storefront;

use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\Adapter\Twig\Extension\NodeExtension;
use Shopware\Core\Framework\Adapter\Twig\TemplateFinder;
use Shopware\Core\Framework\Adapter\Twig\TemplateScopeDetector;
use Shopware\Storefront\Framework\Twig\Extension\IconCacheTwigFilter;
use Shopware\Storefront\Framework\Twig\IconExtension;
use Shopware\Storefront\Framework\Twig\ThumbnailExtension;
use Shopware\Storefront\Storefront;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Environment;
use Twig\Extra\String\StringExtension;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Renders the search suggest template on top of the original Storefront template,
 * with a theme that extends the template of the plugin.
 */
class SearchSuggestTemplateTest extends TestCase
{
    private const TEMPLATE = 'storefront/layout/header/search-suggest.html.twig';

    private const THEME_OVERRIDES = <<<'TWIG'
        {% block layout_search_suggest_result_price %}theme-price{% endblock %}
        {% block layout_search_suggest_result_total %}theme-total{% endblock %}
        TWIG;

    /**
     * This test verifies that theme overrides of the product result blocks
     * are used with and without matching blog entries.
     */
    public function testThemeOverridesOfProductBlocksAreApplied(): void
    {
        foreach ([0, 1] as $blogTotal) {
            $html = $this->render($blogTotal, self::THEME_OVERRIDES);

            static::assertSame($blogTotal, substr_count($html, 'id="blog-tab-pane"'));
            static::assertStringContainsString('Example product', $html);
            static::assertSame(1, substr_count($html, 'theme-price'));
            static::assertStringNotContainsString('19.99 EUR', $html);
            static::assertSame(1, substr_count($html, 'theme-total'));
            static::assertStringNotContainsString('header.searchAllResults', $html);
        }
    }

    /**
     * This test verifies that a theme can extend the whole product result list
     * without replacing the tabs.
     */
    public function testThemeOverrideOfResultListKeepsTabs(): void
    {
        $html = $this->render(1, '{% block layout_search_suggest_results %}theme-list{{ parent() }}{% endblock %}');

        static::assertSame(1, substr_count($html, 'theme-list'));
        static::assertSame(1, substr_count($html, 'id="product-tab-pane"'));
        static::assertSame(1, substr_count($html, 'id="blog-tab-pane"'));
        static::assertStringContainsString('Example product', $html);
    }

    /**
     * This test verifies that both tabs contain their results if no theme overrides exist
     */
    public function testTabsWithoutThemeOverrides(): void
    {
        $html = $this->render(1, '');

        static::assertSame(1, substr_count($html, 'id="product-tab-pane"'));
        static::assertSame(1, substr_count($html, 'id="blog-tab-pane"'));
        static::assertSame(1, substr_count($html, '19.99 EUR'));
        static::assertStringContainsString('header.searchAllResults', $html);
        static::assertStringContainsString('Example blog entry', $html);
    }

    private function render(int $blogTotal, string $themeBlocks): string
    {
        $files = new FilesystemLoader();
        $files->addPath(\dirname(__DIR__, 3) . '/src/Resources/views', 'WerklOpenBlogware');
        $files->addPath(
            \dirname((string) (new \ReflectionClass(Storefront::class))->getFileName()) . '/Resources/views',
            'Storefront'
        );

        $twig = new Environment(new ChainLoader([
            new ArrayLoader([
                '@Theme/' . self::TEMPLATE => "{% sw_extends '@Storefront/" . self::TEMPLATE . "' %}\n" . $themeBlocks,
            ]),
            $files,
        ]));

        // Inheritance order: theme, plugin, Storefront
        $finder = $this->createMock(TemplateFinder::class);
        $finder->method('find')->willReturnCallback(
            static fn (string $template, $ignoreMissing = false, ?string $source = null): string => match ($source) {
                '@Theme/' . self::TEMPLATE => '@WerklOpenBlogware/' . self::TEMPLATE,
                default => str_replace('@Storefront/storefront/layout/header/blog-', '@WerklOpenBlogware/storefront/layout/header/blog-', $template),
            }
        );
        $scopeDetector = new TemplateScopeDetector(new RequestStack());

        $twig->addExtension(new NodeExtension($finder, $scopeDetector));
        $twig->addExtension(new IconExtension());
        $twig->addExtension(new IconCacheTwigFilter());
        $twig->addExtension(new ThumbnailExtension($finder));
        $twig->addExtension(new StringExtension());
        $twig->addFilter(new TwigFilter('trans', static fn (string $key): string => $key));
        $twig->addFilter(new TwigFilter('sw_sanitize', static fn (string $text): string => $text));
        $twig->addFilter(new TwigFilter('currency', static fn (float $price): string => $price . ' EUR'));
        $twig->addFunction(new TwigFunction('seoUrl', static fn (string $route): string => $route));
        $twig->addFunction(new TwigFunction('path', static fn (string $route): string => $route));
        $twig->addFunction(new TwigFunction('config', static fn (string $key): bool => false));

        $blogEntry = ['id' => 'blog', 'translated' => ['title' => 'Example blog entry']];
        $product = [
            'id' => 'product',
            'translated' => ['name' => 'Example product'],
            'calculatedPrice' => ['unitPrice' => 19.99],
        ];

        return $twig->render('@Theme/' . self::TEMPLATE, [
            'page' => [
                'searchTerm' => 'example',
                'searchResult' => [
                    'total' => 1,
                    'entities' => [$product],
                    'extensions' => [
                        'blogResult' => new class($blogTotal, $blogTotal ? [$blogEntry] : []) extends \ArrayObject {
                            /**
                             * @param list<array<string, mixed>> $entries
                             */
                            public function __construct(public int $total, array $entries)
                            {
                                parent::__construct($entries);
                            }
                        },
                    ],
                ],
            ],
        ]);
    }
}
