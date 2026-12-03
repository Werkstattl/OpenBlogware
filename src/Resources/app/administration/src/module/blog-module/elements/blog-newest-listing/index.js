const { Component } = Shopware;

Component.register('werkl-cms-el-newest-listing', () => import('./component'));
Component.register(
    'werkl-cms-el-config-newest-listing',
    () => import('./config')
);
Component.register(
    'werkl-cms-el-preview-newest-listing',
    () => import('./preview')
);

Shopware.Service('cmsService').registerCmsElement({
    name: 'blog-newest-listing',
    label: 'werkl-blog.elements.blogNewestListing.label',
    component: 'werkl-cms-el-newest-listing',
    configComponent: 'werkl-cms-el-config-newest-listing',
    previewComponent: 'werkl-cms-el-preview-newest-listing',
    defaultConfig: {
        itemCount: {
            source: 'static',
            value: 5,
        },
        offsetCount: {
            source: 'static',
            value: 0,
        },
        showCategories: {
            source: 'static',
            value: 'all',
        },
        blogCategories: {
            source: 'static',
            value: [],
            entity: {
                name: 'werkl_blog_categories',
            },
        },
    },
    collect: Shopware.Service('cmsService').getCollectFunction(),
});
