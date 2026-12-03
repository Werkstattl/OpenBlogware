<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Tests\Unit\Page\Blog;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Content\Cms\CmsException;
use Shopware\Core\Content\Cms\CmsPageCollection;
use Shopware\Core\Content\Cms\CmsPageEntity;
use Shopware\Core\Content\Cms\SalesChannel\SalesChannelCmsPageLoaderInterface;
use Shopware\Core\Content\Seo\SeoUrlPlaceholderHandlerInterface;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\EntitySearchResult;
use Shopware\Core\Framework\Routing\RoutingException;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigException;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Page\GenericPageLoaderInterface;
use Shopware\Storefront\Page\MetaInformation;
use Shopware\Storefront\Page\Page;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Werkl\OpenBlogware\Content\Blog\BlogEntryCollection;
use Werkl\OpenBlogware\Content\Blog\BlogEntryDefinition;
use Werkl\OpenBlogware\Content\Blog\BlogEntryEntity;
use Werkl\OpenBlogware\Content\BlogAuthor\BlogAuthorEntity;
use Werkl\OpenBlogware\Page\Blog\BlogPage;
use Werkl\OpenBlogware\Page\Blog\BlogPageLoader;
use Werkl\OpenBlogware\Tests\Unit\Fakes\FakeEntityRepository;
use Werkl\OpenBlogware\Tests\Unit\Traits\ContextTrait;

class BlogPageLoaderTest extends TestCase
{
    use ContextTrait;

    private SystemConfigService $systemConfigService;

    private GenericPageLoaderInterface $genericLoader;

    private SalesChannelCmsPageLoaderInterface $cmsPageLoader;

    private EventDispatcherInterface $eventDispatcher;

    private EntityRepository $blogRepository;

    private BlogPageLoader $blogPageLoader;

    private SalesChannelContext $salesChannelContext;

    private SeoUrlPlaceholderHandlerInterface $seoUrlReplacer;

    protected function setUp(): void
    {
        $this->systemConfigService = $this->createMock(SystemConfigService::class);
        $this->genericLoader = $this->createMock(GenericPageLoaderInterface::class);
        $this->cmsPageLoader = $this->createMock(SalesChannelCmsPageLoaderInterface::class);
        $this->eventDispatcher = $this->createMock(EventDispatcherInterface::class);
        $this->blogRepository = new FakeEntityRepository(new BlogEntryDefinition());
        $this->seoUrlReplacer = $this->createMock(SeoUrlPlaceholderHandlerInterface::class);

        $this->salesChannelContext = $this->getSaleChannelContext($this);

        $this->blogPageLoader = new BlogPageLoader(
            $this->systemConfigService,
            $this->genericLoader,
            $this->eventDispatcher,
            $this->cmsPageLoader,
            $this->blogRepository,
            $this->seoUrlReplacer
        );
    }

    #[DataProvider('getTestData')]
    public function testLoadData(
        ?string $requestArticleId,
        bool $hasBlogEntry,
        ?string $detailCmsPageId,
        bool $hasCmsPage,
        ?string $exceptionClass,
        int $expectedDispatches,
        array $metaInformation
    ): void {
        $request = new Request([], [], ['articleId' => $requestArticleId]);

        $blogSearchResults = $this->createBlogSearchResult($hasBlogEntry, $requestArticleId, $metaInformation);
        $this->blogRepository->entitySearchResults = [$blogSearchResults];

        if ($detailCmsPageId) {
            $this->systemConfigService->expects(static::once())->method('getString')->willReturn($detailCmsPageId);
        }

        if ($hasCmsPage) {
            $cmsPageSearchResults = $this->createCmsPageLoaderResult($detailCmsPageId);
            $this->cmsPageLoader->expects(static::once())->method('load')->willReturn($cmsPageSearchResults);
        }

        if ($exceptionClass) {
            $this->expectException($exceptionClass);
        }

        $this->eventDispatcher->expects(static::exactly($expectedDispatches))->method('dispatch');

        $genericPage = $this->createGenericPage();
        $this->genericLoader->method('load')->willReturn($genericPage);

        $actualPage = $this->blogPageLoader->load($request, $this->salesChannelContext);

        static::assertInstanceOf(BlogPage::class, $actualPage);
        static::assertSame($detailCmsPageId, $actualPage->getCmsPage()->getId());

        static::assertIsObject($actualPage);
        static::assertTrue(property_exists($actualPage, 'blogEntry'));
        static::assertInstanceOf(BlogEntryEntity::class, $actualPage->getBlogEntry());

        static::assertTrue(property_exists($actualPage, 'metaInformation'));
        static::assertInstanceOf(MetaInformation::class, $actualPage->getMetaInformation());
        static::assertSame($metaInformation['metaTitle'], $actualPage->getMetaInformation()->getMetaTitle());
        static::assertSame($metaInformation['metaDescription'], $actualPage->getMetaInformation()->getMetaDescription());
        static::assertSame($metaInformation['metaAuthor'], $actualPage->getMetaInformation()->getAuthor());
    }

    /**
     * Get test data with array structure:
     * - article id
     * - has blog entry that matches above article id
     * - detail cms page id
     * - has cms page matches above page id
     * - exception class to be thrown
     * - expected number of event dispatches
     * - meta information
     */
    public static function getTestData(): array
    {
        return [
            'test the article id is not set in the request' => [
                null,
                false,
                null,
                false,
                RoutingException::class,
                0,
                [],
            ],
            'test the article id not match to any existing article' => [
                'bl-100',
                false,
                null,
                false,
                CmsException::class,
                1,
                [],
            ],
            'test there is no configuration for the blog page' => [
                'bl-100',
                true,
                null,
                false,
                SystemConfigException::class,
                1,
                [],
            ],
            'test there is no cms pages matching the configured blog page id' => [
                'bl-100',
                true,
                'cms-111',
                false,
                CmsException::class,
                1,
                [],
            ],
            'test the loader is able to load the blog page' => [
                'bl-100',
                true,
                'cms-111',
                true,
                null,
                2,
                [
                    'metaTitle' => 'blog title',
                    'metaDescription' => 'blog teaser',
                    'metaAuthor' => 'meta author',
                ],
            ],
        ];
    }

    /**
     * Create search result for the blog repository.
     * It also creates the blog entry collection returned by getEntities().
     */
    private function createBlogSearchResult(
        bool $hasBlogEntry,
        ?string $articleId,
        ?array $metaInformation
    ): ?EntitySearchResult {
        $searchResults = $this->createMock(EntitySearchResult::class);
        $entities = new BlogEntryCollection();
        $searchResults->method('getEntities')->willReturn($entities);

        if ($hasBlogEntry) {
            $blogEntry = $this->createConfiguredMock(BlogEntryEntity::class, [
                'getId' => $articleId,
                'getTitle' => 'blog title',
                'getTeaser' => 'blog teaser',
                'getPublishedAt' => new \DateTimeImmutable('-1 day'),
                'getMetaTitle' => $metaInformation['metaTitle'] ?? null,
                'getMetaDescription' => $metaInformation['metaDescription'] ?? null,
                'getBlogAuthor' => $this->createConfiguredMock(BlogAuthorEntity::class, [
                    'getFullName' => $metaInformation['metaAuthor'] ?? null,
                ]),
            ]);

            $entities->add($blogEntry);
        }

        return $searchResults;
    }

    /**
     * Create search result with the given cms page id.
     * It also creates the CMS page collection returned by getEntities().
     */
    private function createCmsPageLoaderResult(?string $cmsPageId = null): ?EntitySearchResult
    {
        $searchResults = $this->createMock(EntitySearchResult::class);
        $entities = new CmsPageCollection();
        $searchResults->method('getEntities')->willReturn($entities);

        if ($cmsPageId) {
            $cmsPage = $this->createConfiguredMock(CmsPageEntity::class, [
                'getId' => $cmsPageId,
            ]);

            $entities->add($cmsPage);
        }

        return $searchResults;
    }

    /**
     * Create generic page for testing.
     * It creates generic pagelet and setups its meta information.
     */
    private function createGenericPage(): Page
    {
        $metaInformation = new MetaInformation();

        $page = new Page();
        $page->setMetaInformation($metaInformation);

        return $page;
    }
}
