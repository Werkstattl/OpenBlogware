import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import { test } from 'node:test';

const SYSTEM_LANGUAGE = 'system-language';
globalThis.Shopware = {
    Context: { api: { systemLanguageId: SYSTEM_LANGUAGE } },
};

// Load the actual administration components without a Vite build.
async function loadComponent(name) {
    const source = await readFile(new URL(
        '../../src/Resources/app/administration/src/module/blog-module/component/' + name + '/index.js',
        import.meta.url,
    ), 'utf8');
    const script = 'const template = "";\n' + source.replace(/^import .*;\n/gm, '');
    return (await import(`data:text/javascript;base64,${Buffer.from(script).toString('base64')}`)).default;
}

const tree = await loadComponent('blog-category-tree');
const treeItem = await loadComponent('blog-tree-item');

function createTree(props) {
    return { allowEdit: true, ...props };
}

function createItem(currentEditMode = null) {
    const calls = [];
    const instance = {
        ...treeItem.data(),
        ...treeItem.methods,
        translationContext: 'werkl-blog-category',
        currentEditElement: null,
        parentScope: { currentEditMode },
        editElementName: () => calls.push('edit'),
        $t: (key) => key,
        $super: (method, ...args) => calls.push([method, ...args]),
    };
    return { instance, calls };
}

const category = (name, translatedName = name) => ({
    id: 'category',
    data: { name, translated: { name: translatedName } },
});

test('categories can be renamed in every language', () => {
    const { disableContextMenu } = tree.computed;

    assert.equal(disableContextMenu.call(createTree({ currentLanguageId: SYSTEM_LANGUAGE })), false);
    assert.equal(disableContextMenu.call(createTree({ currentLanguageId: 'other-language' })), false);
    assert.equal(disableContextMenu.call(createTree({ allowEdit: false })), true);
});

test('only the system language allows to create and delete categories', async () => {
    const { isSystemLanguage } = tree.computed;

    assert.equal(isSystemLanguage.call(createTree({ currentLanguageId: SYSTEM_LANGUAGE })), true);
    assert.equal(isSystemLanguage.call(createTree({ currentLanguageId: 'other-language' })), false);

    const component = '../../src/Resources/app/administration/src/module/blog-module/component/';
    const treeTemplate = await readFile(
        new URL(component + 'blog-category-tree/werkl-blog-category-tree.html.twig', import.meta.url),
        'utf8',
    );
    const itemTemplate = await readFile(
        new URL(component + 'blog-tree-item/blog-tree-item.html.twig', import.meta.url),
        'utf8',
    );

    assert.match(treeTemplate, /:allow-new-categories="allowCreate && isSystemLanguage"/);
    assert.match(treeTemplate, /:allow-delete-categories="allowDelete && isSystemLanguage"/);
    // Subcategories have to receive the same restrictions.
    assert.match(itemTemplate, /:allow-new-categories="allowNewCategories"/);
    assert.match(itemTemplate, /:allow-delete-categories="allowDeleteCategories"/);
});

test('reloading the tree ignores the IDs of a previous save', () => {
    const calls = [];
    const instance = {
        criteria: { setIds: (ids) => calls.push(ids) },
        $super: (method) => calls.push(method),
    };

    tree.methods.loadRootCategories.call(instance);
    assert.deepEqual(calls, [[], 'loadRootCategories']);
});

test('a missing translation shows the inherited name as placeholder', () => {
    const { instance } = createItem();

    assert.equal(instance.getNamePlaceholder(category(null, 'General')), 'General');
    assert.equal(
        instance.getNamePlaceholder({ data: { name: '' } }),
        'werkl-blog-category.general.buttonCreate',
    );
});

test('confirming the new name saves it and leaves the edit mode', () => {
    const { instance, calls } = createItem();
    const item = category(null, 'General');

    instance.onEditCategory(item);
    assert.equal(instance.currentEditElement, 'category');

    instance.onFinishNameingElement('Allgemein', 'key');
    assert.equal(item.data.name, 'Allgemein');
    assert.equal(instance.currentEditElement, null);
    assert.deepEqual(calls, ['edit', ['abortCreateElement', item]]);

    // The blur of the disappearing field must not save a second time.
    instance.onBlurTreeItemInput(item);
    assert.equal(calls.length, 2);
});

for (const method of ['onCancelSubmit', 'onBlurTreeItemInput']) {
    test(`${method} discards the new name`, () => {
        const { instance, calls } = createItem();
        const item = category('General');

        instance.onEditCategory(item);
        instance[method](item);
        assert.equal(item.data.name, 'General');
        assert.equal(instance.currentEditElement, null);
        assert.deepEqual(calls, ['edit']);
    });
}

test('the creation of a new category still uses the core behaviour', () => {
    const { instance, calls } = createItem(() => {});
    const item = category('');

    instance.onFinishNameingElement('New category', 'key');
    instance.onBlurTreeItemInput(item);
    assert.deepEqual(calls, [
        ['onFinishNameingElement', 'New category', 'key'],
        ['abortCreateElement', item],
    ]);
});
