import template from './werkl-blog-category-tree.html.twig';

export default {
    template,

    emits: ['change-category-id'],

    data() {
        return {
            blogCategory: null,
            translationContext: 'werkl-blog-category',
        };
    },

    computed: {
        categoryRepository() {
            return this.repositoryFactory.create('werkl_blog_category');
        },

        category() {
            return this.blogCategory;
        },

        isSystemLanguage() {
            return (
                this.currentLanguageId === Shopware.Context.api.systemLanguageId
            );
        },

        disableContextMenu() {
            // The core disables the whole menu outside of the system language,
            // but it is the only way to translate the name of a category.
            return !this.allowEdit;
        },
    },

    methods: {
        changeCategory(category) {
            this.$emit('change-category-id', category.id);
        },

        loadRootCategories() {
            // Saving a subcategory leaves the ID of its parent in the shared
            // criteria, which would hide all other categories on a reload.
            this.criteria.setIds([]);

            return this.$super('loadRootCategories');
        },

        syncProducts() {},
    },
};
