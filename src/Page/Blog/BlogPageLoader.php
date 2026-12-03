<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Page\Blog;

use Shopware\Core\Content\Cms\CmsException;
use Shopware\Core\Content\Cms\CmsPageEntity;
use Shopware\Core\Content\Cms\SalesChannel\SalesChannelCmsPageLoaderInterface;
use Shopware\Core\Content\Seo\SeoUrlPlaceholderHandlerInterface;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Exception\InconsistentCriteriaIdsException;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Routing\RoutingException;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigException;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Page\GenericPageLoaderInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Werkl\OpenBlogware\Content\Blog\BlogEntryCollection;
use Werkl\OpenBlogware\Content\Blog\BlogEntryEntity;
use Werkl\OpenBlogware\Content\Blog\BlogSeoUrlRoute;
use Werkl\OpenBlogware\Content\Blog\SalesChannel\BlogEntryActiveFilter;

class BlogPageLoader
{
    /**
     * @param EntityRepository<BlogEntryCollection> $blogRepository
     */
    public function __construct(
        private readonly SystemConfigService $systemConfigService,
        private readonly GenericPageLoaderInterface $genericLoader,
        private readonly EventDispatcherInterface $eventDispatcher,
        private readonly SalesChannelCmsPageLoaderInterface $cmsPageLoader,
        private readonly EntityRepository $blogRepository,
        private readonly SeoUrlPlaceholderHandlerInterface $seoUrlReplacer
    ) {
    }

    /**
     * Loads the blog page data
     * It gets article id from request
     * It get Storefront Page's instance for given request
     * It assigns metadata to page instance
     * It dispatches an event to allow other extensions to modify the page instance
     *
     * @throws CmsException
     * @throws InconsistentCriteriaIdsException
     * @throws RoutingException
     * @throws SystemConfigException
     */
    public function load(Request $request, SalesChannelContext $context): BlogPage
    {
        $articleId = $request->attributes->get('articleId');

        if ($articleId === null || !\is_string($articleId) || $articleId === '') {
            throw RoutingException::missingRequestParameter('articleId', '/articleId');
        }

        $blogEntry = $this->loadBlogEntry($articleId, $context);
        $detailCmsPage = $this->loadBlogDetailCmsPage($request, $context);

        $page = $this->genericLoader->load($request, $context);
        $page = BlogPage::createFrom($page);

        $page->setBlogEntry($blogEntry);
        $page->setCmsPage($detailCmsPage);

        $this->loadMetaData($page);

        $this->eventDispatcher->dispatch(new BlogPageLoadedEvent($page, $context, $request));

        return $page;
    }

    /**
     * Loads the Blog Entry for the given article id
     * It creates a criteria with the given article id
     *   then associates the author's salutation and blog categories
     * It dispatches an event to allow other extensions to modify the criteria
     * It gets and returns the Blog Entry's instance for the given criteria
     *
     * @throws CmsException
     */
    private function loadBlogEntry(string $articleId, SalesChannelContext $context): BlogEntryEntity
    {
        $criteria = (new Criteria([$articleId]))
            ->addAssociation('blogAuthor.salutation')
            ->addAssociation('blogCategories')
            ->addAssociation('tags')
            ->addFilter(new BlogEntryActiveFilter($context->getSalesChannelId(), false));
        $this->eventDispatcher->dispatch(new BlogPageCriteriaEvent($articleId, $criteria, $context));

        $blogEntry = $this->blogRepository
            ->search($criteria, $context->getContext())
            ->getEntities()
            ->first();

        if (!$blogEntry instanceof BlogEntryEntity) {
            throw CmsException::pageNotFound($articleId);
        }

        return $blogEntry;
    }

    /**
     * Loads the CMS Page for the blog detail page
     * It gets the CMS Page's id from the plugin configuration
     * It gets and returns the CMS Page's instance for the given id
     *
     * @throws CmsException
     * @throws SystemConfigException
     */
    private function loadBlogDetailCmsPage(Request $request, SalesChannelContext $context): CmsPageEntity
    {
        $detailCmsPageId = $this->systemConfigService->getString('WerklOpenBlogware.config.cmsBlogDetailPage', $context->getSalesChannelId());

        if (!$detailCmsPageId) {
            throw SystemConfigException::configurationNotFound('WerklOpenBlogware');
        }

        $detailCmsPage = $this->cmsPageLoader->load($request, new Criteria([$detailCmsPageId]), $context)->getEntities()->first();

        if (!$detailCmsPage instanceof CmsPageEntity) {
            throw CmsException::pageNotFound($detailCmsPageId);
        }

        return $detailCmsPage;
    }

    private function loadMetaData(BlogPage $page): void
    {
        $metaInformation = $page->getMetaInformation();
        $blogEntry = $page->getBlogEntry();

        if ($metaInformation === null || $blogEntry === null) {
            return;
        }

        $metaAuthor = $blogEntry->getBlogAuthor() ? $blogEntry->getBlogAuthor()->getFullName() : '';
        $metaTitle = $blogEntry->getTranslation('metaTitle') ?? $blogEntry->getTitle();
        $metaDescription = $blogEntry->getTranslation('metaDescription') ?? $blogEntry->getTeaser();
        $canonical = $blogEntry->getTranslation('canonical') ?? $blogEntry->getCanonical();

        \assert($metaTitle === null || \is_string($metaTitle));
        \assert($metaDescription === null || \is_string($metaDescription));
        \assert($canonical === null || \is_string($canonical));

        if ($canonical === null || $canonical === '') {
            $canonical = $this->seoUrlReplacer->generate(BlogSeoUrlRoute::ROUTE_NAME, ['articleId' => $blogEntry->getId()]);
        }

        $metaInformation->setAuthor($metaAuthor ?? '');
        $metaInformation->setMetaTitle($metaTitle ?? '');
        $metaInformation->setMetaDescription($metaDescription ?? '');
        $metaInformation->setCanonical($canonical);

        if ($blogEntry->getNoindex() || $blogEntry->getPublishedAt() > new \DateTime()) {
            $metaInformation->setRobots('noindex');
        }
    }
}
