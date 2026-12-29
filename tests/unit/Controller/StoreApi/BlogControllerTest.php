<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Tests\Unit\Controller\StoreApi;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\EntitySearchResult;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Symfony\Component\HttpFoundation\Request;
use Werkl\OpenBlogware\Content\Blog\BlogEntryCollection;
use Werkl\OpenBlogware\Content\Blog\BlogEntryDefinition;
use Werkl\OpenBlogware\Content\Blog\SalesChannel\BlogEntryActiveFilter;
use Werkl\OpenBlogware\Controller\StoreApi\BlogController;
use Werkl\OpenBlogware\Tests\Unit\Fakes\FakeEntityRepository;
use Werkl\OpenBlogware\Tests\Unit\Traits\ContextTrait;

class BlogControllerTest extends TestCase
{
    use ContextTrait;

    #[TestWith(['GET', null])]
    #[TestWith(['POST', 'example-post'])]
    #[TestWith(['GET', '018f2b7fa4dc7204abb2fd2b63bd52ef'])]
    public function testLoadAppliesSalesChannelVisibility(string $method, ?string $search): void
    {
        $repository = new FakeEntityRepository(new BlogEntryDefinition());
        $repository->entitySearchResults[] = $this->createConfiguredMock(EntitySearchResult::class, [
            'getEntities' => new BlogEntryCollection(),
        ]);
        $context = $this->getSaleChannelContext($this);
        $request = Request::create('/store-api/blog', $method, $search === null ? [] : ['search' => $search]);
        $criteria = new Criteria();
        $filter = new EqualsFilter('noindex', false);
        $criteria->addFilter($filter);

        (new BlogController($repository))->load($request, $criteria, $context);

        $query = $repository->criteria[0];
        $filters = $query->getFilters();
        static::assertContains($filter, $filters);
        $visibility = array_filter($filters, static fn ($item) => $item instanceof BlogEntryActiveFilter);
        static::assertCount(1, $visibility);
        $activeFilter = reset($visibility);
        static::assertSame($context->getSalesChannelId(), $activeFilter->getSalesChannelId());
        static::assertTrue($activeFilter->isPublishedAtFilterEnabled());

        if ($search === 'example-post') {
            static::assertContainsEquals(new EqualsFilter('slug', $search), $filters);
        } elseif ($search !== null) {
            static::assertSame([$search], $query->getIds());
        }
    }
}
