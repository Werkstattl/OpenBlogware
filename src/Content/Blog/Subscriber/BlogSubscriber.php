<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Content\Blog\Subscriber;

use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Media\MediaCollection;
use Shopware\Core\Content\Product\SalesChannel\Listing\Filter;
use Shopware\Core\Content\Product\SalesChannel\Listing\FilterCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityLoadedEvent;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Aggregation\Aggregation;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Aggregation\Bucket\FilterAggregation;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Aggregation\Metric\EntityAggregation;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsAnyFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\NotFilter;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Request;
use Werkl\OpenBlogware\Content\Blog\BlogEntryDefinition;
use Werkl\OpenBlogware\Content\Blog\BlogEntryEntity;
use Werkl\OpenBlogware\Content\Blog\Events\BlogListingFilterBuildEvent;
use Werkl\OpenBlogware\Content\Blog\Events\BlogMainFilterEvent;
use Werkl\OpenBlogware\WerklOpenBlogware;

class BlogSubscriber implements EventSubscriberInterface
{
    /**
     * @param EntityRepository<MediaCollection> $mediaRepository
     */
    public function __construct(
        private readonly EntityRepository $mediaRepository,
        private readonly SystemConfigService $systemConfigService
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BlogEntryDefinition::ENTITY_NAME . '.loaded' => 'onBlogEntryLoaded',
            BlogListingFilterBuildEvent::BLOG_MAIN_FILTER_EVENT => 'onBlogMainFilter',
        ];
    }

    /**
     * @param EntityLoadedEvent<BlogEntryEntity> $event
     */
    public function onBlogEntryLoaded(EntityLoadedEvent $event): void
    {
        /** @var BlogEntryEntity[] $blogEntries */
        $blogEntries = $event->getEntities();

        $mediaIds = array_unique(array_filter(array_map(
            fn (BlogEntryEntity $blogEntry): ?string => is_string($blogEntry->getTranslation('mediaId')) ? $blogEntry->getTranslation('mediaId') : null,
            $blogEntries
        )));

        if (empty($mediaIds)) {
            return;
        }

        /** @var MediaCollection $media */
        $media = $this->mediaRepository->search(new Criteria($mediaIds), $event->getContext())->getEntities();

        foreach ($blogEntries as $blogEntry) {
            $mediaId = $blogEntry->getTranslation('mediaId');

            if ($mediaId === null || !is_string($mediaId) || !$media->has($mediaId)) {
                continue;
            }

            $blogEntry->setMedia($media->get($mediaId));
        }
    }

    public function onBlogMainFilter(BlogMainFilterEvent $event): void
    {
        $criteria = $event->getCriteria();
        $criteriaCollection = new CriteriaCollection();
        $criteriaCollection->add(
            'werkl_blog',
            BlogEntryDefinition::class,
            $criteria
        );

        $request = $event->getRequest();

        $filters = $this->getFilters($request, $event->getSalesChannelContext());
        $aggregations = $this->getAggregations($request, $filters);

        foreach ($aggregations as $aggregation) {
            $criteria->addAggregation($aggregation);
        }

        foreach ($filters as $filter) {
            if ($filter->isFiltered()) {
                $criteria->addPostFilter($filter->getFilter());
            }
        }

        $criteria->addExtension('filters', $filters);
    }

    /**
     * @return array<Aggregation>
     */
    private function getAggregations(Request $request, FilterCollection $filters): array
    {
        $aggregations = [];

        if ($request->get('reduce-aggregations', null) === null) {
            foreach ($filters as $filter) {
                $aggregations = array_merge($aggregations, $filter->getAggregations());
            }

            return $aggregations;
        }

        foreach ($filters as $filter) {
            $excluded = $filters->filtered();

            if ($filter->exclude()) {
                $excluded = $excluded->blacklist($filter->getName());
            }

            foreach ($filter->getAggregations() as $aggregation) {
                if ($aggregation instanceof FilterAggregation) {
                    $aggregation->addFilters($excluded->getFilters());

                    $aggregations[] = $aggregation;

                    continue;
                }

                $aggregation = new FilterAggregation(
                    $aggregation->getName() . '-filtered',
                    $aggregation,
                    $excluded->getFilters()
                );

                $aggregations[] = $aggregation;
            }
        }

        return $aggregations;
    }

    private function getFilters(Request $request, SalesChannelContext $context): FilterCollection
    {
        $filters = new FilterCollection();
        $filters->add($this->getCategoriesFilter($request));
        $filters->add($this->getAuthorsFilter($request, $context));
        $filters->add($this->getTagsFilter($request));

        return $filters;
    }

    private function getCategoriesFilter(Request $request): Filter
    {
        $ids = $this->getFilterByCustomIds('categories', $request);

        return new Filter(
            'categories',
            $ids !== [],
            [
                new EntityAggregation('blogCategories', 'blogCategories.id', 'werkl_blog_category'),
            ],
            new EqualsAnyFilter('blogCategories.id', $ids),
            $ids
        );
    }

    private function getAuthorsFilter(Request $request, SalesChannelContext $context): Filter
    {
        $ids = $this->getFilterByCustomIds('authors', $request);
        $aggregation = new EntityAggregation('authors', 'authorId', 'werkl_blog_author');
        $hideAnonymousAuthor = $this->systemConfigService->get('WerklOpenBlogware.config.hideAnonymousAuthor', $context->getSalesChannelId());

        if ($hideAnonymousAuthor) {
            $ids = array_values(array_filter(
                $ids,
                static fn (string $id): bool => $id !== WerklOpenBlogware::ANONYMOUS_AUTHOR_ID
            ));
            $aggregation = new FilterAggregation(
                'authors-filter',
                $aggregation,
                [new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('authorId', WerklOpenBlogware::ANONYMOUS_AUTHOR_ID)])]
            );
        }

        return new Filter(
            'authors',
            $ids !== [],
            [$aggregation],
            new EqualsAnyFilter('authorId', $ids),
            $ids
        );
    }

    private function getTagsFilter(Request $request): Filter
    {
        $ids = $this->getFilterByCustomIds('tags', $request);

        return new Filter(
            'tags',
            $ids !== [],
            [
                new EntityAggregation('tags', 'tags.id', 'tag'),
            ],
            new EqualsAnyFilter('tags.id', $ids),
            $ids
        );
    }

    /**
     * @return list<string>
     */
    private function getFilterByCustomIds(string $input, Request $request): array
    {
        $ids = $request->query->get($input, '');

        if ($request->isMethod(Request::METHOD_POST)) {
            $ids = $request->request->get($input, '');
        }

        if (!\is_string($ids)) {
            return [];
        }

        $ids = explode('|', $ids);

        return array_values(array_filter($ids));
    }
}
