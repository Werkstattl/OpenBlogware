# 5.5.1
- Security update: The Store API now returns only active, published blog entries visible in the current sales channel [#128](https://github.com/Werkstattl/OpenBlogware/pull/128)

# 5.5.0
- Added the possibility to disable pagination in the `blog-listing` CMS element [#119](https://github.com/Werkstattl/OpenBlogware/pull/119)
- Added the possibility to toggle the tag filter in the `blog-listing` CMS element [#120](https://github.com/Werkstattl/OpenBlogware/pull/120)
- Added multiple configuration settings to show blog entry meta information below the title in the `blog` box used in blog listings [#122](https://github.com/Werkstattl/OpenBlogware/pull/122)
- Added optional read more button and improved teaser cut off in the `blog` box used in blog listings [#123](https://github.com/Werkstattl/OpenBlogware/pull/123)
- Added a new configuration setting to hide the anonymous author in the Storefront [#124](https://github.com/Werkstattl/OpenBlogware/pull/124)
- Improved some Administration snippet translations [#118](https://github.com/Werkstattl/OpenBlogware/pull/118)
- Fixed: The author display name now consistently falls back to the full name if the display name is not set [#125](https://github.com/Werkstattl/OpenBlogware/pull/125)

# 5.4.0
- Breaking: The unused `content` field of blog entries has been removed from the database and entity/definition [#101](https://github.com/Werkstattl/OpenBlogware/pull/101)
- Breaking: Renamed some misleading CMS element configurations to better reflect their purpose [#114](https://github.com/Werkstattl/OpenBlogware/pull/114):
  - Element `blog`: `showType` --> `showCategories`
  - Element `blog-detail`: `showCategory` --> `showCategories`
  - Element `blog-newest-listing`: `showType` --> `showCategories`
- Breaking: Coming with the change mentioned above, some Administration blocks have been renamed [#114](https://github.com/Werkstattl/OpenBlogware/pull/114):
  - `werkl-cms-el-config-blog.html.twig`: `werkl_cms_element_blog_config_show_type` --> `werkl_cms_element_blog_config_show_categories`
  - `werkl-cms-el-config-blog-detail.html.twig`: `werkl_cms_element_blog_detail_config_meta_show_category ` --> `werkl_cms_element_blog_detail_config_meta_show_categories`
  - `werkl-cms-el-config-blog-newest-listing.html.twig`: `werkl_cms_element_blog_newest_listing_config_show_type` --> `werkl_cms_element_blog_newest_listing_config_show_categories`
- Breaking: Moved the blog entry publish date in `cms-element-blog-detail.html.twig` into the blog meta section underneath the blog title. The old block `page_product_detail_review_item_info_date` has been removed and a new block `werkl_blog_detail_article_meta_publish_date` has been added. [#113](https://github.com/Werkstattl/OpenBlogware/pull/113)
- Added the possibility to add a custom canonical URL for blog entries [#116](https://github.com/Werkstattl/OpenBlogware/pull/116)
- Added the possibility to prevent blog entries from being indexed by search engines and being excluded from the RSS feed [#117](https://github.com/Werkstattl/OpenBlogware/pull/117)
- Added a new configuration to the `blog-detail` CMS element to show blog entry tags in the meta section underneath the blog title [#107](https://github.com/Werkstattl/OpenBlogware/pull/107)
- Changed all checkbox components to switch components in the Administration [#108](https://github.com/Werkstattl/OpenBlogware/pull/108)
- Changed the icon for categories in the blog detail meta section to better match the overall design [#112](https://github.com/Werkstattl/OpenBlogware/pull/112)
- Improved some Administration snippet translations [#115](https://github.com/Werkstattl/OpenBlogware/pull/115)
- Fixed: The SEO URL template settings page can be saved again when changing the template for blog entries and no blog entries exist [#100](https://github.com/Werkstattl/OpenBlogware/pull/100)
- Fixed: The initial CMS element configuration for the default blog listing and blog detail CMS page is now correctly added on plugin installation [#106](https://github.com/Werkstattl/OpenBlogware/pull/106)
- Fixed: The tooltips in the blog detail meta section are displayed again and spacing between the meta items has been corrected [#109](https://github.com/Werkstattl/OpenBlogware/pull/109) [#110](https://github.com/Werkstattl/OpenBlogware/pull/110) [#111](https://github.com/Werkstattl/OpenBlogware/pull/111)

# 5.3.5

- Duplicating a blog entry now copies its tags. [#98](https://github.com/Werkstattl/OpenBlogware/pull/98)
- The Duplicate action in the blog list and the Edit action for blog layouts in the Shopping Experiences list now display their translated labels.

# 5.3.4

- The storefront blog search now shows only active, published entries that are visible in the current sales channel. [#93](https://github.com/Werkstattl/OpenBlogware/pull/93)
- Searching for blog entries, authors or categories in the global Administration search could exhaust PHP memory. The search now follows these associations only from an entry to its author or categories. [#92](https://github.com/Werkstattl/OpenBlogware/issues/92)
- The plugin now normalises IDs for blog indexing, SEO URL updates and cache invalidation across supported Shopware 6.7 versions. The automated Twig check now uses ludtwig 0.15.0. [#94](https://github.com/Werkstattl/OpenBlogware/pull/94)

# 5.3.3
- Fixed: empty category and tag selections no longer prevent opening the CMS configuration for blog listings and newest blog entries
- Fixed: category and tag selection changes preserve the field structure of translated CMS configuration

# 5.3.2
- Fixed: the save button in the blog editor now displays its translated label instead of the translation key

# 5.3.1
- Fixed: linked blog CMS pages now open in the blog editor from every entry point; the blog page type is hidden in the layout wizard [#89](https://github.com/Werkstattl/OpenBlogware/issues/89) ([#90](https://github.com/Werkstattl/OpenBlogware/pull/90))
- Fixed: incorrect permission keys for the blog navigation, blog categories and category assignments [#85](https://github.com/Werkstattl/OpenBlogware/issues/85)
- Fixed: partial translations of blog entries and categories can now be saved, with missing text falling back to the source language [#87](https://github.com/Werkstattl/OpenBlogware/issues/87)
- Fixed: tag associations, CMS page assignments and translated entry images in the data model [#87](https://github.com/Werkstattl/OpenBlogware/issues/87)
- Improved: compatibility of blog and CMS data queries with the Shopware API

# 5.3.0
- Fixed: wrong criteria associations [#84](https://github.com/Werkstattl/OpenBlogware/pull/84)
- Fixed: several errors [#82](https://github.com/Werkstattl/OpenBlogware/pull/82)

# 5.2.1
- Fixed listing actions not working with older Shopware versions [#80](https://github.com/Werkstattl/OpenBlogware/pull/80)
- Fixed blog entry translations not being duplicated correctly when copying an entry [#81](https://github.com/Werkstattl/OpenBlogware/pull/81)

# 5.2.0
- Added feature to be able to duplicate blog entries [#21](https://github.com/Werkstattl/OpenBlogware/issues/21)
- Added search functionality to the blog listing in the Administration [#43](https://github.com/Werkstattl/OpenBlogware/issues/43)
- Optimised blog configuration sidebar [#71](https://github.com/Werkstattl/OpenBlogware/pull/71)
- Fixed adding blogs creating many shopping experiences [#38](https://github.com/Werkstattl/OpenBlogware/issues/38)
- Fixed incorrect blog URLs in sales-channel-specific sitemaps [#68](https://github.com/Werkstattl/OpenBlogware/issues/68)
- Fixed duplicate SEO URL template creation on installation and missing removal of a table on plugin uninstallation [#78](https://github.com/Werkstattl/OpenBlogware/pull/78)

# 5.1.3
- Fixed inactive blog posts returning HTTP 200 instead of 404 [#62](https://github.com/Werkstattl/OpenBlogware/issues/62)

# 5.1.2
- Fixed SEO URL template to include /blog/ prefix to preserve existing URLs [#61](https://github.com/Werkstattl/OpenBlogware/pull/61)
- Fixed custom landing pages returning HTTP 500 error (removed invalid _httpCache default)

# 5.1.1
- Fixed error when re-saving the blog detail layout [#46](https://github.com/Werkstattl/OpenBlogware/issues/46)

# 5.1.0
- Make blog entry slug editable for SEO optimization in [#30](https://github.com/Werkstattl/OpenBlogware/issues/30)

# 5.0.2
- Compatibility with Shopware 6.7.5.0

# 5.0.1
- Fixed error when saving SEO URL templates [#42](https://github.com/Werkstattl/OpenBlogware/pull/42)

# 5.0.0
- Compatibility with Shopware 6.7
- Renamed BlogEntries entities to BlogEntry

# 4.4.3
- Possible solution for MySQL 8.4 foreign key [#19](https://github.com/Werkstattl/OpenBlogware/issues/19)

# 4.4.2
- Fixed error in cms listing page in the administration [#16](https://github.com/Werkstattl/OpenBlogware/issues/16)
- Add support development button

# 4.4.1
- Preliminary work for fixing error in cms listing page in the administration [#16](https://github.com/Werkstattl/OpenBlogware/issues/16)

# 4.4.0
- Listing cms element in the backend extended with tag multi-selection [#4](https://github.com/Werkstattl/OpenBlogware/issues/4)
- Possible solution for MySQL 8.4 foreign key [#19](https://github.com/Werkstattl/OpenBlogware/issues/19)
- JS error in search popup [#31](https://github.com/Werkstattl/OpenBlogware/issues/31)
- Teaser only display when filled [#32](https://github.com/Werkstattl/OpenBlogware/issues/32)
- Fixed translatable teaser image in administration by @lacknere [#27](https://github.com/Werkstattl/OpenBlogware/pull/27)

# 4.3.0
- Administration optimizations by @lacknere in [#25](https://github.com/Werkstattl/OpenBlogware/pull/25)
- Fixed frontend if no teaser image is set [#26](https://github.com/Werkstattl/OpenBlogware/issues/26)

# 4.2.2
- Fixed category indexer fetching children from wrong table [#22](https://github.com/Werkstattl/OpenBlogware/pull/22)
- Added teaser image translation [#24](https://github.com/Werkstattl/OpenBlogware/pull/24)

# 4.2.1
- Added full width option to blog detail cms element

# 4.2.0
- Added tags [5](https://github.com/Werkstattl/OpenBlogware/issues/5)

# 4.1.4
- Fixed author for meta data [9](https://github.com/Werkstattl/OpenBlogware/issues/9)

# 4.1.3
- Fixed mixed search results [12](https://github.com/Werkstattl/OpenBlogware/issues/12)

# 4.1.2
- Added blog URL preview link to CMS sidebar component [14](https://github.com/Werkstattl/OpenBlogware/issues/14)

# 4.1.1
- Added category id classes to blog listings [10](https://github.com/Werkstattl/OpenBlogware/issues/10)

# 4.1.0
- Shopware 6.6.7.0 compatibility
- Note: This version is not compatible with Shopware versions below 6.6.7
- Fixed missing admin cms blocks [12](https://github.com/Werkstattl/OpenBlogware/issues/12)

# 4.0.2
- Fixed uninstall error

# 4.0.1
- Added category listing cms element
- Fixed rss feed error [#7](https://github.com/Werkstattl/OpenBlogware/issues/7)

# 4.0.0
- Breaking: Renamed plugin internals from Sas\\BlogModule\\SasBlogModule to Werkl\\OpenBlogware\\WerklOpenBlogware
- All content must be fully recreated. Refer to [#8](https://github.com/Werkstattl/OpenBlogware/issues/8) for the SQL commands required for a one-time migration.

# 3.0.4
- Added offset count functionality to the newest blog items element

# 3.0.3
- Changed git tag format so that the plugin can be installed via composer

# 3.0.2
- Renamed to OpenBlogware

# 3.0.1
- Fixed category creation [#3](https://github.com/Werkstattl/OpenBlogware/pull/3)

# 3.0.0
- Compatibility with Shopware 6.6 [#2](https://github.com/Werkstattl/OpenBlogware/pull/2)

# 2.10.0
- Checked list of blog ids before invalidating cache

# 2.0.9
- Set the salutation of Blog Author to be nullable to compatible with Shopware 6.5 and prevent the error when upgrading from Shopware 6.4 to 6.5
- Invalidate cache when editing blog entry

# 2.0.8
- Fixed for issue [#206](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/206)

# 2.0.7
- Fixed for issue [#201](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/201)

# 2.0.6
- Fixed for issue [#201](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/201)
- Fixed for issue [#200](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/200)
- Fixed for issue [#199](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/199)
- Fixed for issue [#195](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/195)

# 2.0.5
- Fixed a bug that cause the blog content to be duplicated at Storefront

# 2.0.4
- Updated the sidebar snippet to be compatible with the new structure of Shopware 6.5's snippets

# 2.0.3
- Fixed the error that the SEO URL template can't be saved after removing the plugin without checking the `Remove all app data permanently` checkbox

# 2.0.2
- Fixed composer version

# 2.0.1
- Fixed `Replace` button did not show on CMS designer

# 2.0.0
- Added feature to be able to create blog entries with the CMS designer

# 1.5.15

- Fix error `Serialization of 'Closure' is not allowed` while compressing cache data in `CachedBlogController`, `CachedBlogRssController`, and `CachedBlogSearchController` classes.
- Remove the non-exists function called `onUpdateCacheCategory` in `BlogCacheInvalidSubscriber` class.
- Fallback `meta title` and `meta description` to the main language if no translation is found.

# 1.5.14

- Remove feature flag FEATURE_SAS_BLOG_V2
- Remove all the code related to FEATURE_SAS_BLOG_V2

# 1.5.12

- Fix If you change your SEO Templates after you created all your blog entries. You get the old URL schema.
- Fixed adding BlogSubscriber to services.xml, now we can filter by author and category on the listing page
- Fix to show the author and category within the blog detail page.
- Added invalidate cache when the blog article was created, updated, or deleted.

# 1.5.11

- Fixed the SEO template setting

# 1.5.10

- Fix to create new seo urls for new sales channel [#75](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/75/files)
- Added a feature flag is FEATURE_SAS_BLOG_V2

# 1.5.9

- Fix default thumbnail size [#110](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/110/files)
- Newest blog items [#108](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/108/files)
- Fix Block is overwritten instead of added [#116](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/116/files)
- Fix issue within the sitemap:generate [#75](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/75/files)

# 1.5.8

- Fix error when run bin/console dal:validation [#97](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/97/files)
- Fix SERP Information and Preview Picture for shopware 6.4.9.0 or later [#100](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/100/files)

# 1.5.7

- Fixed compiled administration file

# 1.5.6

- Integrated ACL [#84](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/84/files)
- Sitemap generation [#78](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/78/files)
- Fixed wrong slug in Umlaute [#83](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/83/files)
- Fixed duplicate Slug [#76](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/76/files)
- Added a plugin option to make the blog search optional [#77](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/77/files)
- RSS Feed - URL: `/blog/rss` [#79](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/79/files)
- Fixed a "back" icon [#80](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/80/files)
- Change `createdAt` to `publishDate` [#81](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/81/files)
- Added SEO Canonical-Link [#82](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/82/files)

# 1.5.5

- change access to global Shopware object [wrongspot](https://github.com/wrongspot)
- set navigation id by active navigation [Drumm3r](https://github.com/Drumm3r)

# 1.5.4

- Fixed blog pro loading

# 1.5.3

- Added missing compiled files

# 1.5.2

- Blog Pro compability

# 1.5.1

- Extended the core search, to be able to search also for blog entries
- Fixed bug for the PWA usage

# 1.5.0

- Added ApiAware flags & store-api controller for usage in PWA and Elasticsearch [Drumm3r](https://github.com/Drumm3r)
- Implemented custom fields [gRoberts84](https://github.com/gRoberts84)
- Fixed Bug which caused that you can't create a blog category anymore

# 1.4.1

- fixed migration issue with the salutation if the default `not_specified` was deleted

# 1.4.0

- Added Shopware 6.4 compability

# 1.3.1

- Added DESC sorting to admin blog listing

# 1.3.0

- Added enable/disable filter for author & category to the blog listing element
- Added enable/disable filter for author & category to the blog detail element
- Added a new `publishedAt` date field for a blog entry
- Added back button to blog detail page
- Centered blog detail post with `col-md-8 offset-md-2`

# 1.2.13

- Added category slug in seo url template

# 1.2.12

- fixed single select element if it's `null`

# 1.2.11

- Listing show author is optional, enabled or disabled by the plugin configuration
- Added `sas_blog_card_footer` and `sas_blog_card_footer_author` twig block
- Fixed empty placeholder author image styling

# 1.2.10

- Storefront date locale fix
- Added author to the storefront
- Overhauled general styling of the listing

# 1.2.9

- Teaser thumbnail size adjusted

# 1.2.8

- Fixed an issue with structure data of the author
- replaced "read more" title name with the actual article title

# 1.2.7

- Fixed error if you have a blog listing + blog detail element on the same CMS page
- Removed unnecessary twig filter
- moved single select data resolver to new folder

# 1.2.6

- Improved single select CMS element & block

#1.2.5

- Adjusted date output in blog box template

# 1.2.4

- Added the possibility to translate categories in non-system language

# 1.2.3

- fixed and improved language selection while creating an entry, because an entry has always to be
  in the system language first, before you can switch to another language

# 1.2.2

- fixed category translated issue in twig template

# 1.2.1

- removed editor.js
- added missing description translation

# 1.2.0

- Replaced editor.js with Shopware's default text editor
- Added `Blog Single Select` CMS element, to show a single blog entry card
- Added counter for meta title and description
- Fixed JSON-LD SEO template
- Prepared plugin base for the Blog PRO version

# 1.1.5

- Added missing German author translations

# 1.1.4

- Added author entity
- Added category entity

# 1.1.3

- changed `SalesChannelCmsPageLoader` to `SalesChannelCmsPageLoaderInterface` in `BlogController`

# 1.1.2

- fixed Blog Plugin kills all meta-Infos from all other pages #20
- fixed Stay on blogpost when saving #14
- fixed Error 500 when using «Raw HTML» in Editor #9

# 1.1.1

- fixed license to MIT

# 1.1.0

- Added teaser image within listing
- fixed error messages if title or slug is empty
- added publish date to listing card

# 1.0.0

- First release in Store
