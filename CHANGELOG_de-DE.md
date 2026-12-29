# 5.5.1
- Sicherheitsupdate: Die Store API gibt nur noch aktive, bereits veröffentlichte Blogeinträge zurück, die im aktuellen Verkaufskanal sichtbar sind [#128](https://github.com/Werkstattl/OpenBlogware/pull/128)

# 5.5.0
- Die Möglichkeit, die Paginierung im `blog-listing` CMS-Element zu deaktivieren, wurde hinzugefügt [#119](https://github.com/Werkstattl/OpenBlogware/pull/119)
- Die Möglichkeit, den Tag-Filter im `blog-listing` CMS-Element ein- oder auszuschalten, wurde hinzugefügt [#120](https://github.com/Werkstattl/OpenBlogware/pull/120)
- Mehrere Konfigurationseinstellungen wurden hinzugefügt, um die Meta-Informationen von Blogeinträgen unterhalb des Titels in der `blog`-Box anzuzeigen, die in Blog-Listings verwendet wird [#122](https://github.com/Werkstattl/OpenBlogware/pull/122)
- Ein optionaler "Weiterlesen"-Button wurde hinzugefügt und der Teaser-Textabbruch in der `blog`-Box, die in Blog-Listings verwendet wird, wurde verbessert [#123](https://github.com/Werkstattl/OpenBlogware/pull/123)
- Eine neue Konfigurationseinstellung wurde hinzugefügt, um den anonymen Autor im Storefront auszublenden [#124](https://github.com/Werkstattl/OpenBlogware/pull/124)
- Einige Übersetzungen von Administration-Snippets wurden verbessert [#118](https://github.com/Werkstattl/OpenBlogware/pull/118)
- Behoben: Der Anzeigename des Autors fällt nun konsistent auf den vollständigen Namen zurück, wenn der Anzeigename nicht gesetzt ist [#125](https://github.com/Werkstattl/OpenBlogware/pull/125)

# 5.4.0
- Breaking: Das ungenutzte `content` Feld von Blogeinträgen wurde aus der Datenbank und der Entität/Definition entfernt [#101](https://github.com/Werkstattl/OpenBlogware/pull/101)
- Breaking: Einige irreführende CMS-Element-Konfigurationen wurden umbenannt, um ihren Zweck besser widerzuspiegeln [#114](https://github.com/Werkstattl/OpenBlogware/pull/114):
  - Element `blog`: `showType` --> `showCategories`
  - Element `blog-detail`: `showCategory` --> `showCategories`
  - Element `blog-newest-listing`: `showType` --> `showCategories`
- Breaking: In Verbindung mit der oben genannten Änderung wurden einige Blöcke in der Administration umbenannt [#114](https://github.com/Werkstattl/OpenBlogware/pull/114):
  - `werkl-cms-el-config-blog.html.twig`: `werkl_cms_element_blog_config_show_type` --> `werkl_cms_element_blog_config_show_categories`
  - `werkl-cms-el-config-blog-detail.html.twig`: `werkl_cms_element_blog_detail_config_meta_show_category ` --> `werkl_cms_element_blog_detail_config_meta_show_categories`
  - `werkl-cms-el-config-blog-newest-listing.html.twig`: `werkl_cms_element_blog_newest_listing_config_show_type` --> `werkl_cms_element_blog_newest_listing_config_show_categories`
- Breaking: Das Veröffentlichungsdatum von Blogeinträgen in `cms-element-blog-detail.html.twig` wurde in den Blog-Meta-Bereich unterhalb des Blogtitels verschoben. Der alte Block `page_product_detail_review_item_info_date` wurde entfernt und ein neuer Block `werkl_blog_detail_article_meta_publish_date` hinzugefügt. [#113](https://github.com/Werkstattl/OpenBlogware/pull/113)
- Die Möglichkeit, eine benutzerdefinierte kanonische URL für Blogeinträge hinzuzufügen, wurde hinzugefügt [#116](https://github.com/Werkstattl/OpenBlogware/pull/116)
- Die Möglichkeit, zu verhindern, dass Blogeinträge von Suchmaschinen indexiert werden, und sie vom RSS-Feed auszuschließen, wurde hinzugefügt [#117](https://github.com/Werkstattl/OpenBlogware/pull/117)
- Eine neue Konfiguration für das `blog-detail` CMS-Element wurde hinzugefügt, um die Tags von Blogeinträgen im Meta-Bereich unterhalb des Blogtitels anzuzeigen [#107](https://github.com/Werkstattl/OpenBlogware/pull/107)
- Alle Checkbox-Komponenten in der Administration wurden durch Schalter-Komponenten ersetzt [#108](https://github.com/Werkstattl/OpenBlogware/pull/108)
- Das Symbol für Kategorien im Blog-Detail-Meta-Bereich wurde geändert, um besser zum Gesamtdesign zu passen [#112](https://github.com/Werkstattl/OpenBlogware/pull/112)
- Einige Übersetzungen von Administration-Snippets wurden verbessert [#115](https://github.com/Werkstattl/OpenBlogware/pull/115)
- Behoben: Die Seite mit den Einstellungen für das SEO-URL-Template kann wieder gespeichert werden, wenn das Template für Blogeinträge geändert wird und keine Blogeinträge existieren [#100](https://github.com/Werkstattl/OpenBlogware/pull/100)
- Behoben: Die anfängliche CMS-Element-Konfiguration für die Standard-Blogliste und die Blog-Detail-CMS-Seite wird nun bei der Plugin-Installation korrekt hinzugefügt [#106](https://github.com/Werkstattl/OpenBlogware/pull/106)
- Behoben: Die Tooltips im Blog-Detail-Meta-Bereich werden wieder angezeigt und der Abstand zwischen den Meta-Elementen wurde korrigiert [#109](https://github.com/Werkstattl/OpenBlogware/pull/109) [#110](https://github.com/Werkstattl/OpenBlogware/pull/110) [#111](https://github.com/Werkstattl/OpenBlogware/pull/111)

# 5.3.5

- Beim Duplizieren eines Blogbeitrags werden jetzt auch seine Tags übernommen. [#98](https://github.com/Werkstattl/OpenBlogware/pull/98)
- Die Aktion „Duplizieren“ in der Blogliste und die Aktion „Bearbeiten“ für Blog-Layouts in der Erlebniswelten-Übersicht zeigen jetzt ihre übersetzten Beschriftungen an.

# 5.3.4

- Die Blogsuche in der Storefront zeigt nur aktive, bereits veröffentlichte Beiträge an, die im aktuellen Verkaufskanal sichtbar sind. [#93](https://github.com/Werkstattl/OpenBlogware/pull/93)
- Bei der Suche nach Blogbeiträgen, Autoren und Kategorien konnte die globale Admin-Suche das PHP-Speicherlimit erreichen. Die Suche folgt diesen Verknüpfungen jetzt nur noch vom Beitrag zum Autor oder zur Kategorie. [#92](https://github.com/Werkstattl/OpenBlogware/issues/92)
- Das Plugin vereinheitlicht die IDs für die Blog-Indexierung, SEO-URL-Aktualisierungen und Cache-Invalidierung über die unterstützten Shopware-6.7-Versionen hinweg. Die automatische Twig-Prüfung verwendet jetzt ludtwig 0.15.0. [#94](https://github.com/Werkstattl/OpenBlogware/pull/94)

# 5.3.3
- Behoben: Leere Kategorie- und Tag-Auswahlen verhindern nicht mehr das Öffnen der CMS-Konfiguration für Blog-Listings und neueste Blogbeiträge
- Behoben: Änderungen an Kategorie- und Tag-Auswahlen erhalten die Feldstruktur der übersetzten CMS-Konfiguration

# 5.3.2
- Behoben: Der Speichern-Button im Blog-Editor zeigt jetzt die übersetzte Beschriftung statt des Übersetzungsschlüssels an

# 5.3.1
- Behoben: Verknüpfte Blog-CMS-Seiten werden jetzt aus allen Einstiegspunkten im Blog-Editor geöffnet; der Blog-Seitentyp wird im Layout-Assistenten ausgeblendet [#89](https://github.com/Werkstattl/OpenBlogware/issues/89) ([#90](https://github.com/Werkstattl/OpenBlogware/pull/90))
- Behoben: Falsche Berechtigungsschlüssel für die Blog-Navigation, Blog-Kategorien und Kategoriezuordnungen [#85](https://github.com/Werkstattl/OpenBlogware/issues/85)
- Behoben: Unvollständige Übersetzungen von Blogbeiträgen und Kategorien können jetzt gespeichert werden und verwenden fehlende Texte aus der Ausgangssprache [#87](https://github.com/Werkstattl/OpenBlogware/issues/87)
- Behoben: Tag-Verknüpfungen, CMS-Seitenzuordnungen und die Bereitstellung übersetzter Beitragsbilder im Datenmodell [#87](https://github.com/Werkstattl/OpenBlogware/issues/87)
- Verbessert: Kompatibilität der Blog- und CMS-Datenabfragen mit der Shopware-API

# 5.3.0
- Behoben: Falsche Kriterien-Associations [#84](https://github.com/Werkstattl/OpenBlogware/pull/84)
- Behoben: Mehrere Fehler [#82](https://github.com/Werkstattl/OpenBlogware/pull/82)

# 5.2.1
- Behoben: Listing Aktionen funktionieren nicht mit älteren Shopware Versionen [#80](https://github.com/Werkstattl/OpenBlogware/pull/80)
- Behoben: Übersetzungen von Blogbeiträgen werden jetzt korrekt dupliziert, wenn ein Beitrag kopiert wird [#81](https://github.com/Werkstattl/OpenBlogware/pull/81)

# 5.2.0
- Feature hinzugefügt: Blogbeiträge können jetzt kopiert werden [#21](https://github.com/Werkstattl/OpenBlogware/issues/21)
- Feature hinzugefügt: Blogbeiträge können jetzt im Blog-Listing der Administration gesucht werden [#43](https://github.com/Werkstattl/OpenBlogware/issues/43)
- Blog Konfigurations-Sidebar optimiert [#71](https://github.com/Werkstattl/OpenBlogware/pull/71)
- Behoben: Hinzufügen von Blogs erzeugt viele Erlebniswelten [#38](https://github.com/Werkstattl/OpenBlogware/issues/38)
- Behoben: Falsche Blog-URLs in Verkaufskanal-spezifischen Sitemaps [#68](https://github.com/Werkstattl/OpenBlogware/issues/68)
- Behoben: Doppelte SEO URL Template Erstellung bei Installation und fehlende Entfernung einer Tabelle bei Deinstallation des Plugins [#78](https://github.com/Werkstattl/OpenBlogware/pull/78)

# 5.1.3
- Behoben: Inaktive Blog-Posts gaben HTTP 200 statt 404 zurück [#62](https://github.com/Werkstattl/OpenBlogware/issues/62)

# 5.1.2
- SEO URL Template mit /blog/ Prefix behoben um bestehende URLs zu erhalten [#61](https://github.com/Werkstattl/OpenBlogware/pull/61)
- Benutzerdefinierte Landingpages wieder funktionsfähig gemacht (ungültiges _httpCache Default entfernt)

# 5.1.1
- Fehler beim erneuten Speichern des Blog-Detail-Layouts behoben [#46](https://github.com/Werkstattl/OpenBlogware/issues/46)

# 5.1.0
- Blog-Eintrags-Slug für SEO-Optimierung bearbeitbar gemacht in [#30](https://github.com/Werkstattl/OpenBlogware/issues/30)

# 5.0.2
- Kompatibilität mit Shopware 6.7.5.0

# 5.0.1
- Fehler beim Speichern der SEO URL Templates behoben [#42](https://github.com/Werkstattl/OpenBlogware/pull/42)

# 5.0.0
- Kompatibilität mit Shopware 6.7
- BlogEntries Entitäten zu BlogEntry umbenannt

# 4.4.3
- Mögliche Lösung für MySQL 8.4 Fremdschlüssel [#19](https://github.com/Werkstattl/OpenBlogware/issues/19)

# 4.4.2
- Fehler im CMS-Listing-Bereich der Administration behoben [#16](https://github.com/Werkstattl/OpenBlogware/issues/16)
- Entwicklung unterstützen Button hinzugefügt

# 4.4.1
- Vorarbeiten zur Behebung des Fehlers im CMS-Listing-Bereich der Administration [#16](https://github.com/Werkstattl/OpenBlogware/issues/16)

# 4.4.0
- Listing-CMS-Element im Backend mit Tag-Multi-Auswahl erweitern [#4](https://github.com/Werkstattl/OpenBlogware/issues/4)
- Mögliche Lösung für MySQL 8.4 Fremdschlüssel [#19](https://github.com/Werkstattl/OpenBlogware/issues/19)
- JS-Fehler im Search-Popup [#31](https://github.com/Werkstattl/OpenBlogware/issues/31)
- Teaser nur anzeigen, wenn gefüllt [#32](https://github.com/Werkstattl/OpenBlogware/issues/32)
- Fehler bei übersetzbaren Teaser-Bildern in der Administration behoben von @lacknere [#27](https://github.com/Werkstattl/OpenBlogware/pull/27)

# 4.3.0
- Administration Optimierungen von @lacknere in [#25](https://github.com/Werkstattl/OpenBlogware/pull/25)
- Fehler im Frontend, wenn kein Teaser-Bild gesetzt ist behoben [#26](https://github.com/Werkstattl/OpenBlogware/issues/26)

# 4.2.2
- Fehler bei Kategorien-Indexierung behoben [#22](https://github.com/Werkstattl/OpenBlogware/pull/22)
- Übersetzbare Teaser Bilder [#24](https://github.com/Werkstattl/OpenBlogware/pull/24)

# 4.2.1
- Option für volle Breite für Blog-Details CMS-Element hinzugefügt

# 4.2.0
- Tags hinzugefügt [5](https://github.com/Werkstattl/OpenBlogware/issues/5)

# 4.1.4
- Fehler bei Author für Meta-Daten behoben [9](https://github.com/Werkstattl/OpenBlogware/issues/9)

# 4.1.3
- Fehler bei gemischten Suchergebnissen behoben [12](https://github.com/Werkstattl/OpenBlogware/issues/12)

# 4.1.2
- Blog URL Vorschau-Link zu CMS sidebar hinzgefügt [14](https://github.com/Werkstattl/OpenBlogware/issues/14)

# 4.1.1
- Kategorie-ID-Klassen bei Listings hinzugefügt [10](https://github.com/Werkstattl/OpenBlogware/issues/10)

# 4.1.0
- Shopware 6.6.7.0 Kompatibilität
- Achtung: Diese Version ist nicht kompatibel mit Shopware Versionen vor 6.6.7
- Fehlende CMS-Blöcke behoben [12](https://github.com/Werkstattl/OpenBlogware/issues/12)

# 4.0.2
- Fehler beim deinstallieren des Plugins behoben.

# 4.0.1
- Kategorien-CMS-Element hinzugefügt.
- Rss Feed Fehler behoben. [#7](https://github.com/Werkstattl/OpenBlogware/issues/7)

# 4.0.0
- Breaking: Plugin interne Namensänderung von Sas\\BlogModule\\SasBlogModule zu Werkl\\OpenBlogware\\WerklOpenBlogware
- Alle Inhalte müssen vollständig neu erstellt werden. Beziehen Sie sich auf [#8](https://github.com/Werkstattl/OpenBlogware/issues/8) für die SQL-Befehle, die für eine einmalige Migration erforderlich sind.

# 3.0.4
- Überspringe-Artikel-Funktionalität für das neueste Blog-Artikel-Element

# 3.0.3
- Änderung des Git-Tag-Formats, sodass das Plugin über Composer installiert werden kann

# 3.0.2
- Umbenennung in OpenBlogware

# 3.0.1
- Kategoriererstellung behoben [#3](https://github.com/Werkstattl/OpenBlogware/pull/3)

# 3.0.0
- Kompatibilität mit Shopware 6.6 [#2](https://github.com/Werkstattl/OpenBlogware/pull/2)

# 2.10.0
- Überprüfte die Liste der Blog-IDs, bevor der Cache ungültig gemacht wurde.

# 2.0.9
- Setzen Sie die Begrüßung des Blog-Autors als nullable, um die Kompatibilität mit Shopware 6.5 zu gewährleisten und Fehler bei einem Upgrade von Shopware 6.4 auf 6.5 zu verhindern.
- Leeren Sie den Cache, wenn ein Blog-Eintrag bearbeitet wird.

# 2.0.8
- Gelöst für das Problem [#206](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/206)

# 2.0.7
- Gelöst für das Problem [#201](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/201)

# 2.0.6
- Gelöst für das Problem [#201](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/201)
- Gelöst für das Problem [#200](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/200)
- Gelöst für das Problem [#199](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/199)
- Gelöst für das Problem [#195](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/195)

# 2.0.5
- Ein Fehler wurde behoben, der dazu führte, dass der Blog-Inhalt im Storefront dupliziert wurde.

# 2.0.4
- Das Sidebar-Snippet wurde aktualisiert, um mit der neuen Struktur der Schnipsel von Shopware 6.5 kompatibel zu sein.

# 2.0.3
- Fehler behoben, dass die SEO-URL-Vorlage nach dem Entfernen des Plugins nicht gespeichert werden kann, ohne das Kontrollkästchen `Remove all app data permanently` zu aktivieren

# 2.0.2
- Fixed composer version

# 2.0.1
- Fixed `Replace` im CMS-Designer nicht angezeigt wurde

# 2.0.0
-  Feature hinzugefügt: Blog Artikel können nun mittels CMS Designer gestaltet werden

# 1.5.15

- Fixed `Serialization of 'Closure' is not allowed` während der Komprimierung von Cache-Daten in den Klassen `CachedBlogController`, `CachedBlogRssController` und `CachedBlogSearchController`.
- Entfernen der nicht existierenden Funktion `onUpdateCacheCategory` in der Klasse `BlogCacheInvalidSubscriber`.
- Fallback `meta title` und `meta description` auf die Hauptsprache, wenn keine Übersetzung gefunden wird.

# 1.5.14

- Entfernen des feature flags FEATURE_SAS_BLOG_V2
- Entfernen des gesamten Codes im Zusammenhang mit FEATURE_SAS_BLOG_V2

# 1.5.12

- Bug behoben, dass wenn man das SEO Template ändert - die Änderungen erst greifen, nachdem man einen Blog Artikel erneut gespeichert hat
- Fixed BlogSubscriber um nach Autoren & Kategorien um Listing zu suchen
- Problem behoben, dass den Autor & Kategorie nicht im Blog Beitrag anzeigt.
- Der Cache des Blog Artikels wird gelöscht, sobald dieser aktualisiert oder gelöscht wird.

# 1.5.11

- Ein Bug innerhalb der SEO Templates wurde gefixed.

# 1.5.10

- Fix zum Erstellen neuer SEO-URLs für neue Vertriebskanäle [#75](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/75/files)
- Ein Feature-Flag wurde hinzugefügt: FEATURE_SAS_BLOG_V2

# 1.5.9

- Beheben der vorgegebenen Thumbnail-Größen [#110](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/110/files)
- Newest blog items [#108](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/108/files)
- Fix Block is overwritten instead of added [#116](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/pull/116/files)
- Beheben Sie das Problem mit der Sitemap:generate [#75](https://github.com/ChristopherDosin/Shopware-6-Blog-Plugin/issues/75/files)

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
- Centered blog detail post with `col-md-8 offset-md-2`\_

# 1.2.13

- Added category slug in seo url template

# 1.2.12

- fixed single select element if it's `null`

# 1.2.11

- Der Autor kann im Listing durch die Plugin Konfiguration aktiviert oder deaktiviert werden
- Twig Block `sas_blog_card_footer` und `sas_blog_card_footer_author` hinzugefügt
- Styling Fehler bei leeren Placeholder Autor Image behoben

# 1.2.10

- Storefront lokales datum fix
- Autor in der Storefront hinzugefügt
- Generelle Überarbeitung des Stylings im Listing

# 1.2.9

- Teaser Thumbnail Größe angepasst

# 1.2.8

- Strukturierte Daten Autor Fehler behoben
- read more title der Beitrags ersetzt durch title

# 1.2.7

- Fehler behoben, welcher auftrat, wenn man das Blog listing + Blog detail Element auf derselben CMS Seite hat
- Überflüssigen Twig Filter entfernt
- Single Select Data Resolver verschoben

# 1.2.6

- Single Select blog CMS Element & Block verbessert

#1.2.5

- Datumsausgabe im Blog Box Template angepasst

# 1.2.4

- Es können nun auch Kategorien in einer non-system Sprache (Default Sprache welche während der Installation angegeben wird) übersetzt werden

# 1.2.3

- Es wird nun dir Systemsprache beim erstellen eines Artikels geprüft, welches zuvor zu Fehlern führte,
  da Einträge immer zuerst in der Systemsprache angelegt werden müssen.

# 1.2.2

- Fehler der Übersetzung der Kategorie im Twig Template behoben

# 1.2.1

- editor.js entfernt
- fehlende Beschreibung Übersetzung hinzugefügt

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

- Erster Release im Store
