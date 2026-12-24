import template from './blog-tree-item.html.twig';

export default {
    template,

    computed: {
        parentScope() {
            let parentNode = this.$parent;

            while (parentNode.$options.name !== 'sw-tree') {
                parentNode = parentNode.$parent;
            }

            return parentNode;
        },
    },

    data() {
        return {
            editingCategory: null,
        };
    },

    methods: {
        getNamePlaceholder(item) {
            return (
                item.data.translated?.name ||
                this.$t(`${this.translationContext}.general.buttonCreate`)
            );
        },

        onEditCategory(category) {
            this.editingCategory = category;
            this.currentEditElement = category.id;
            this.editElementName();
        },

        onFinishNameingElement(draft, event) {
            if (!this.editingCategory) {
                this.$super('onFinishNameingElement', draft, event);
                return;
            }

            const category = this.editingCategory;
            category.data.name = draft;

            // Leaves the edit mode and makes the tree save the changed categories.
            this.abortCreateElement(category);
        },

        onBlurTreeItemInput(item) {
            this.discardName(item);
        },

        onCancelSubmit(item) {
            this.discardName(item);
        },

        discardName(item) {
            if (this.editingCategory) {
                // The confirm field keeps its own draft, nothing to restore.
                this.currentEditElement = null;
                this.editingCategory = null;
                return;
            }

            // The field also emits a blur when it disappears after a rename.
            // Only the creation of a new category has to be aborted.
            if (this.parentScope.currentEditMode !== null) {
                this.abortCreateElement(item);
            }
        },

        abortCreateElement(item) {
            this.currentEditElement = null;
            this.editingCategory = null;
            this.$super('abortCreateElement', item);
        },
    },
};
