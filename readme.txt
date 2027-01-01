=== The Injil ===
Tags: blog, one-column, custom-colors, editor-style, full-site-editing, block-patterns, translation-ready
Requires at least: 6.6
Tested up to: 6.8
Requires PHP: 8.4
Stable tag: 3.71.1
Template: twentytwentyfive
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Custom child theme of Twenty Twenty-Five built for one site: The Rightly-Guided Injīl at injil.help. It carries that site's pages, content, fonts and licences, and is not intended for use on any other site.

== Description ==
The Injil is the block theme of The Rightly-Guided Injīl. It answers the Islamic Dilemma with the Qur'an as the measure (5:48) and sets The Gospel According to Islam like a printed Bible.

It writes the site's 188 pages and the Journal on activation, prints one JSON-LD graph per page, and carries its own fonts, ornament layer, share row, contextual links and hardening. The theme's own settings live under Appearance > Theme Options; the site title is set under Settings > General and the page text in the editor.

The theme makes no remote calls from the reader's browser by default. See Privacy below.

== Installation ==
1. Install and keep Twenty Twenty-Five (the parent). Do not delete it.
2. Upload this folder to wp-content/themes/injil-help/ and activate "The Injil". Set Settings > General > Site Title to "The Rightly-Guided Injīl" (the header and footer read it from there).
3. (Automatic) On activation the theme sets pretty permalinks and starts writing the 188 pages listed under Theme Options > Content. It writes them about 20 seconds at a time, on activation and then on each admin screen load, and a notice at the top of the admin shows the progress. Click through a few admin screens until the notice says the pages are done; the site is then complete for visitors. Manuscript images are copied into the Media Library on the same admin loads, six at a time, and a plate shows once its copy is there, so a few appear a little later.
4. Optional: create categories for the parts (The Five Gospels, Paul of Tarsus, Jesus in the Qur'an, The Gospel According to Islam, Resources) if you intend to publish posts.
5. To install by FTP instead of the uploader, turn on hidden files in your FTP program first (in FileZilla: Server > Force showing hidden files), so the theme's .htaccess goes up with the rest, then upload the folder and activate the theme as in step 2.
6. To rebuild a page by hand: the section pages (/gospels/, /paul/, /quran/, /gospel-according-to-islam/, /resources/, /answers/) use the "Section index" template with their "Section index: ..." pattern (or "FAQs page"); /method/ is the "Criterion statement" pattern, /corrections/ the "Corrections log", /islamic-dilemma/ the pillar-page pattern; every other page is built from inc/data/ and is restored from Theme Options > Content.

== Updating ==
Git Updater offers each new release from the theme header. To update by hand, upload the new zip under Appearance > Themes > Add New > Upload Theme and choose "Replace active with uploaded". Then open any admin screen as an administrator: the theme rewrites the pages whose text changed, keeps the pages you edited, and brings its error pages and .htaccess sections up to date.

By FTP:
1. Turn on hidden files in your FTP program, so the .htaccess file goes up.
2. Upload the new folder next to the old one under a temporary name, such as wp-content/themes/injil-help-new. Send its .htaccess file first, the one at the top of the folder. On Apache it closes the theme's private files to visitors while the rest arrives. On Nginx, which ignores it, add the theme rule from README.md before the first FTP update. Wait until every file has arrived.
3. Rename the old folder (injil-help-old, say) and, straight after, give the new folder the old folder's exact name. Between the two renames the site has no theme folder and its pages may fail for that moment, so do them one after the other and keep the admin closed until both are done.
4. Open any admin screen as an administrator, check the site, then delete the old folder.

If you upload straight over the live folder and the copy stops halfway, leaving one of the theme's PHP files missing or broken, visitors see a short "Back shortly" page with a 503 status instead of an error. Upload the rest and the site returns. That page comes from functions.php, so it cannot help while functions.php itself is missing or half written, or in the moment between the two renames above. It checks the PHP files only: a missing stylesheet, font or data file, or a PHP file cut short at a point where it still reads as valid code, slips past it.

Never upload WordPress itself to the live folder without its wp-config.php. In that state WordPress opens its installer to anyone, and the first visitor can connect the site to his own database. Upload wp-config.php first, or unpack WordPress in a folder the web server does not serve. UPGRADING.md has the installer lock to add to .htaccess once the site is installed.

== Starter content ==
The theme ships its own pages and creates them on activation (inc/starter-content-pages.php), 188 in all: the pillar page /islamic-dilemma/, its answer to the argument's secular form (/islamic-dilemma/secular-form/) and its answer to Pfander's Balance of Truth, the source of the Christian polemic (/islamic-dilemma/balance-of-truth/), What is the Injīl? (/islamic-dilemma/what-is-injil/) and the Torah in Islam (/islamic-dilemma/torah-in-islam/), Why Islam? (/why-islam/) and Who you are as a servant of God (/servant-of-god/), /method/, /corrections/, /answers/, the five section pages and their entries (the four gospels, the Gospel of Thomas with its full text in two translations, its set-aside sayings and the sayings-order test, the Gospel of Barnabas, the synoptic problem, the five discrepancy tables; seven Paul of Tarsus pages, among them Leave the gospel of Paul of Tarsus; six Qur'an pages and the full compilation of passages at /quran/passages/; the 92 pages of the classical commentaries under /quran/commentaries/; the Introduction and 27 sections of The Gospel According to Islam and how it was composed; timeline, glossary, source library, the manuscripts of the extracanonical gospels, the borrowing charge, objections and the replies to named articles), the bonus epistle, the Journal page (/journal/), plus About, Terms, Privacy, Contact, Credits and Sitemap. Appearance > Theme Options > Content lists every page and creates any that are missing (for example after you delete one). Pages are published; edit them in the block editor. The articles are concise and sourced, and every page is complete when it is created: there is no placeholder text anywhere in the theme. On the first activation the theme also bins WordPress's own sample post, sample page and sample comment (if they were never edited) and replaces the "Just another WordPress site" tagline, so a new install is ready for visitors as it stands. After a theme update, every starter page whose text changed in the new version is rewritten from the theme (once per version, on the first admin screen load), except pages you have edited since the theme wrote them: each page the theme writes carries a hash of its content, an edited page no longer matches, and it is kept and marked "edited, kept on update" on the Content tab. Pages whose text did not change are left alone, and no revision is kept for the rewrite. Theme Options > Content has an "Update all pages from the theme" button that rewrites every page on demand, edited ones included, behind a confirmation.

The Journal at /journal/ lists the site's posts, newest first; each post lives at /journal/<slug>/. The theme ships 8 of them in inc/data/posts.json, each with a fixed date. On the first admin screen load after activation or an update it writes them: a post whose date has passed is published with that date, and one whose date is still to come is scheduled and goes live on the day (WP-Cron must run on the host). Running it again writes nothing, and a post you edit or bin is kept.

== Content data ==
Everything a visitor reads is kept as data, not code: the articles, the gospel, the Qur'anic passages, the commentaries and the list of pages are JSON files in inc/data/, and so are the page layouts with their copy, kept as JSON block patterns in inc/data/patterns/, with the front-page sections and the small building blocks for the editor. Nothing a visitor reads comes from an .html, .txt or PHP file. That is why text can be corrected, translated or reviewed without touching PHP, and why the site can be rebuilt from the theme alone. The folder holds:
* The starter pages, one file per part of the site (the pillar page and the measure, the gospels, Paul of Tarsus, the Qur'an, the gospel, the bonus chapter, resources, and the site's own pages).
* The Narrative of Jesus, Son of Mary (six chapters, 27 sections, 237 notes), the section titles, the section URL slugs and the Introduction.
* The Qur'anic passages on Jesus: 13 surahs, 45 passages, 145 verses, with their headings and footnotes.
* The Gospel of Thomas sections and the early Christian witnesses to the substitution, woven into the gospel where they belong.
* The classical commentaries on the verses about Jesus, Mary, Zachariah and John: al-Tabari, al-Baghawi, al-Qurtubi, Ibn Kathir, Tanwir al-Miqbas, al-Jalalayn, al-Durr al-Manthur and al-Sa'di, translated in full (about 315,000 words).
The page bodies use a small plain-text markup (headings, lists with colour marks, quotations, claim labels, footnotes, FAQ entries and folded blocks); README.md documents it for anyone editing the files.
== Structure ==
Modelled on apostleofdoom.org: a title-page hero; each part of the study as a block with a gloss (Greek for New Testament parts, Arabic for Qur'anic parts, each with its verse), an intro, a "Read first" link and numbered entries; a band of FAQs with "Full evidence" links; a footer of study, reference and method links.

== Features ==
* Patterns (Appearance > Editor, category "injil.help"): the front-page sections and FAQ band, the parts grid, the pillar page, the measure, the five section indexes and the FAQs page, how this gospel was composed, the corrections log, the five discrepancy tables, the manuscripts table, the sayings-order test, the Qur'an verse index, and the building blocks (answer capsule, claim labels, gospel verse, objection and reply, FAQ item). Insert any of them on a new page.
* Block styles in the editor's Styles panel: ornament separator; claim labels (Scholarly consensus, Minority view, Islamic position); source labels (Qur'an, NT-attested, Editorial); answer capsule; gospel verse; objection and reply; criterion box; discrepancy table; FAQ item (which also feeds the page's FAQ rich result).
* Page templates: "Section index" for index pages and "Wide page (tables)" for pages with wide comparison tables.
* The Gospel According to Islam set like a printed Bible: a running head, the section numeral, an argument line, numbered verses, the Qur'an's own verse numbers in green, two columns on wide screens, and the notes at the foot of the text in small type. Choose two columns, one column or plain paragraphs under Theme Options > Content > Gospel text layout. The verse breaks are markers in the data and renumber themselves when the text is edited.
* Structured data for search engines on every page, switched off automatically when Yoast or SEOPress is active and added to Rank Math's own when Rank Math is active.
* Contextual links in the text: the first mention of a phrase the shared map knows (inc/data/network-links.json) links to the inner page that treats it, on this site or another. Set under Theme Options > Contextual links.
* A share row under posts and pages: X, Facebook, WhatsApp, Telegram, Reddit, LinkedIn, Bluesky, Threads, Pinterest and LINE, with Copy link and, where the browser allows, a button that opens the device's share sheet. Choose the networks and the label under Theme Options > Sharing.
* The Journal: the site's one blog, standard posts at /journal/<slug>/, seeded from inc/data/posts.json. Each post shows its summary, the reading time, the updated date, "In short" when it has key points (the Key points box on the edit screen), a list of its sections, a FAQ when it has questions, and its Sources and Notes together at the end.
* Hardening under Theme Options > Security: XML-RPC off, application passwords blocked, REST writes only from a browser session, a gambling-spam gate, 410 Gone for removed spam, a spam scan and reports.
* Manuscript plates copied into the Media Library a few at a time, so readers are served local files. Remote plates are opt-in.
* A settings screen of cards and tabs, usable by keyboard and on a phone.
* Abstract box, citations and end mark: the [abstract] shortcode and block, a Cite this page box in twenty styles with copy and downloads (BibTeX, RIS, EndNote, CSL-JSON, CFF, Dublin Core), Google Scholar tags, and a fuller end mark with a picture, three placements, per-page switch, shortcode and block. All three are the owner's plugins, built in.
* Bible references: a cited verse such as John 3:16 links to that verse in the reader at thebible.exposed. The link opens the reader; no text is copied.
* Profile icons in the footer, from the addresses set under Theme Options > Sharing > Profile links, and through the [injil_help_social] shortcode or the Profile links pattern. The icons take the colour of the text around them.
* Justified text for the text of pages and posts, hyphenated, with a switch for phones; set under Theme Options > Reading.
* A page of the 44 Arabic dictionaries the website consults (/resources/dictionaries/), and the [auto_toc] contents list.
* A reading progress bar on single posts and pages, set under Theme Options > Reading.
* Margin notes: on a screen 1100 pixels wide or more, each footnote stands in the right margin beside the paragraph that cites it. Phones, print and screen readers keep the list under "Notes". Set under Theme Options > Reading.
* Section navigation: on the 27 sections of The Gospel According to Islam, the sections of the same chapter are listed beside the text, the current one marked. Set under Theme Options > Reading.
* A reading comfort button ("Aa") on posts and pages: the reader picks a text size and a line spacing for the body text. The choice stays in that reader's browser. Set under Theme Options > Reading.
* A read more gate for long posts, set under Theme Options > Reading.
* Unlisted posts and pages: open at their address, missing from every listing, feed, search and sitemap, and marked noindex. Tick Unlist in the editor sidebar or in Quick Edit.
* Search results at /search/term/, with the base set under Settings > Permalinks.
== Fonts ==
Bundled in assets/fonts and declared in theme.json, so every face is available in the editor's font picker. Roles:
* Sabon Next LT: body text. EB Garamond: headings. Kagnue: site title, the titles of the section index pages and home sections, the large numerals and the cover title. Evangelion CPA: labels, kickers, navigation.
* SBL Greek, SBL Hebrew, SBL BibLit: biblical languages and transliteration (also applied by lang="grc", lang="he").
* KFGQPC Hafs Uthmanic (the King Fahd Complex face): reserved strictly for Qur'anic text; every Qur'anic gloss in the header, footer and section heads uses it. Its licence allows use, copying and distribution free of charge and forbids any modification; the owner chose on 2026-10-26 to serve a WOFF2 conversion of it nonetheless (lossless for glyphs and OpenType layout, digital signature dropped). Never subset it. The licence is beside it in assets/fonts. Do not use it for anything that is not the Qur'an. Noto Naskh Arabic: hadith. Amiri: all other Arabic. Dubidam Arabic, Arslan Wessam: Arabic display.
* UnifrakturCook Bold (SIL Open Font License): the Blackletter drop cap, loaded only when that choice is on.
* Estrangelo Edessa: Syriac. Noto Sans Cuneiform: cuneiform. Special Elite: the corrections log. Ferments, Angel: available, unused by default.
The class names and language codes that select each face are listed in README.md.

Licensing: Sabon Next LT (Linotype) and Kagnue (Youthlabs Studio) are commercial faces licensed to the site owner; a new site must hold its own licences for them. Angel is freeware and asks for its README to be kept with the font (assets/fonts/Angel-README.txt). The rest are OFL or free for use; keep their licence files. Every face, with its licence and source, is listed under Copyright and licences below.

== SEO: "the Islamic Dilemma" ==
* The pillar page is /islamic-dilemma/, created for you. Its excerpt is its meta description: keyword first, under 160 characters.
* The theme sets the home title to "The Islamic Dilemma, answered | <site name>" and the pillar title to "The Islamic Dilemma, answered: Qur’an 5:47 and the Injīl", and writes the meta description and social-preview tags for every page. Change the titles and description under Theme Options > SEO. If Yoast, Rank Math or SEOPress is active, the theme steps back and you set the same values in the plugin.
* Structured data: every page carries the markup Google documents for sites like this (the organisation and author, the site search, the page type, breadcrumbs, article details, the gospel as a book, the licence of every manuscript image, and the FAQs). Fill in the author name, profile links and logo under Theme Options > SEO.
* FAQs: every main page carries six questions and answers written the way people search; the front page carries six and the FAQs page twelve. Each feeds that page's FAQ rich result.
* The keyword appears in the home kicker and lede, the home dilemma section, the first nav item, the first two FAQs and the footer. Link to /islamic-dilemma/ from every new article that touches Qur'an 5:47, taḥrīf or the identity of the Injīl, with varied anchor text.
* The default social image can be replaced under Theme Options > SEO.
== Images ==
Manuscript images come from Wikimedia Commons, five photographs from Pexels and twelve from Pixabay (manuscripts, scrolls, tablets and inscriptions), each with its credit and a link to its source page in the caption. The Commons images are public domain or CC0, except the Kairouan Qur'an photograph (Richard Mortel, CC BY 2.0). The Pexels photographs are under the Pexels License and the Pixabay photographs under the Pixabay Content License. Each caption names the photographer and the licence, and every credit must stay. Every image carries a descriptive alt attribute (what it is, its date and holding institution) and a short title; keep that pattern for new images, and write alt text for the subject, not for decoration. WordPress adds lazy loading itself. The default Open Graph image is a bundled copy of the Birmingham Qur'an manuscript (assets/images/og-default.jpg, public domain, 1280 × 833); replace it under Theme Options > SEO. To host the manuscript images yourself, download from the linked Commons page into the Media Library and swap the URL. From 3.20.0 readers are served the Media Library copy only, and a plate without one is hidden, unless Theme Options > Content allows remote plates; with that switch on, readers' browsers contact upload.wikimedia.org and images.pexels.com, and the privacy policy should say so. Thirty-five article pages also carry a plate listed in inc/data/images.json, and the same image becomes the page's featured image once the host has fetched it (six pages per admin screen load; a failed fetch is retried after a day). To change a page's image, edit its entry: the Commons file name without "File:", the alt text, the caption and the credit. Use only public-domain or CC0 files from Commons, or Pexels photographs credited as "Photo: name, Pexels License" with source, url and page set; check that the file exists.

== Branding ==
* Brandmark: assets/brandmark.svg (an open codex with rays of light, Qur'an 5:46). It appears as the link before the site title in the header and at the top of the footer's first column (class ih-mark; the footer adds ih-mark-foot).
* Favicon: if no Site Icon is set under Settings > General > Site Icon (or in the Site Editor), the theme uses its own icons, all drawn from the brandmark: an SVG icon, a 32px icon, a home screen icon, favicon.ico and a web app manifest, on the site, the log-in screen and the admin. Browsers that ask for /favicon.ico get the icon too. A Site Icon takes precedence unless Theme Options > Branding is set to force the brandmark or to use a custom favicon URL.

== Usage ==
Appearance > Theme Options holds every setting, in nine tabs. Each tab opens with a short note on how to use it. Click a tab, or move between tabs with the arrow keys, Home and End; nothing reloads until you press Save Changes. Switches turn a feature on or off, cards choose one style of several, and sliders show their number as they move.
* Colours: nine palette overrides in a grid of colour pickers; an empty field keeps the default.
* Branding: content width, ornament (Rich, Subtle, Off) and parallax depth as cards; the reveal animation, the footer brandmark and the forced brandmark favicon as switches; a custom favicon URL; the log-in screen design and a note above its form.
* Sharing: the share row on or off, on posts and on pages; one switch per network, in the order shown; the label of the row; the profile links (41 networks) and whether their icons show in the footer.
* Reading: justified text (on or off, every page or Journal posts only, hyphenation, phones ragged, selectors to leave alone), then the drop cap (pointed arch, plain letter, blackletter or none), the end mark and its symbol, footnote tooltips, the read more gate for long posts (post types, phones or every screen, height, fewest words, button text, colour scheme, exclusions), and the reading progress bar with the post types that show it, its place (top or bottom), height and colours.
* Contextual links: Bible references on or off (a cited verse links to thebible.exposed); links to this site and to other sites, each with a slider for the most on one page (4 and 3 by default); more phrases, one per line as phrase | address; pages that get no links.
* Academic: the abstract box (eight looks, corner radius, hover lift, JSON-LD and its type, five optional colours) and the citations (the box under each article, where it goes, the style shown first, which of the twenty styles are offered, downloads, the author name, "et al.", pages without the box, Google Scholar tags, an ORCID iD).
* SEO: the theme's SEO output (Automatic, Always on, Always off) as cards; home title and description; pillar page title; default social image URL; language versions (hreflang); author name and URL, profile links (sameAs) and organisation logo for the structured data.
* Security (administrators): the five hardening switches, the hidden log-in address, then the spam scan, the clean-up buttons and the reports.
* Content: the gospel layout as cards; the switch for remote plates; an optional Pexels API key; every starter page with its status, and the buttons that create missing pages or rewrite all of them.
Below the tabs, the Error pages section shows the pages WordPress uses when it cannot build a page, installs them, and gives the lines for .htaccess.
The screen's own colours follow the Colours tab. Its stylesheet and script load on that screen only.

== Ornament ==
Icons, pattern, banners and motion are a separate decorative layer, drawn so that every decoration takes its colour from the palette and follows Theme Options > Colours.
* A star lattice behind the page, a colour wash and pattern on the front-page hero, a tinted banner with a watermark icon on each section page (book for the gospels, quill for Paul of Tarsus, star for the Qur'an, lamp for The Gospel According to Islam), a flourish under each section title.
* Entry cards carry a section icon, lift on hover and show an arrow; headings carry a small star; saying badges carry an icon; manuscript images are matted and framed; the footer carries the pattern.
* Theme Options > Branding > Ornament: Rich, Subtle (fainter pattern) or Off; a switch for the reveal animation; and Parallax depth: Strong (default), Gentle or Off. As the page scrolls the lattice, the hero's layers, the section banners, the manuscript plates, the card grids and the footer pattern move at different speeds. Visitors who have asked their device for reduced motion get none of it.
== Customising colours ==
The nine colours of the site can be changed without code under Appearance > Theme Options > Colours; every pattern, badge, icon and banner follows, on the site and in the editor. The defaults: Parchment (page), Ink (text), Qur'anic green, Rubric red, Gold, Lapis, Vellum and Rule (panels and lines) and a muted grey. Leave a field empty to keep the default. The same colours can be edited in Appearance > Editor > Styles > Colors; README.md names the tokens for developers.
== Documentation ==
This file is the user-facing manual that WordPress and Git Updater read. The repository also carries README.md (the technical reference for theme developers, web developers and hosts: architecture, data, hooks, server requirements, workflow), SSOT.md (the single source of truth: every fixed fact about the theme, its slugs, data files, options, tokens and rules), CHANGELOG.md (the full version history; the Changelog section below mirrors it) and UPGRADING.md (the roadmap: improvements, features and content to add, the work that would make the theme fool-proof, and notes on updating an existing site).

== Releasing ==
Bump Version in style.css and INJIL_HELP_VERSION in functions.php together, add the entry to CHANGELOG.md and to the Changelog section here, note anything an existing site must know under "Updating an existing site" in UPGRADING.md, merge to main, and tag the commit with the same number (for example v3.4.0). Git Updater reads the header (GitHub Theme URI, Primary Branch: main) and offers the update.

== Frequently Asked Questions ==
= How do I add a contents list to a page? =
Type [auto_toc] in a Shortcode block where the list should go. The list links to the page's level-two and level-three headings, and gives a heading an address if it has none. To have a list on every long page, switch on the option in Theme Options > Branding.

= How do I hide the log-in address? =
Theme Options > Security > Hidden log-in address. Type a word such as enter and save. The form then opens at that address, and /wp-login.php and /wp-admin/ answer with the 404 page for anyone not logged in. Write the address down. If it is lost, add define( 'INJIL_HELP_HIDE_LOGIN_OFF', true ); to wp-config.php and the usual address works again.

= How do I give a page a version in another language? =
Open the page in the editor and fill in the box "Language versions": one line per version, language code, a bar, then the full address, for example ms | https://example.org/ms/page/. The theme prints the hreflang links in the head. The same list must appear on each version, pointing back.

= How do I switch off justified text? =
Theme Options > Reading > Justified text. Switch it off, limit it to Journal posts, turn hyphenation off, or keep phones ragged. Add the class no-justify to a paragraph to skip it. If the Auto Justify Content plugin is active, deactivate it, since the theme now does the same job.

= What is the Pexels API key for? =
It is optional. The theme includes a small client for the Pexels API, and the key lets code that uses it search for photos. Get a key at pexels.com/api and enter it under Theme Options > Content, or define INJIL_HELP_PEXELS_KEY in wp-config.php. A key entered in the settings is stored in your database, and a key in wp-config.php is read from that file; neither is in the theme files.

= Why are some manuscript plates missing on a new site? =
Remote plates are off by default. The theme copies each plate from Wikimedia Commons, Pexels or Pixabay into the Media Library, six files per admin screen load, and shows a plate once its copy is there. Load a few admin screens, or switch on Theme Options > Content > Load plates from Wikimedia Commons and Pexels.

= Can I use the theme on another site? =
It is built for injil.help. Sabon Next LT and Kagnue are commercial fonts licensed to this site, so another site needs its own licences for them.

= Will an update overwrite my edits to a page? =
No page you edited is rewritten on update. Only "Update all pages from the theme" on the Content tab rewrites edited pages, and it asks first.

= Which plugins does it work with? =
Rank Math, Yoast and SEOPress. With Rank Math the theme adds its nodes to the plugin's graph; with Yoast or SEOPress it leaves the head to the plugin.

You do not need Unlist Posts & Pages, Reading Progress Bar or Pretty Search Permalinks: the theme does what each of them does. If one of them is active anyway, the theme turns its own version off.

= Why did the theme delete .git, tests and the notes from its folder? =
They are development files, and a web server can hand them to anyone who asks. On a live site the theme removes them on the next admin screen opened by someone who can update themes, and until then Apache refuses them through the theme's .htaccess; Nginx does so only if the host has added the rule in README.md, so on Nginx open an admin screen straight after an upload. A site you deploy with git pull keeps them with define( 'INJIL_HELP_KEEP_DEV_FILES', true ); in wp-config.php.

= A tool I use stopped publishing after an update. =
The Security tab turns off XML-RPC, application passwords and REST changes from outside a logged-in browser, because spam tools use them. Switch off the one your tool needs. Every login sent through XML-RPC, with a password or any other credential, is refused while either the XML-RPC switch or the REST switch is on (the REST switch also guards XML-RPC logins, by design), so a tool that logs in to XML-RPC needs both off. A tool that writes through the REST API with an application password needs both the REST switch and the application-password switch off; one that uses a logged-in browser session needs neither. XML-RPC stays on by itself while Jetpack is active. In an emergency, define( 'INJIL_HELP_SECURITY_LOCK', false ); in wp-config.php lifts all three locks. That works in PHP at once; on Apache the xmlrpc.php block in .htaccess may stay until the theme next checks it from an admin page, so to let XML-RPC through at once, also delete the lines between # BEGIN Block xmlrpc.php and # END Block xmlrpc.php in the site's .htaccess.

= What are the error pages? =
WordPress shows a plain screen when it is updating, when PHP fails or when the database is down. The theme writes its own pages for those three, and for the errors the web server answers itself (403, 500, 502, 503 and 504). The Error pages section at the foot of Theme Options shows their state and gives the lines for .htaccess.

= My site is in a subfolder. Where does the browser icon go? =

Browsers ask for /favicon.ico at the top of the domain, such as example.com/favicon.ico, even when the site lives in example.com/blog/. WordPress never sees that request, so put a copy of the theme's favicon.ico in the domain root folder. The icon tags in each page cover the pages either way. If you have set a Site Icon, put that icon there as favicon.ico instead.

== Privacy ==
The theme sets no cookies and loads no scripts, fonts or styles from another server. All fonts are bundled.
* Plugins can add their own. The privacy policy page that ships with the theme names Google Analytics and Google AdSense, which injil.help loads through Site Kit. Change that page if your site uses other services.
* Plates: off by default, readers' browsers load plates only from this site's Media Library. With Theme Options > Content > Load plates from Wikimedia Commons and Pexels switched on, a plate with no local copy loads from commons.wikimedia.org, upload.wikimedia.org or images.pexels.com, and those hosts see the reader's IP address.
* The server fetches each plate from Commons or Pexels once, on an admin screen load, to store it in the Media Library. No reader data is sent.
* Share links are plain links; a network sees the reader only after the reader clicks.
* Security log: the theme records the IP address and time of failed log-ins, the last log-in of each administrator, and the posts held by the spam gate, in the options and user meta tables. Clear the log under Theme Options > Security.
* Say so in the site's privacy policy if you switch remote plates on.

== Changelog ==
= 3.71.1 =
* Fix: a Qur'an verse quoted twice on a page no longer carries the same anchor twice.

= 3.71.0 =
* New Journal post, dated 26 Jan 2027: Jesus as the one sent in John's gospel.

= 3.70.1 =
* Fixes: home page cards no longer cover each other; gold text on green is readable; the drop cap keeps the next heading clear and "injil.help" is no longer linked; the phone menu and narrow lists align; citations no longer give the log-in name as author.

= 3.70.0 =
* Quotations and verses: old-style verse numbers, margin numbers where each verse has its own line, a large rubric quotation mark with the source beneath, a gold frame round Arabic verses and a tag on Greek words. Theme Options > Reading switches it off.

= 3.69.0 =
* The Gospel of Thomas, the infancy gospels, the early writings and the bonus epistle are numbered and anchor linked like the gospel verses, and citations of them link to the passage.

= 3.68.0 =
* Typography and colour on posts and pages: four distinct heading levels, ruled claim labels, quotations ruled in lapis, hairline tables, a star section break and small capitals for BCE, CE and AH. Theme Options > Reading switches it off.

= 3.67.0 =
* The scholarly apparatus: new note numbers, a gloss beside each number, margin notes as a marginal gloss, a list of notes set as in a critical edition, new links in the text and marked citations. Theme Options > Reading switches it off.

= 3.66.0 =
* Every article has a pullquote, set as a green plaque with the star pattern and gold frame of the front page.

= 3.65.3 =
* The privacy policy names Google Analytics and Google AdSense, their cookies and the ways to refuse them.

= 3.65.2 =
* The remaining links in the text name the article they lead to and no longer name the website.

= 3.65.1 =
* Links in the text name the article they lead to and no longer name the website.

= 3.65.0 =
* Pages load 1.3 to 2.7 MB of fonts in place of 4.6 to 5.7 MB: the open-licensed fonts are WOFF2, and two large biblical fonts load only where their script is used.
* Every page has a full description for search results, the four Journal categories have one too, and three vague titles name their subject.
* Tag archives are kept out of search results and the sitemap.

= 3.64.3 =
* The Islamic Dilemma page links to the full Muslim reply on islamicdilemma.info, from its closing note and from its Sources.

= 3.64.2 =
* The chapter art band is slimmer, with faded ends and a double rule like an illuminated page border. It stays in its own row above the text, takes no clicks and cannot be selected.

= 3.64.1 =
* The chapter art picture is part of the theme and shows at once. Theme Options > Reading > Chapter art switches it off or sets another picture.

= 3.64.0 =
* Chapter art: an optional band of tilework above the Introduction and the 27 sections of The Gospel According to Islam, each showing a different part of one picture. The picture is set by address in Theme Options > Reading and is not part of the theme.

= 3.63.0 =
* The Basmala in Naskh calligraphy opens the Introduction to The Gospel According to Islam. The file is by baba66 and is credited on the credits page.

= 3.62.1 =
* The classical scholars page quotes the English translation under twelve of its arguments, each with its edition and page.

= 3.62.0 =
* A new Resources page, Classical Muslim scholars on the Gospels: nine scholars, the Gospel passage each argument rests on, and the page of each edition.

= 3.61.0 =
* The Sitemap page is a set of cards by section with a jump bar, a count and a line for each page. Dates read 1 Jan 2020 everywhere readers see them. The corrections log gains the recent corrections and shows each date once.

= 3.60.8 =
* The Gospel of Thomas page gains two sections: the early mentions of the book, and whether it is Gnostic, with how the Qur'an answers what it teaches.

= 3.60.7 =
* Two new notes say that the Qur'an does not name Pontius Pilate or Judas Iscariot. The narrative now has 233 notes.

= 3.60.6 =
* Thirty long footnotes are shortened, and a new note answers the speculation that Mary Magdalene was the wife of Jesus. The narrative now has 231 notes.

= 3.60.5 =
* The note on Qur'an 61:6 is about a third of its former length, and a footnote tooltip never grows taller than a screen section.

= 3.60.4 =
* Pronouns for Jesus are no longer capitalised in the narrative and the bonus chapters. A capital pronoun now means God only.

= 3.60.3 =
* A style pass over the site text: six sentences that pointed at unnamed scholars now say the claim itself, and one excerpt no longer opens with a denial.

= 3.60.2 =
* The author of the base text is named on the credits page, the composition page and the bibliography only, no longer in the running text of other pages.

= 3.60.1 =
* The question "Why are there no Shia commentaries?" is removed from the commentaries page.

= 3.60.0 =
* The sections of The Gospel According to Islam get a side navigation: the sections of the same chapter beside the text, the current one marked, with a link to all 27.

= 3.59.0 =
* Margin notes on wide screens: each footnote beside the paragraph that cites it, as in a printed commentary.
* A reading comfort button for text size and line spacing, kept in the reader's own browser.

= 3.58.3 =
* Journal posts carry tags: up to six lowercase phrases each, set when the post is written from the theme.

= 3.58.2 =
* A picture set across the full width, such as the manuscript at the head of each section of the Gospel according to Islam, keeps its own shape at the left, with its caption beside it: it is no longer squeezed into a wide, empty frame.

= 3.58.1 =
* "Protevangelium of James 4" is no longer linked to the Epistle of James.
* One footnote number to a statement: five runs of stacked numbers in the narrative are merged into single notes, and later notes are renumbered.

= 3.58.0 =
* New page: Synoptic parallels, a table of the passages Matthew, Mark, Luke and John share, with each reference linked to the text.

= 3.57.1 =
* The read more gate has a Theme colour scheme, now the default: the theme's green pill button on a parchment fade.

= 3.57.0 =
* The Journal list has a lead layout on wide screens: the newest entry large beside a stack of two, then the rest in threes, under a heavy rule. Entries show their featured image when they have one.

= 3.56.0 =
* A single post has a larger title, a short rule in the byline and a "More in this topic" list of up to three more posts from its category.

= 3.55.0 =
* A read more gate: a long post shows its opening, fades the rest and offers a Read Full Article button. The whole text stays in the HTML for search engines, and the full article shows without JavaScript and when printing. Set it under Theme Options > Reading. On by default for posts of 350 words or more.

= 3.54.3 =
* Google Scholar tags now print beside Yoast, Rank Math and All in One SEO, which never printed them.

= 3.54.2 =
* Bible reference links: a range end of 0 is left unlinked, a continuation keeps its part-verse letter in the link name, and the duplicate title attribute is gone.

= 3.54.1 =
* Bible reference links: the end of a range is checked like the start ("John 3:16-999" is not linked), "1 John 9:1" no longer links as "John 9:1", a bare verse after "Mark 14:1-16:8" links to chapter 16, every link has a full accessible name, and the dotted underline stays in print.

= 3.54.0 =
* Three plugins built in: an abstract box ([abstract] or the Abstract box block), a Cite this page box in twenty styles with copy and export buttons ([cite] or the Citation box block), and the rest of the end mark (a picture, placement, exclusions, a switch on each page, [endmark] and a block). Theme Options has a new Academic tab.

= 3.53.0 =
* Bible references such as John 3:16 link to the verse at thebible.exposed. Theme Options > Contextual links has the switch.

= 3.52.4 =
* The Islamic Dilemma page links its account of the Qur’an as guardian over earlier scripture (5:48) to a fuller reply on that verse.

= 3.52.3 =
* 29 more networks for the profile icons, including Wikipedia, Wikidata, ORCID, Goodreads and Academia.edu.

= 3.52.2 =
* The drop cap frame is a pointed arch, a church lancet window and a mosque mihrab in one shape.

= 3.52.1 =
* The drop cap frame is now an eight-pointed star (the khatim) in place of a diamond.
* A fourth drop cap, in blackletter (UnifrakturCook), under Theme Options > Reading.

= 3.52.0 =
* Requires PHP 8.4. Running text fills the page column, with plates beside the words. A pointed-arch drop cap opens the text, the contents list stays in a left rail, and the notes run in two columns. Four plugins are built in: an end mark, footnote tooltips, a hidden log-in address and hreflang tags.

= 3.51.16 =
* The FAQs on the front page and the FAQ page are an accordion, with the claim label on each question. The FAQ band no longer shows a box inside a box.

= 3.51.15 =
* Front-page section heads with a plate no longer collapse into a column of single letters at 1200px and wider; the plate stacks under the text there.

= 3.51.14 =
* The page on the copying charge names the five scholarly works that make it (Noldeke, Rudolph, Speyer, Torrey, Tesei) and answers each from its own pages.
= 3.51.13 =
* On the Islamic Dilemma page, the sentence on the first step of the argument states the site's position from the verses; it no longer says the site "grants" it.
= 3.51.12 =
* On the page on the copying charge, the sentence on stories of Mary before the Qur'an is a plain statement of fact; it no longer says the site "accepts" it.
* A theme update uploaded over FTP no longer leaves old page text behind when an admin screen loads before the data files have arrived.
= 3.51.11 =
* The answer to “Jesus’ crucifixion is certain history” on the objections page no longer opens with “Agreed”; it states what the Qur’an says (4:157-158).
= 3.51.10 =
* A new entry on the objections page answers a video debate on the Islamic Dilemma: the oral Torah, the Christians of Najran and the lost Injil.
= 3.51.9 =
* Tighter vertical spacing: less padding above and below the page, a shorter gap under the breadcrumb, and smaller gaps above headings in the text.
= 3.51.8 =
* Wide is the default page width. A site on the reading column moves to it once; choose the reading column again under Theme Options > Branding to keep it.
= 3.51.7 =
* In a page body, a plate fills the reading column, and the colour marks line up with the headings and keep ragged text.
= 3.51.6 =
* The Arabic and Greek line under each label in the header menu is larger and easier to read, with room for the Arabic vowel marks. The menu still fits beside the title down to 1180 pixels, and below that it becomes the button.
= 3.51.5 =
* A click on a plate or featured image opens it larger in a lightbox instead of leaving for the source. The source link stays in the caption.
= 3.51.4 =
* On the four section pages that carry a manuscript plate, the plate now sits beside the heading and introduction on screens 900 pixels wide and up, instead of under them.
= 3.51.3 =
* Reading text on wide pages now starts at the left edge of the page head instead of floating in the middle of it.
= 3.51.2 =
* Eight sentences on the Islamic Dilemma, copying-charge and objections pages and in two Journal posts no longer concede a point to the other side; each states the site's position in its own words. Facts and sources are unchanged.
= 3.51.1 =
* The pages on the same God, the Muslim name for Jesus and the Son of God move from /islamic-dilemma/ to /quran/ (/quran/same-god/, /quran/name-of-jesus/, /quran/son-of-god/). There is no redirect from the old addresses.
= 3.51.0 =
* Two new pages: /islamic-dilemma/name-of-jesus/ (the Muslim name for Jesus, Isa, its Syriac source and the Arabic Christian Yasu) and /islamic-dilemma/son-of-god/ (Son of God in the Hebrew scriptures, the gospels, the creeds and the Qur'an), each with questions and answers. The same-God page links to both.
= 3.50.1 =
* The same-God page cites a joint Muslim and Evangelical volume (Abu-Nimer and Augsburger, 2009) for a statement from each side.
= 3.50.0 =
* New page /islamic-dilemma/same-god/: do Muslims and Christians worship the same God? What the Qur'an says, what Vatican II and the churches have said, where the two agree and part, and questions and answers. The Messiah in Islam page links to it.
= 3.49.0 =
* New page /gospels/barnabas/: what the Gospel of Barnabas is, its Italian and Spanish manuscripts, why its own contents date it after 1300, what it says of the Messiah and Muhammad, and where it parts from the Qur'an, with questions and answers. The What is the Injil, raising of Isa and Five Gospels pages link to it.
= 3.48.0 =
* Three Glossary entries (Injīl, Muhaymin, Naṣārā) gain a short gloss from al-Farāhī's Mufradāt al-Qurʾān, and two marginal lexicon sentences are removed from Zabūr and Rūḥ.
= 3.47.0 =
* Each of the 12 Journal entries now opens with a manuscript plate from Wikimedia Commons, which is also its featured image: Papyrus 66 for the woman taken in adultery, the Nash Papyrus for the Shema, the Muratorian Fragment for the four gospels, the oldest copy of the creed of Nicaea, Papyrus 46 for Paul, and Qur’an leaves for the posts on the Qur’an.
= 3.46.1 =
* The Ebionites page adds M. R. James's cautions about the evidence: which Ebionites each father describes, how the Ebionite gospel differs from the Gospel according to the Hebrews, and the Passover saying that shows its purpose.
= 3.46.0 =
* The page on whether the Qur'an borrowed its stories now sets M. R. James's 1924 translations of the infancy gospels beside the Qur'an at seven points (the vow, the food, the angel, the birth, the clay birds, the curse and the palm), with James's own dates for each book.
= 3.45.0 =
* New sources on three pages: M. R. James's 1924 translations of the Gospel of the Ebionites and the Gospel according to the Hebrews (the Ebionites and James pages), and W. F. Albright, G. Ch. Aalders and Peter Ackroyd on the Hebrew text and the prophets (the Torah in Islam page). All three are listed in the Source library.
= 3.44.1 =
* Fixes from a code review. Extra plates now show on the pages built from a pattern (the Islamic Dilemma page, the criterion page, the Thomas and discrepancy pages, Paul), a Pixabay plate never loads from Pixabay without its copy, an unreadable page file no longer lets the update finish with pages missing, Journal seeding cannot make a duplicate post, justified text spares no-justify and Arabic paragraphs, and the contents list handles unquoted ids and Rank Math breadcrumbs. Eight plates that did not match their gospel section are removed. The upgrade notes now say that a page you edited is kept on update.
= 3.44.0 =
* New Journal post, "Paul and the altered gospel": Augustine and the NLT Study Bible on Galatians 2:11-14, with the two source screenshots set in the post. Posts can now carry theme images with the markup line [fig].
= 3.43.1 =
* The Acts and Galatians page cites the NLT Study Bible's note on Galatians 2:11-14 for the charge that Paul altered the gospel, quoted whole as a block quote with its credit.
= 3.43.0 =
* The Acts and Galatians page gains two paragraphs at Antioch: Augustine's reply to Jerome on whether Paul's rebuke of Peter was real (Letter 82), and what Galatians 1:6-12 shows about a single gospel that could be kept or altered, which the page ties to the Injīl.
= 3.42.0 =
* Justified text, built in from the Auto Justify Content plugin: Theme Options > Reading > Justified text switches it on or off, limits it to Journal posts, turns hyphenation on or off, keeps phones ragged, and lists selectors to leave alone. It is on by default for pages and posts.
= 3.41.0 =
* Four Glossary entries gain more of the classical lexicons: Ibn al-Athīr's al-Nihāya on Zabūr and Muhaymin, al-Jawharī and al-Fayyūmī on Shirk, and al-Ṣāḥib ibn ʿAbbād and al-Jurjānī on Rūḥ.
= 3.40.0 =
* 33 more manuscript images on the 11 pages that had one: papyri of Matthew, Luke, John and Acts, and codex leaves of the letters. 258 images in all on 71 pages.
= 3.39.0 =
* 45 more manuscript images on 15 pages: Qur'an folios (Hijazi, Kufic, Maghribi, Mamluk and Qajar) on eight Qur'an and Islamic Dilemma pages, Codex Claromontanus and Papyrus 46 on three Paul pages, and Nag Hammadi Codex II pages on the four Thomas pages. 225 images in all on 71 pages.
= 3.38.5 =
* A newer page or Journal post can replace an older one. The old address redirects to the new one, the old item leaves lists, search, feeds and sitemaps, and moves to the Trash unless you edited it. A Journal post that takes a new slug keeps its post and the old address redirects. Items the theme no longer ships move to the Trash unless edited. Theme Options, Content shows a dry run of the next update, a log of the last 100 changes and a side-by-side comparison of an edited item with the theme's copy.
= 3.38.4 =
* Canon wording: the glossary, the Easter letter of Athanasius answer and the Muratorian fragment line now say the lists settled over the fourth and fifth centuries through teachers and regional councils. Three new Journal posts: Who chose the four gospels?, Did Nicaea choose the books? and The 22-book Syriac Bible. Samuel Davidson, The Canon of the Bible (1877), is added to the source library.
= 3.38.3 =
* Theme Options (accessibility): range sliders have a 24-pixel target; the Security tab tables that scroll sideways take keyboard focus and have names.
= 3.38.2 =
* Accessibility (WCAG 2.2 AA): search and archive result titles are second-level headings with a 24-pixel link target; a table that scrolls sideways takes keyboard focus and has a name. New tests/a11y-axe.js, and RESOURCES.md holds the licence record.
= 3.38.1 =
* Mobile-first audit at nine widths from 320 to 1280 pixels. Pages no longer jump while the fonts load, the footer logo and the log-in links are easier to tap on a phone, and long words in captions wrap. The front-page card grids now build up from one column. Nothing is removed.
= 3.38.0 =
* New page /resources/dictionaries/: the 44 Arabic lexicons the website consults (Lisān al-ʿArab, al-Rāghib, Ibn Fāris, Lane and the rest), each with its author, work and a link. The Resources index and the glossary point to it.
= 3.37.0 =
* A Pexels API client in the theme (search, curated, one photo, collections) and a Pexels API key field under Theme Options > Content. The key is stored in your database, never in the theme.
= 3.36.1 =
* The Theme Options page uses the full width of the screen. The 1080 pixel cap is gone, and the explanation beside each switch has room to run.

= 3.36.0 =
* Twelve photographs from Pixabay (scrolls, a silver amulet, tablets, papyri, parchment, calligraphy) join the plates of nine pages. Each is copied into the Media Library and never loads from Pixabay in a reader's browser.
= 3.35.0 =
* Five Glossary terms gain a classical gloss from Ibn Fāris and Ghulām Thaʿlab: Injīl, Kalima, Tawaffā, al-Māʾida and al-Masīḥ.
= 3.34.0 =
* More of the Glossary now rests on the classical dictionaries: Abū Ḥayyān, al-Rāghib al-Iṣfahānī, al-Zamakhsharī and al-Fīrūzābādī on Injīl, Zabūr, al-Masīḥ, Kalima, Rūḥ, al-Ḥawāriyyūn, Āya, Muhaymin, Tawaffā, al-Māʾida and Fiṭra. The page on the Messiah in Islam gives al-Rāghib's reasons for calling ʿĪsā a word and a spirit, and the table page gives his two views of what the disciples asked for.
= 3.33.0 =
* 56 more manuscript images, 168 in all on 70 pages. The gospel sections and the gospels' own pages now carry the early papyri and codex leaves of the verses they cover, each captioned with its papyrus number, library and passage. 22 pages now have the full four images.
= 3.32.0 =
* The reading column is the default width again, and running text stops at a readable measure in every width, on phone, tablet and desktop.
* Sayings of Jesus from six early writings are tested against the Qur'an: 21 kept in the Gospel According to Islam, and 26 set aside with reasons on a new page.

= 3.31.0 =
* A contents list for pages: the [auto_toc] shortcode, and an option in Theme Options > Branding that adds the list to every page with 4 or more sections. The Glossary and the Objections page carry one.
= 3.30.0 =
* The Aḥmad page names the Companion behind the ḥadīth of the Prophet's five names, Jubayr ibn Muṭʿim, gives its numbers in al-Bukhārī and Muslim, and sets out three of its chains in the form HadithGraph reads. It also gives a short biography of Jubayr from Ibn ʿAbd al-Barr.
= 3.29.0 =
* The Glossary has a new entry, Isnād and Rijāl, that points to Ikram Hawramani's Hadith Transmitters Encyclopedia and HadithGraph. The Aḥmad page uses them to show where a reader can check the chain behind a ḥadīth.
= 3.28.0 =
* Injīl and Tawrāt now carry what the classical Arabic lexicons say about them: Jawharī, Ibn Manẓūr, al-Fayyūmī and Abū Mūsā al-Madīnī on Injīl; Abū Mūsā al-Madīnī and al-Rāghib al-Iṣfahānī on Tawrāt. They appear in the Glossary and on the two topic pages.
= 3.27.0 =
* Eight more Glossary terms quote a few words of Lane's Arabic-English Lexicon: Zabūr, Rūḥ, ʿAbd, Ahl al-Kitāb, Naṣārā, Tawaffā, al-Māʾida and Fiṭra. The pages on the end of ʿĪsā's earthly mission and on the table from heaven cite Lane too.
= 3.26.0 =
* The Glossary and the Aḥmad page quote a few words of Lane's Arabic-English Lexicon for four terms, and link to his entry on arabiclexicon.hawramani.com.
= 3.25.10 =
* The settings and the readme speak of the other sites in plain words. Links to them stay.
* The readme says where the browser icon goes on a site in a subfolder: a copy of favicon.ico in the domain root.

= 3.25.9 =
* The browser icon set is complete: favicon.ico, an SVG icon, 32px, home screen, 192px, 512px and maskable icons and a web app manifest, all drawn from the brandmark. The site answers /favicon.ico with the icon, the icons show on the log-in screen and in the admin, and the error pages show it in the tab.

= 3.25.8 =
* The FTP update steps send the theme's .htaccess file first, so its private files stay closed while the rest uploads. On Nginx, the theme rule in README.md now covers the temporary folders too.

= 3.25.7 =
* The old commentary addresses, such as /quran/commentaries/az-zukhruf-57-65/jalalayn/, reach their pages again. They had answered "not found" since 1 November, when the commentary texts were still uploading as the list of old addresses was built and kept.
* A Journal post shows its summary under the title, the reading time and, when it changed later, the date it was updated.
* A post with key points opens with an "In short" box. A post with three or more sections lists them under the breadcrumb row. The Sources and the Notes sit together in one block at the end.
* The theme is now licensed under the GNU GPL, version 3 or later. The full text is in the LICENSE file.

= 3.25.6 =
* The documentation is up to date with the theme: updating by FTP, the eight settings tabs, the security switches, the error pages and the files the theme removes from a live site. UPGRADING.md sorts the roadmap into Next, Later and Ideas.

= 3.25.5 =
* XML-RPC stays off, and with it the pingback methods and header, unless the Jetpack plugin is active or wp-config.php sets INJIL_HELP_ALLOW_XMLRPC. The live log showed 586 password guesses sent to xmlrpc.php and answered with 200.
* On Apache the theme keeps a "The Injil: deny direct core files" section in .htaccess. It refuses the WordPress files bots ask for by address: the PHP files in wp-includes, wp-settings.php, wp-config-sample.php, readme.html, the installer pages and xmlrpc.php. INJIL_HELP_ALLOW_CORE_FILES takes it out. Where .htaccess cannot be written, the Security tab shows the lines to paste.
* UPGRADING.md and the README give the server rule that locks setup-config.php and install.php once the site is installed, and the advice never to upload WordPress core without wp-config.php.

= 3.25.4 =
* A page no longer fails when the structured data meets a malformed block. The front page broke this way twice after an update, and now renders whatever the stored template holds.
* A theme caught half uploaded answers with a 503 "being updated" page.
* Account names are no longer given away through the REST API, ?author= addresses or oEmbed.
* Former commentary addresses whose page is not published yet go to the nearest page above them, and /privacy-policy/ is published from the draft WordPress made on install.
* An .htaccess in the theme refuses the development files, and a production site deletes them.

= 3.25.3 =
* The front page reads as one story in seven parts: the argument, the books, the man who changed the message, the measure, the gospel restored, the questions, and the sources to test it by. The FAQs now come before Resources, and each section opens with a line that leads on from the one before.

= 3.25.2 =
* The web server error pages work on a site in a subfolder. The theme writes a copy of each into wp-content/injil-help-errors with the site's home address, and the .htaccess lines in the Error pages section point there.

= 3.25.1 =
* The error pages are written when the theme is activated, with no button press, and removed when another theme is activated. Pages another theme left behind are replaced.
* A 504 page for the web server, with its .htaccess line.

= 3.25.0 =
* The structured data declares the site's author in the markup only. Nothing a visitor sees has changed.

= 3.24.0 =
* Three new questions on the Islamic Dilemma page and the FAQs page: the Christian dilemma, rereading without a charge of alteration, and Qur’an 3:81.
* The secular-form page reads muṣaddiq as confirming and adds the older precedents for rereading. The Torah in Islam adds Tawrāt as law and two retellings.

= 3.23.0 =
* WordPress now shows pages in the site's colours when it cannot build one: "Back shortly" during an update, "Something went wrong" after a PHP fault, "We cannot reach our database" when the database is down. Press Install error pages at the foot of Theme Options to put them in place.
* The 404 page tells search engines not to index it.

= 3.22.0 =
* The log-in screen has its own card under Theme Options > Branding: a switch for the theme's dress and a line of text above the form. A plugin that styles the log-in screen takes over while it is active.

= 3.21.2 =
* When a plugin or post type takes the search base, the theme moves to the first free one of search, find and search-results, and rebuilds the rewrite rules with it.

= 3.21.1 =
* The search base under Settings > Permalinks drops underscores, as its help text says. A base WordPress uses for itself, or the address of a page, is refused with a notice and "search" is kept.

= 3.21.0 =
* Profile links: set the address of each profile under Theme Options > Sharing, and the icons show in the footer. The [injil_help_social] shortcode and the Profile links pattern put them anywhere else.
* Reading progress bar: a thin bar fills as the reader scrolls a post or page. The new Reading tab sets the post types, the edge, the height and the colours.
* Unlisted posts: tick Unlist in the editor sidebar, Quick Edit or Bulk Edit. The post keeps its address and drops out of every listing, feed, search, sitemap and the Read next row, and it is marked noindex.
* Search results open at /search/term/. Change the base under Settings > Permalinks.
* Each of these steps aside while the plugin it replaces is active.

= 3.20.2 =
* The speakable selectors name only markup the page has. On the front page and the answers page they named a paragraph that does not exist there.
* The Organization is also a NewsMediaOrganization, the type that defines its masthead and fact-checking policy.
* An update keeps every page and Journal post the theme never stamped as its own. Before this release such a page lost your text on the first admin load after an update.

= 3.20.1 =
* Theme Options no longer looks up every starter page on each load. The Content tab fetches its page list when you open it, or builds it on ?tab=content without JavaScript. Every setting still saves from any tab.
= 3.20.0 =
* Theme Options rebuilt as cards in place of form tables: tabs with full ARIA and arrow-key support, switches for every on-off setting, selector cards for the style choices, sliders that show their value, and the colour pickers in a grid. The layout stacks at 782 pixels. Every option key and its behaviour is unchanged.
* Each tab opens with a note on how to use it; a header with the version and a footer with links to the theme details and Site Health.
* Privacy: plates from Wikimedia Commons and Pexels no longer load in the reader's browser by default. A plate is shown from its Media Library copy, and the switch remote_images (Theme Options > Content) brings back remote loading. The plates of the front-page and section patterns are now copied into the Media Library too.
* title-tag and automatic-feed-links are declared by the theme; the options screen checks edit_theme_options before it renders.
* readme: description, features, usage, FAQ, privacy, copyright and upgrade notice sections.

= 3.19.0 =
* Mobile and accessibility, to the owner's mobile-first audit and WCAG 2.2 AA briefs: a focus ring with enough contrast, a header that no longer hides the title at 320 pixels, 44-pixel touch targets on phones, page numbers at least 24 pixels wide, lang attributes on the Greek and Arabic glosses, and a spoken status for Copy link. New file assets/css/responsive.css.
* Structured data: the Journal menu item is named Journal, without its Greek gloss.
= 3.18.1 =
* Structured data: the featured image has its own ImageObject with its credit and licence, so the primary image reference resolves on every page, Rank Math or not. AVIF and WebP copies carry their own format. Cited articles carry a headline.
= 3.18.0 =
* A Journal at /journal/, linked from the menu and the footer. Posts live at /journal/<slug>/, each with a dated breadcrumb and BlogPosting markup.
* 8 posts ship with the theme, each on a fixed date: 3 in October, 1 in November, 4 scheduled for December. A past date is published, a future one is scheduled, and an edited or binned post is kept.
= 3.17.0 =
* Pages can carry up to four images: the first stays where it was and up to three more follow, spread through the text. 112 manuscript and inscription images now stand on 61 pages, including the gospel sections.
* A sideloaded image is stored as AVIF, or as WebP when it is under 1000 pixels wide. Nothing is added to the theme.
= 3.16.0 =
* A small pixel arrow after the Read next label, part of the ornament layer. Still for readers who ask for reduced motion.
= 3.15.0 =
* Structured data: Qur'an verses as Quotations under their surahs, the Thomas sayings and the timeline as ordered lists, glossary terms and subjects with their own @id, image credits from images.json, article access details. A new test checks every page's graph.
* The owner's name never enters the structured data, even from the Author name or from Rank Math's author. Long sayings of Thomas are quoted whole; Pexels images have a format; "Photograph by" captions name the photographer.
= 3.14.1 =
* Links to other sites follow their new addresses, which carry no verse numbers, counts or years. network-links.json is current again.
= 3.14.0 =
* Archives print a canonical link with their page number. The users sitemap is off, and an author archive goes to the About page with a 301.
* An image plate whose file is in the Media Library is served from there, with width, height, srcset and lazy loading. A plate with no local copy loads lazily. An image sitemap at /image-sitemap.xml lists each page's image.
* The author Person in the structured data carries a url: the Author URL option, else the About page.
= 3.13.1 =
* Security fixes: case-insensitive spam patterns, the gate exempts only pages that carry the theme's hash, private posts are left private, WP-CLI counts as outside the editor, 410 at /?p=ID, safer daily tallies, a 24-hour window for failed logins, reports load with the Security tab. The former-URL 301 goes only to published pages, and unhashed -N copies become drafts.
= 3.13.0 =
* Refused XML-RPC requests and other security counters are now one atomic upsert on a small daily row, folded into the thirty-day counts once a day, instead of a rewrite of the whole counts option on every request.
* Security tab: XML-RPC off, application passwords off, REST writes only from a logged-in browser, a spam gate that holds gambling spam and remote publishing as Pending, a spam scan with move to Trash, 410 Gone for removed spam, revoke-all and log-out-all buttons, attack reports and a security log. INJIL_HELP_SECURITY_LOCK set to false in wp-config.php turns the locks off.
* Every old URL (numbered gospel sections, commentary groups with verse numbers, numbered commentary parts, their -2/-3 copies, /about-the-author/) redirects to the present URL with a 301. Leftover -2 copies are binned, or made drafts when edited.
= 3.12.0 =
* The 404 page in the site's dress: the gloss of Q 1:6, a large 404, a search field and the six parts of the website.
* The log-in screen in the site's own dress: brandmark, Kagnue title, the gloss of Q 5:47, the star lattice and the site's colours and typefaces.
* Structured data for every element and piece of content that fits a schema.org type: editorial policies, page elements, share actions, claims, objections, corrections, Qur'anic glosses, manuscripts, translations and subjects.
= 3.11.1 =
* Fixes: the redirect from a moved page runs before WordPress's own 404 guess; an article's journal in the structured data is found by byte position; the home and pillar title fields say how many characters fit.
= 3.11.0 =
* URL slugs drop "the", "a" and "an": 32 pages move, the pillar page to /islamic-dilemma/. The update renames the existing pages in place, and every old address redirects to the new one with a 301.
* Every title tag is "page part | site name" and under 60 characters; long page titles have short title-tag versions in inc/data/seo-titles.json.
* Five pages gain images: photographs of manuscripts and an inscription from Pexels, credited in their captions; the privacy policy names images.pexels.com.
* Every content seed is JSON: the front-page sections and editor patterns move from PHP to inc/data/patterns/, and the claim labels, badges and "Notes" heading to text.json.
= 3.10.0 =
* Three new pages addressed to Christian readers: Why Islam? (/why-islam/), Leave the gospel of Paul of Tarsus (/paul/leave-the-gospel-of-paul/) and Who you are as a servant of God (/servant-of-god/). 181 pages.
* The Islamic Dilemma website (islamicdilemma.com) answered on /resources/responses/, claim by claim; 3 new FAQs on the pillar page; Mark 1:14-15 and Mark 4:26-29 on What is the Injīl?
= 3.9.1 =
* Shipped with 3.13.0: the security counters are one small database write a day.

= 3.9.0 =
* Two new pages: What is the Injīl? (/the-islamic-dilemma/what-is-the-injil/), on the meaning of Injil and Injeel, its 12 verses, its language and the Bible; and the Torah in Islam (/the-islamic-dilemma/torah-in-islam/). The Jesus in the Qur'an hub gains 5 FAQs and a new excerpt, the Messiah page 2 FAQs. 178 pages.
* The front-page diagram and the pillar page call the two parts of the Islamic Dilemma its two claims throughout, and the diagram's CSS classes follow.
= 3.8.2 =
* "About the author" becomes "About" at /about/, about the website only; /about-the-author/ redirects there. The owner is named nowhere on the site, and the structured data no longer uses the WordPress author's name. The Contact page links menj.bio.
= 3.8.1 =
* /quran/raised/ gains one sentence tying its title, the end of his earthly mission, to the raising to God and the return read in 4:159.
= 3.8.0 =
* One owner page per keyword: the pillar gains "What is the Islamic Dilemma?" and "Is the Islamic Dilemma valid?" FAQs and a new title tag; /quran/servant/ becomes "The Messiah in Islam" with sections on al-Masīḥ and six FAQs (Do Muslims believe in Jesus? Is Jesus the son of God in Islam?); the /paul/ hub owns "the gospel of Paul of Tarsus"; Paul of Tarsus vs Jesus, the false apostles and Acts against Galatians (Paul of Tarsus in Arabia) get new titles or excerpts and FAQs.
= 3.7.4 =
= 3.7.3 =
* Content corrections: Ibn Isḥāq's report of the Christians' 7 hours; the "taught to write" reading of 3:48 and 5:110 conceded to the commentators; 46:30 quoted correctly; al-Saʿdī on 3:55 retranslated from his Arabic; the Codex Sinaiticus alt text.
= 3.7.2 =
* The Qur'anic face is served as a WOFF2 conversion (107 KB, from 298 KB) in place of the original TTF, by the owner's decision, accepting that the font's licence forbids modifying it.
* Contextual links: posts and pages only (not attachments); saving the tab survives invalid UTF-8; an over-long phrase no longer disables its neighbours; non-ASCII capitals match without mbstring.
* Contextual links: overlapping phrases across patterns no longer hide a link; the breadcrumb no longer stops the text linking its parent page; one link per list item; an unclosed element in a no-link region no longer stops later links; addresses and slugs keep their %XX characters on save.
* Front page: the four card sections are filled to the height of their heading and plate (15, 12, 12 and 15 cards); cards for bestofislam.org and apostleofdoom.org are marked with the site's name and an arrow.
= 3.7.1 =
* KFGQPC HAFS Uthmanic Script ships with its licence (assets/fonts/KFGQPC-Hafs-Uthmanic-LICENSE.txt) and is credited on the credits page; the font file is unchanged and still used for Qur'anic Arabic only (class ih-quran). A verse set as its own block gets a line height of 2.1 for the marks.
= 3.7.0 =
* Contextual links: the first mention of a known phrase in the text of a page links to the inner page that treats it, here or on one of six other sites. The shared map is inc/data/network-links.json; Theme Options > Contextual links sets the caps and adds phrases.
= 3.6.7 =
* لعنة الله (the curse of God) after the name of Paul of Tarsus, as a calligraphic mark in rubric red, used twice: on the Epistle's autograph line and on the verdict of The false apostles.
= 3.6.6 =
* Content written to the database is kept only as JSON. The 17 patterns that supply whole pages (the pillar, the measure, the section indexes, the FAQs, the composition page, the corrections log and the tables) moved from PHP files in patterns/ to JSON in inc/data/patterns/. They are still in the editor under injil.help, and every page comes out exactly as before.
* A run in which a page could not be written is retried on the next admin screen load instead of being marked done.
* The words the page builders add (the commentary pages, the gospel section heads and navigation, The Qur'an on Jesus) are JSON too, in inc/data/text.json and inc/data/commentaries.json.
* The Qur'an on Jesus credits Alham Ahmed's compilation, its publisher and The Clear Quran translation on the page itself.
* How this gospel was composed: the credits say who wrote the notes: the Clear Quran's footnotes to the passages, Shafaat's notes, and the website's notes on the Qur'anic ending.
* Writing style v2 across the site's own text: reframes stated positively, sources named, counts as digits, padding cut, long paragraphs split, curly quotes, sentence-case headings. The commentary translations lose their em dashes. Reproduced texts keep their authors' wording.
= 3.6.5 =
* Rank Math SEO: with the plugin active the theme works inside it. Rank Math owns the head and the single structured-data graph; the theme adds the nodes Rank Math does not make and adds to its Article, and prints Rank Math's breadcrumb trail in the theme's breadcrumb row.
* Front page: eight FAQs in two full rows of four; every section's cards end on a full row at every width.
* The Content tab's buttons now work in batches with a progress line and report at the top of the screen how many pages were created, updated, already up to date or kept because you edited them. They used to write every page in one request, which could time out silently. The automatic rewrite after a theme update also runs in steps and shows its progress and result.
* The two-column flow of prose pages is removed; it split the navigation and share row.
* New theme screenshot showing the front page's opening band and The Five Gospels in three full rows of cards.
= 3.6.4 =
* The development documents (README.md, SSOT.md, CHANGELOG.md, UPGRADING.md) are left out of the archive Git Updater installs; the theme carries no test files.
= 3.6.3 =
* Last pass against the Google SEO Starter Guide: a visible breadcrumb row on every page below the front page; meta descriptions trimmed to 160 characters; search results noindex; descriptive anchor text everywhere.
* Structured data widened to every schema.org type the content supports: ContactPoint, SearchAction, SiteNavigationElement, SpeakableSpecification, ScholarlyArticle with citations, Book and Chapter for the gospel, the Arabic Book and English translation of each commentary, DefinedTermSet for the glossary, Table, Dataset, Event for the timeline, Quotation, AboutPage, ItemList and FAQPage, beside the Organization, Person, WebSite, page, Breadcrumb, Article and ImageObject nodes.
= 3.6.2 =
* Links to apostleofdoom.org and bestofislam.org are within the running text only, thirty sentences naming the article and the site where a point is taken further; the declared row, the footer links and the sameAs entry of 3.6.1 are removed.
= 3.6.1 =
* Content is full width by default: every page's text, tables and plates fill the page between the side gutters, and the header, footer and front page follow. Theme Options > Branding > Content width offers full (default), wide (1240px) and reading column (720px, the former default). At full and wide widths running prose is set in two columns on screens from 1280px, as the gospel sections are, so lines stay readable; headings, tables, plates, folds and asides span both columns.
* The Gospel of Thomas page explains why Thomas is counted: a sayings gospel of the kind Q was, with the evidence, the contrary case labelled, the Qur'anic reason and three questions.
* "Paul of Tarsus" throughout the site's own text.
* Links to apostleofdoom.org and bestofislam.org where the subject meets (reworked in 3.6.2).
* The hero lede and the section intros are justified like the body text.
* New theme screenshot.
= 3.6.0 =
* Every URL is made of words (Google SEO Starter Guide): the 27 gospel sections move from /gospel-according-to-islam/1/ to /27/ to the words of their titles (/gospel-according-to-islam/john-the-baptist/ ...), the commentary groups lose their verse numbers (/quran/commentaries/family-of-imran/ ...) and a later part of a long commentary is a sibling page named for the work (/tabari-part-two/). Existing pages are renamed in place on the first admin load, keeping IDs, edits and featured images. The old URLs are not redirected.
* Internal linking: every article ends in a "Read next" row of related pages (inc/data/related.json plus what the builders set); the folds under a gospel section link every group page the commentary belongs to; group pages link every part of a work. Every page now has at least one inbound link from another page's content.
* New page: Pfander's Balance of Truth (/the-islamic-dilemma/balance-of-truth/), the source of the Christian polemic identified and answered where it meets this website; quoted in short phrases only. Linked from the pillar page, the objections, responses and timeline pages, the source library and the good news of Ahmad. 176 pages.
* The source library and the pillar page link Reconsidering the "Islamic Dilemma" on Academia.edu.
* Hardening: application passwords are switched off by default (no REST API or XML-RPC log-in with a per-application password); the block is on by default under Theme Options > Security and can be unticked when a client needs them.
= 3.5.2 =
* Images for the nativity and crucifixion tables (Giotto's Scrovegni Chapel frescoes, public domain), confirmed on Commons. Thirty pages now carry one; the good news of Aḥmad, the borrowing page and the composition page still do not.
= 3.5.1 =
* Images from Wikimedia Commons on twenty-eight article pages (the five gospels and the Thomas pages, the discrepancy tables, the six Paul of Tarsus pages, the two Islamic Dilemma pages and the measure, the Qur'an theme pages, the source library and the objections): each a public-domain or CC0 manuscript page or painting chosen for the page, set as a plate near the top with its caption, credit and a link to its Commons page. The same image is sideloaded into the Media Library and set as the page's featured image, a few pages per admin screen load, so the Open Graph card and the structured data carry it. The map is inc/data/images.json (file name, alt, caption, credit), read by inc/images.php; the pages still without one are the nativity and crucifixion tables, the good news of Aḥmad, the borrowing page and the composition page.
* The dilemma section on the front page is drawn as a diagram: the two claims side by side with "or" between them, a labelled rule joining them to the assumption they share, which now spans the width beneath them and says in a line why it fails. The cards used to sit in an open-ended grid that left a fourth empty column on wide screens.
* Fix: the entry cards on the home sections and the index pages no longer stretch to the height of the section head beside them (the grid's rows were filling the stretched container), so the coloured boxes fit their text again.
* Prose pass against the house writing rules: the composition page's departures list is plain bullets and its "not a translation, not a harmony, not a life" run is positive statements; "the measure is its rule" replaces "not its rule"; the pillar page's "reads them as free-standing statements" sentence, "What is worth noting", two "in order to" and "Nobody knows" rewritten.
= 3.5.0 =
* The Gospel According to Islam is set like a printed Bible: a running head, the section numeral, an argument line (title, verse count, the Qur'anic passages in the section), numbered verses, the Qur'an's own chapter-and-verse numbers in green, two columns on wide screens with a rule between, and the notes at the foot of the text in small type as a reference apparatus. Theme Options > Content > Gospel text layout chooses two columns, one column or plain paragraphs; the markup is the same in every case (assets/css/bible.css; body class ih-gospel-columns, -single or -plain).
* The verse breaks are plain "[v]" markers in inc/data/narrative.json, seeded from Shafaat's own 1985 verse division (all 638 verse starts matched the present text) and numbered at build time, so the division can be moved, added to or removed by editing the data. Qur'anic lines carry "[qS:A]" references. Four markup tokens serve the layout: [bible] ... [/bible], [notes], [p.classes] text, and the two markers; verse anchors (#v12, #q4-157) resolve on every section page.
* The gospel text brought into line with the Qur'an as the measure. Shafaat's ending (a namesake crucified by a clerical error, Jesus released, dying of illness on the road to Galilee) is replaced: they did not kill him, nor crucify him, but it was made to appear so to them, and God raised him to Himself (4:157-158; 3:55), with the commentators' reading that another was seen in his likeness, no name given, the empty tomb as Mark 16:1-8 leaves it, the reports as the sources record them, and his return before the Hour (4:159; 43:61); sections 26 and 27 retitled. Notes rewritten where they read the Qur'an's "Messiah" as a reserve, Jesus as "exploring" his office, a sign as a product of faith, or the devil's words as thoughts in Jesus's mind; "approaching forty" is "about thirty" (Luke 3:23) in step with the timeline; "my heavenly Father" and Mark's "only the Father" read "the Lord" in Jesus's mouth; Genesis 22:18 restored; "messianic trinity" and two polemical notes reworded; the Clear Quran footnote on the substitute brought into line with the commentators. 237 notes. Every departure is listed under "Where this gospel departs from Shafaat" on the composition page and logged on the corrections page; the pages that said his wording was unchanged now say he is the base text and the measure is the rule.
* Fixes from review: the correlation page explains R and p correctly (a near-zero R means no linear relationship was found; p is the probability of such a correlation arising if the orders were unrelated); a missing or malformed body_file fails its page file so nothing half-made is published; saying 62 of the Patterson and Meyer text completed; README version in step.
* The Five Gospels: the first part of the site now counts the Gospel of Thomas with Mark, Matthew, Luke and John in its name, its index pages, the hero, the footer and the FAQ links. The four canonical gospels are still "the four gospels" wherever the text means them.
* The Gospel of Thomas in full, on two pages: Mark M. Mattison's public-domain translation (/gospels/thomas/sayings/) and the Patterson and Meyer translation, used with permission (/gospels/thomas/sayings-patterson-meyer/). The texts are data files (inc/data/thomas-mattison.json, inc/data/thomas-patterson-meyer.json) appended to the page body through the new "body_file" key of a page definition.
* Does Thomas depend on the synoptic gospels? The sayings-order test (/gospels/thomas/correlation/, pattern thomas-correlation): the correlation analysis of the order of the parallel sayings against Matthew, Mark, Luke and Q, with its tables, what it shows and its limits.
* The Thomas introduction now gives the manuscripts precisely (Nag Hammadi Codex II, 2, fourth or fifth century; P.Oxy. 1, 654 and 655 with their dates and sayings), the range of dates with the scholars who hold them, Hippolytus as the first witness to the title, and the debate over independence; the correction is logged.
* Four more discrepancy tables, each with a Thomas column: the genealogies, the birth of Jesus, the last supper and the crucifixion (/gospels/discrepancies/genealogies/, /nativity/, /last-supper/, /crucifixion/; patterns discrepancy-*). The resurrection table gains the Thomas column and a note on why it is empty; the discrepancies index lists the five and explains "None" and "No account".
* The infancy gospels woven into the gospel: items from the Infancy Gospel of James (sections 1, 2 and 5) and the Infancy Gospel of Thomas (sections 4 and 14), summarised from Mattison's public-domain translations, with the same colour marks and notes as the Thomas sayings; the conflicting items (the cursing child) are set aside and the note says so. Data in inc/data/infancy.json, merged by injil_help_gospel_woven_sections() between Thomas and the substitution witnesses.
* Did the Qur'an borrow its stories? (/resources/borrowing/): the charge stated fairly, the parallels with the infancy gospels and where they stop, the question of a route, what can be conceded, and what would count as evidence.
* Manuscripts of the extracanonical gospels (/resources/manuscripts/, pattern manuscripts-table): what survives of Thomas, the infancy gospels and the others, in what language, and when it was copied.
* The pillar page (/the-islamic-dilemma/) keeps its four answers, its objection and reply, its link to the secular-form page and its six questions, and adds from the study Reconsidering the "Islamic Dilemma": where the argument came from (Shamoun, Wood, Pfander, Istifan Ward), the four substitutions it rests on, two further answers (the Bible's own textual history; Paul stands outside and the canon is not of one mind), the four registers of the verses on earlier scripture, five more questions (10:94, 3:84, 5:68, circularity, where the Injil is) and a list of sources. The existing answers are extended with the singular Injil, the Peshitta and the Diatessaron, muhaymin in Ibn Kathir and al-Tabari, and the classical scholarship on tahrif (Adang, Reynolds, Schaffner).
* The synoptic problem page says what Q contains, from The Critical Edition of Q.
* Two notes of the narrative corrected: Quirinius (note 55) and Nephthalim (note 66).
* Credits and the source library name Mattison, Patterson and Meyer, the correlation note, Kirby's Early Christian Writings, The Critical Edition of Q and the study on the Islamic Dilemma with the works it rests on.
* Starter content is now 175 pages; the Content tab lists them all.
* The documentation states that the theme is a custom child theme built for one site, The Rightly-Guided Injil at injil.help, and not intended for any other.
= 3.4.0 =
* Theme header: name The Injil, author MENJ (https://menj.blog), Theme URI the GitHub repository. The site title stays The Rightly-Guided Injīl.
* The classical commentaries on Jesus: eight tafsir works (al-Tabari, al-Baghawi, al-Qurtubi, Ibn Kathir, Tanwir al-Miqbas, al-Jalalayn, al-Durr al-Manthur, al-Sa'di) translated in full, with every report and its chain, on the verses that tell the story of Jesus (3:33-64, 4:155-159, 5:110-120, 19:16-37, 21:91, 23:50, 43:57-65, 57:27, 61:6). Published under /quran/commentaries/ and folded into fourteen sections of The Gospel According to Islam as "From the commentaries" blocks. Data in inc/data/tafsir/, builder inc/tafsir.php; credited on the credits page and the source library.
* Two markup tokens for page bodies: "? Question" + answer (FAQ entry, collected into FAQPage structured data) and "[details] Title" ... "[/details]" (a folded block). Block style is-style-fold.
* New page /the-islamic-dilemma/secular-form/: the Islamic Dilemma in its recent secular restatement (two steps, four exits) and the historical-critical reply that grants its first step, answered point by point, with the biblical dilemma the method creates for the Christian; linked from the pillar page and the responses page.
* Basilides: the introduction and note at section 26 now carry the attested facts (his dates, his teachers, the gospel attributed to him by Origen and Jerome, the twenty-four books of commentary, Agrippa Castor's lost refutation, Pseudo-Tertullian on martyrdom) with the Catholic Encyclopedia article cited.
* Kagnue, the display face, now also sets the titles of the section index pages and the home sections and the large numerals.
* Sources of the commentaries: the public-domain Arabic at tafsir.app for six works, greattafsirs.com for al-Jalalayn (the tafsir.app copy clips the end of several verses) and shamela.ws (book 12877) for Tanwir al-Miqbas. Where a commentator's chunk runs past the verses about Jesus, Mary, Zachariah and John (4:160-161, 43:66, 57:26, the tail of 5:109) the build cuts it at the commentator's own heading. About 200,000 Arabic words become about 315,000 English words; the gospel sections that carry the folded commentaries are large (section 2 is about 83,000 words), so a page cache is advisable.
* The Qur'an section index, the composition page, the credits page and the source library point to the commentaries; the source library lists the eight works and Lawson's survey of the commentaries on 4:157.
* Starter content is now 166 pages; the Content tab lists them all.
* readme: install steps shortened to the automatic path, the pattern, block-style and template lists brought up to date, the FAQ and markup tokens documented.
= 3.3.0 =
* Correction: the Basilides note and the crucifixion page no longer say that classical commentators named Simon of Cyrene; none did. The crucifixion page now sets out how the substitute was identified and when: the volunteer disciple and the arresting officer in al-Tabari, Judas in the Gospel of Barnabas, Simon of Cyrene from Basilides in modern apologetics, and the swoon reading from Ghulam Ahmad and Deedat, which the website does not use.
* Three early Christian witnesses to the substitution at the cross are woven into section 26 of The Gospel According to Islam as green-marked passages: the Gospel of Basilides (Irenaeus, Against Heresies 1.24.4: Simon of Cyrene crucified in Jesus's likeness), the crucifixion passage of the Second Treatise of the Great Seth (NHC VII, 2) and that of the Coptic Apocalypse of Peter (NHC VII, 3). In each the laughter attributed to Jesus is set aside, and in the Nag Hammadi texts their docetism and their polemics, with the notes saying so; inc/data/substitution.json, merged with the Thomas sections by injil_help_gospel_woven_sections().
* Al-Faruqi's Divine Transcendence and Its Expression (1983) cited on John (the Semitic sense of the titles and sayings; the Gnostic source of the Logos), Paul of Tarsus against Jesus (the mystery religions and the dying god) and A servant and a messenger (transcendence as the ground of the denials); added to the source library; the Credits page and readme state the arabesque principle behind the ornament.
* Stronger parallax: the lattice, the hero's three layers, the section-banner watermarks and tints, the manuscript plates, the card grids and the footer pattern move at different speeds as the page scrolls. Theme Options > Branding > Parallax depth: Strong, Gentle or Off.
* Structured data rebuilt as one JSON-LD graph per page (inc/schema.php): Organization with logo and sameAs, Person, WebSite with sitelinks search, typed page nodes (WebPage, CollectionPage with ItemList, ProfilePage, ContactPage, SearchResultsPage), BreadcrumbList, Article/BlogPosting with images and word count, Book for the gospel sections, ImageObject licence metadata for every manuscript image, FAQPage wherever there are FAQ items. New Theme Options > SEO fields for the author, profile links and logo.
* Six SEO FAQs on every main page: the pillar page, the measure, the five section indexes and the composition page.
* KFGQPC Hafs is now applied only through the class ih-quran and is reserved for Qur'anic text; ih-ar alone is generic Arabic in Amiri. Every Qur'anic gloss carries ih-quran, dir="rtl" and lang="ar".
* Section index pages carry an overview of the part and a pointer to the next; the corrections log explains how corrections work; the resurrection table has notes on reading it.
* All content is now JSON under inc/data/: the starter pages (pages/*.json), the narrative, the section titles and Introduction, the Qur'anic passages and the Gospel of Thomas sections. The .txt data files and the PHP arrays are gone; the pages render identically.
* The article pages are written in full in place of the earlier outlines: the four gospels, the synoptic problem and the discrepancy index; the six Paul of Tarsus pages; the six Qur'an pages (800 to 1,300 words each, with sources). The timeline runs from 6 BCE to 1985 in four periods; the glossary covers the Arabic, Greek, Hebrew and Syriac terms and the vocabulary of New Testament scholarship; the source library indexes every work cited by kind; About, Contact, Terms, Privacy and Bonus chapters are full pages, and the privacy policy describes the share links.
* Share row under posts and pages: X, Facebook, WhatsApp, Telegram, Reddit, LinkedIn, Bluesky, Threads, Pinterest and LINE, with Copy link and a native share button where the browser allows. Icons from the Minimalist Social Icons Pack as palette-coloured masks. New Theme Options > Sharing tab.
* The default social image is now bundled (assets/images/og-default.jpg) instead of hotlinked from Wikimedia Commons.
* Theme updates rewrite only the starter pages whose text changed and that you have not edited (each page the theme writes carries a hash of its content; an edited page is kept and marked on the Content tab, and only the "Update all pages" button overwrites it), keep no revision for the rewrite, and flush rewrite rules only when permalinks had to be set. Page text is slashed before saving, so backslashes survive. A missing or malformed data file leaves the version unrecorded so the run is retried.
* The Resources section is back on the front page.
* No placeholder content: the corrections log opens with the real record instead of a sample row; the measure states the website's position on alteration; the pillar page's objection, reply, response and two open questions are written; the Objection-and-reply and Gospel-chapter patterns carry worked examples; the unused placeholder cover art is removed; first activation bins WordPress's sample post, page and comment and replaces the default tagline.
* "How this gospel was composed" rewritten in full: the base text, the six-chapter arrangement, the Qur'anic passages set in the story, the notes, the Gospel of Thomas and the measure applied.
* Pages read as one story. Front page: the argument, the books, the man who changed the message, the measure, the gospel restored, the apparatus, then the FAQs; each section carries a Part label. Paul of Tarsus opens with the seven letters, the evidence the rest depends on; the FAQs follow the same order as the site; the Gospels index names the role of the entries that are not one of the four.
* Theme Options page colours follow the Colours tab; badge text and icons use the parchment token instead of white.
* languages/ folder added for translation files; readme corrected on page rewriting.
= 3.2.1 =
* Starter pages now update themselves: after a theme update, the first admin screen load rewrites every starter page from the new text (once per version). A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it. Theme Options > Content also has an "Update all pages from the theme" button.
* Main navigation links no longer underline on hover.
= 3.2.0 =
* The Gospel According to Islam now follows The Narrative of Jesus, Son of Mary: the text in paragraphs rather than numbered verses, grouped into six chapters over the same 27 section pages (/gospel-according-to-islam/1/ to /27/), opening with Al-Fatiha and closing with the Qur'an's own statements on God's oneness. Alham Ahmed's Qur'anic passages stand where they fall in the story, under their own headings, and all 235 notes run in one numbering. Where a note says "note 19" it is now a link to that note on its page.
* Source data lives in inc/data/narrative/ (chapter files and two note files); inc/gospel-islam.php builds the pages. The earlier verse files and the per-chapter Qur'an appendices are removed; the full compilation remains on /quran/passages/.
* Obvious scanning errors in the pasted text were corrected (stray marks, broken references such as Micah 5:2 and Mark 11:1-11, "Bethsaida!"); "Paul" in the notes is now "Paul of Tarsus".
= 3.1.1 =
* Fixes from review: Site Icon instructions for a block theme; the gold label colour now follows the palette; every manuscript image's alt text names its date and holding institution; the Theme Options page loads its styles and remembers the selected tab after saving; the page builder has a lock against creating a page twice; footnote markers work in headings and quotes; short intro and description lines are no longer justified.
= 3.1.0 =
* New ornament layer: star-lattice background, tinted section banners with watermark icons, hero wash, icons on cards, headings and badges, framed manuscript images, patterned footer and a gentle reveal on scroll. Switchable under Theme Options > Branding > Ornament (Rich, Subtle, Off).
= 3.0.0 =
* The compiled Qur'anic passages on Jesus (145 verses with headings and footnotes, inc/data/quran-jesus.txt, inc/quran-jesus.php) sit beside the chapters of The Gospel According to Islam that follow them, and are gathered on /quran/passages/.
* The Gospel According to Islam now uses Dr. Ahmad Shafaat's text (Vantage Press, 1985) as its base: 27 chapters in verse form with the author's notes as numbered footnotes, plus the Introduction. The pages carry only the text and notes; all credits are on the separate Credits page (/credits/), linked from the footer. Source and parsing: inc/data/gospel-islam.txt and inc/gospel-islam.php.
* The earlier Gospel of Thomas sections are carried into the matching chapters (2, 8, 9, 22, 24, 26). Starter content is now 73 pages.
= 2.13.0 =
* New page /resources/responses/: four published articles (Samuel Green, John MacArthur, Entrusted to the Dirt, Stand to Reason) with their claims stated and answered; four new FAQs; cross-links from the Objections page, Resources index and Source library. Starter content is now 49 pages.
= 2.12.0 =
* New objection and reply on the Objections page: the Oasis and McGrath video "The Gospel(s) in Islam and Christianity"; added to the Source library.
* Fix: the two links in the Gospel of Thomas introduction carried a stray backslash and did not work.
= 2.11.0 =
* Thomas sayings that are unclear or beyond the measure are now included in the Gospel According to Islam chapters (70 sayings in all), each with a colour badge: green agrees, blue beyond the measure, gold unclear. The set-aside page now lists only the 44 sayings that conflict with the Qur'an (red) or repeat another (grey).
= 2.10.0 =
* Each Thomas saying used in the Gospel According to Islam now carries a footnote with its canonical parallel and the Qur'anic verse it agrees with (40 sayings).
* New page /gospels/thomas/set-aside/ lists the other 74 sayings, each with the reason it was set aside. Starter content is now 49 pages.
= 2.9.2 =
* The Gospel of Thomas page is now an introduction, like the other four. Its sayings are woven into the chapters of The Gospel According to Islam (1 to 6) where they agree with the Qur'an as the measure, each marked with its saying number and credited to T. O. Lambdin's translation.
= 2.9.1 =
* Bonus epistle moved to /bonus/epistle/ (with a /bonus/ parent page) and annotated with 21 footnotes giving scripture references and editorial notes.
= 2.9.0 =
* New bonus chapter /bonus/epistle/: an English rendering, in Authorised-Version style, of the Malay letter Epistel Kepada Jemaat Paulus.
= 2.8.0 =
* New page /gospels/thomas/: a digest of the 114 sayings of the Gospel of Thomas in our own words, with canonical parallels and credit to T. O. Lambdin's translation. Added to the Gospels index and the Source library.
= 2.7.0 =
* Starter content: 49 pages created on activation, with a Content tab in Theme Options to create any that are missing.
* "Paul" is now "Paul of Tarsus" in the main navigation and footer.
* Body text is justified.
= 2.6.0 =
* New tabbed Theme Options page (Colours, Branding, SEO) under Appearance.
= 2.5.2 =
* Keyword-rich alt text and titles on all manuscript images; default Open Graph image set.
= 2.5.1 =
* Version bump so Git Updater offers 2.5.0 changes.
= 2.5.0 =
* "Answers" and "Short answers" renamed "FAQs" in the header, footer, patterns and docs (the page slug stays /answers/).
* Brandmark added to the footer.
* New screenshot.

== Upgrade Notice ==

= 3.71.1 =
Upload the whole theme, then press "Update all pages from the theme".

= 3.71.0 =
One new Journal post, scheduled for 26 Jan 2027. Upload the whole theme, then press "Update all pages from the theme" for its image.

= 3.70.1 =
Six display fixes. Upload the whole theme. No page update is needed.

= 3.70.0 =
New design for quotations and verses. Upload the whole theme. No page update is needed.

= 3.69.0 =
Numbered and linked pseudepigrapha. Upload the whole theme, then press "Update all pages from the theme".

= 3.68.0 =
New typography for posts and pages. Upload the whole theme. No page update is needed.

= 3.67.0 =
A new design for notes and links. Upload the whole theme, then press "Update all pages from the theme" for the citation styling.

= 3.66.0 =
Pullquotes in every article. Replace the whole theme folder, then open any admin screen once so the articles update.

= 3.65.3 =
A corrected privacy policy. Replace the whole theme folder, open any admin screen once, then check that the page is published.

= 3.65.2 =
Wording of links. Replace the whole theme folder, then open any admin screen once so the pages update.

= 3.65.1 =
Wording of links. Replace the whole theme folder, then open any admin screen once so the pages update.

= 3.65.0 =
Lighter fonts and better search descriptions. Replace the whole theme folder, then open any admin screen once so the page descriptions update.

= 3.64.3 =
Two new links on the Islamic Dilemma page. Upload the whole theme; the page updates on the first admin load unless you edited it. An edited page is kept; "Update all pages from the theme" gives it the new text.

= 3.64.2 =
A slimmer chapter art band. Upload the whole theme. No page update is needed.

= 3.64.1 =
The chapter art picture now ships with the theme. Upload the whole theme. No page update is needed.

= 3.64.0 =
Optional chapter art. Upload the whole theme, upload your picture to the Media Library and paste its address under Theme Options > Reading > Chapter art. No page update is needed.

= 3.63.0 =
The Basmala above the Introduction. Upload the whole theme, then press "Update all pages from the theme" to apply it to the saved page.

= 3.62.1 =
Quotations added to one Resources page. Upload the whole theme, then press "Update all pages from the theme" to apply them to the saved page.

= 3.62.0 =
A new Resources page. Upload the whole theme, then press "Update all pages from the theme" to create it.

= 3.61.0 =
A redesigned Sitemap, a new date format and a longer corrections log. Upload the whole theme, then press "Update all pages from the theme" to refresh the corrections page.

= 3.60.8 =
Two new sections on the Gospel of Thomas page. Upload the whole theme, then press "Update all pages from the theme" to apply them to the saved page.

= 3.60.7 =
Two new notes on the gospel pages. Upload the whole theme, then press "Update all pages from the theme" to apply them to saved pages.

= 3.60.6 =
Shorter footnotes and one new note on the gospel pages. Upload the whole theme, then press "Update all pages from the theme" to apply them to saved pages.

= 3.60.5 =
A shorter footnote and a height cap on footnote tooltips. Upload the whole theme, then press "Update all pages from the theme" to apply the shorter note to saved pages.

= 3.60.4 =
A wording fix on the gospel and bonus pages. Upload the whole theme, then press "Update all pages from the theme" to apply it to saved pages.

= 3.60.3 =
Small wording changes on five pages. Upload the whole theme, then press "Update all pages from the theme" to apply them to saved pages.

= 3.60.2 =
Wording change on several pages. Upload the whole theme, then press "Update all pages from the theme" to apply it to saved pages.

= 3.60.1 =
One question comes off the commentaries page. Upload the whole theme, then press "Update all pages from the theme" to remove it from the saved page.

= 3.60.0 =
A chapter list appears beside each gospel section. It is on by default and can be switched off under Theme Options > Reading. Upload the whole theme.

= 3.59.0 =
Two new reading features, both on by default and both switchable under Theme Options > Reading. Upload the whole theme.

= 3.58.3 =
The Journal posts gain tags. Upload the whole theme.

= 3.58.2 =
A style fix for full-width pictures. Upload the whole theme.

= 3.58.1 =
Five runs of stacked footnote numbers in the narrative are now single notes, so later notes are renumbered. Upload the whole theme.

= 3.58.0 =
A new page, Synoptic parallels, is written from the first admin load. Upload the whole theme.

= 3.57.1 =
The Read Full Article button now uses the theme's colours and shape unless you chose another scheme. Upload the whole theme.

= 3.57.0 =
The Journal list has a new lead layout. The Journal page template gained a featured image: a saved copy in the Site Editor keeps your version until you reset it. Upload the whole theme.

= 3.56.0 =
Single posts gain a More in this topic list. The single post template changed: if you edited it in the Site Editor, reset it to take the new one. Upload the whole theme.

= 3.55.0 =
Long posts now fold behind a Read Full Article button by default. Switch it off under Theme Options > Reading if you do not want it. Upload the whole theme.

= 3.54.3 =
Google Scholar tags now print on sites that run an SEO plugin. Upload the whole theme.

= 3.54.2 =
Three small fixes to Bible reference links. Upload the whole theme.

= 3.54.1 =
Bible reference links are stricter and have fuller names for screen readers. Upload the whole theme.

= 3.54.0 =
A Cite this page box now appears under pages and posts by default. Switch it off under Theme Options > Academic if you do not want it. If you run the Abstract Box, CitePress or Endmark plugin, the theme steps aside for that one.

= 3.53.0 =
Cited Bible verses now link to thebible.exposed. Upload the theme; switch it off under Contextual links if you do not want it.

= 3.52.4 =
One new link on the Islamic Dilemma page. Upload the theme; the page updates on the next admin screen load unless you edited it.

= 3.52.3 =
More profile networks. The Credits page text now names Scribd with LinkedIn under Font Awesome; edit the live page if you add a Scribd link. Upload the theme.

= 3.52.2 =
The drop cap frame is now a pointed arch. Upload the theme.

= 3.52.1 =
The drop cap is now an eight-pointed star, and there is a blackletter choice. Upload the theme.

= 3.52.0 =
Needs PHP 8.4. Text now fills the page width. Deactivate Endmark, Footnotes Made Easy, WPS Hide Login and HrefMaster if you use them; the theme now does their work. Upload the theme.

= 3.51.16 =
FAQs become an accordion. Upload the theme; a copy of the FAQ page you edited is kept as it is until you use Update all pages from the theme.

= 3.51.15 =
CSS fix for the front-page section heads at 1200px and wider. Upload the theme.
= 3.51.6 =
Nothing to do. Upload the whole theme and clear the page cache.
= 3.51.1 =
Upload the whole theme. Three pages move to /quran/ with no redirect; an unedited copy at the old address goes to the Trash on the first admin load. Update any link you made to the old addresses.
= 3.51.0 =
Upload the whole theme. Two pages are created and one is refreshed from the first admin load; a page you edited is kept.
= 3.50.1 =
Upload the whole theme. The same-God page refreshes from the first admin load; a page you edited is kept.
= 3.50.0 =
Upload the whole theme. One page is created and one is refreshed from the first admin load; a page you edited is kept.
= 3.49.0 =
 Upload the whole theme. One page is created and four are refreshed from the first admin load; a page you edited is kept.
= 3.48.0 =
Upload the whole theme. The Glossary refreshes from the first admin load; a page you edited is kept.
= 3.47.0 =
Upload the whole theme. The Journal entries take their plates from the first admin load, and the images copy into the Media Library six at a time; an entry you edited is kept.
= 3.46.1 =
Upload the whole theme. The Ebionites page refreshes from the first admin load; a page you edited is kept.
= 3.46.0 =
Upload the whole theme. The page on the Qur'an and the infancy gospels refreshes from the first admin load; a page you edited is kept.
= 3.45.0 =
Upload the whole theme. Four pages refresh from the first admin load; a page you edited is kept.
= 3.44.1 =
Upload the whole theme. Pages built from patterns gain their extra plates and eight gospel-section pages refresh from the first admin load; a page you edited is kept.
= 3.44.0 =
Upload the whole theme. One Journal post is added from the first admin load.
= 3.43.1 =
Upload the whole theme. The Acts and Galatians page refreshes from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.43.0 =
Upload the whole theme. The Acts and Galatians page refreshes from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.42.0 =
Upload the whole theme. Page text is now justified and hyphenated by default. Switch it off under Theme Options > Reading if you prefer ragged text. If you run the Auto Justify Content plugin, deactivate it.
= 3.41.0 =
Upload the whole theme. The Glossary refreshes from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.40.0 =
Upload the whole theme. Eleven pages refresh from the first admin load, and the new images are copied into the Media Library six per admin screen load.
= 3.39.0 =
Upload the whole theme. Fifteen pages refresh from the first admin load, and the new images are copied into the Media Library six per admin screen load.
= 3.38.5 =
Upload the whole theme. Nothing else to do. Under Theme Options, Content you can now see what the next update would do and what the last ones did.
= 3.38.4 =
Upload the whole theme. Three Journal posts are scheduled and four pages (the glossary, responses, timeline and source library) are rewritten from the theme from the first admin load (edited pages are kept).
= 3.38.3 =
Upload the whole theme. Nothing else to do.
= 3.38.2 =
Upload the whole theme. Nothing else to do.
= 3.38.1 =
Upload the whole theme. Nothing else to do.
= 3.38.0 =
Upload the whole theme. One new page is created and the Resources index refreshes from the first admin load.
= 3.37.0 =
Upload the whole theme. Optional: add a Pexels API key under Theme Options > Content.
= 3.36.1 =
Upload the whole theme. Nothing else changes.

= 3.36.0 =
Upload the whole theme. Nine pages refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.35.0 =
Upload the whole theme. The Glossary refreshes from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.34.0 =
Upload the whole theme. The Glossary and two Qur'an pages refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.33.0 =
Upload the whole theme. The pages with new images refresh from the first admin load, and the images copy into the Media Library six at a time over the next admin loads. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.32.0 =
Upload the whole theme. Pages are narrower by default; a site saved on full width moves to the reading column once. Two new pages are written from the first admin load.
= 3.31.0 =
Upload the whole theme. The Glossary and Objections pages refresh from the first admin load and gain a contents list. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.30.0 =
Upload the whole theme. The Aḥmad page refreshes from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.29.0 =
Upload the whole theme. The Glossary and the Aḥmad page refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.28.0 =
Upload the whole theme. The Glossary and two Islamic Dilemma pages refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.27.0 =
Upload the whole theme. The Glossary and two Qur'an pages refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.26.0 =
Upload the whole theme. The Glossary and the Aḥmad page refresh from the first admin load. A page you have edited is kept; Theme Options > Content > Update all pages from the theme replaces it.
= 3.25.10 =
Upload the whole theme. On a site in a subfolder, also put a copy of assets/images/favicon.ico in the domain root folder (or, with a Site Icon set, that icon as favicon.ico); otherwise nothing to do.

= 3.25.9 =
Upload the whole theme. Open one admin screen so the error pages are written again with the icon.

= 3.25.8 =
Documentation only. Upload the whole theme. On Nginx, update the theme rule in the server block from README.md.

= 3.25.7 =
Upload the whole theme, the inc/data folder included, then open any admin screen. The old commentary addresses redirect again.

= 3.20.0 =
Remote plates are now opt-in. A plate with no Media Library copy is hidden until the copy is made, a few files per admin screen load. Switch on Theme Options > Content > Load plates from Wikimedia Commons and Pexels to show them from the source meanwhile.

== Copyright and licences ==
The Injil, Copyright 2025-2026 its author, as named in the style.css header. Distributed under the GNU General Public License v3 or later; the full text is in the LICENSE file. Its parent, Twenty Twenty-Five, is GPLv2 or later, by the WordPress team.

Scripts and styles: the theme's own (assets/css, assets/js), GPLv3 or later, unminified. It uses jQuery, Iris and wp-color-picker as WordPress registers them and bundles no third-party library.

Fonts (assets/fonts), each under its own licence:
* EB Garamond (Georg Duffner, Octavio Pardo), Amiri (Khaled Hosny) and UnifrakturCook (j. 'mach' wust, Peter Wiegel): SIL Open Font License 1.1, licence files OFL-EBGaramond.txt, OFL-Amiri.txt and OFL-UnifrakturCook.txt beside them. UnifrakturCook is served unmodified.
* Noto Naskh Arabic and Noto Sans Cuneiform (The Noto Project Authors, https://github.com/notofonts): SIL Open Font License 1.1, stated in the font files.
* Evangelion CPA (The Evangelion CPA Project Authors, https://github.com/typiconman/Evangelion-CPA): SIL Open Font License 1.1.
* EB Garamond, Amiri, Noto Naskh Arabic, Noto Sans Cuneiform and Evangelion CPA are served as WOFF2 conversions of the original files, with no glyph removed.
* Special Elite (Astigmatic): Apache License 2.0, stated in the font file.
* KFGQPC HAFS Uthmanic Script (King Fahd Glorious Qur'an Printing Complex): free use and distribution, no modification; KFGQPC-Hafs-Uthmanic-LICENSE.txt beside it. Served as a WOFF2 conversion by the owner's decision of 26 October 2026.
* SBL Greek, SBL Hebrew and SBL BibLit (John Hudson, Tiro Typeworks, for the Society of Biblical Literature): the SBL font EULA, free for non-commercial use.
* Sabon Next LT (Linotype, Monotype) and Kagnue (Youthlabs Studio): commercial, licensed to the site owner.
* Dubidam Arabic (NamelaType): free personal-use licence per its metadata; a web licence is the site owner's to hold.
* Arslan Wessam (Arslan, Dev-Point.com), Ferments (Haksen Studio), Estrangelo Edessa (Beth Mardutho) and Angel (JuliaL, freeware; Angel-README.txt beside it): free to use as their authors publish them.

Images: assets/brandmark.svg, assets/images/divider.svg, assets/images/arrow-next*.webp and the icons in assets/icons are the theme's own, GPLv2 or later. assets/images/lanat-allah.svg is outlined from Dubidam Arabic. The default social image, assets/images/og-default.jpg, is the Birmingham Qur'an manuscript, public domain. The plates listed in inc/data/images.json and in the patterns are public domain or CC0 from Wikimedia Commons, Pexels photographs under the Pexels License, Pixabay photographs under the Pixabay Content License, and one CC BY 2.0 photograph (Richard Mortel); each caption carries its credit and source.

== Credits ==
Canon history: Samuel Davidson, The Canon of the Bible: Its Formation, History, and Fluctuations (3rd revised ed., New York: Peter Eckler, 1877; Project Gutenberg eBook 30132), a public-domain work cited by page for what each Father, council and manuscript said about the lists of books. Its dates for the gospels have been revised since and the site does not use them.
Abstract box, citations and the fuller end mark: inc/abstract-box.php, inc/citepress.php and inc/endmark.php adapt the owner's own Abstract Box 2.2.9, CitePress 3.0.1 and Endmark 4.4.0 plugins (GPL). End mark, footnote tooltips, hidden log-in address and hreflang tags: inc/endmark.php, inc/footnote-tips.php, inc/hide-login.php and inc/hreflang.php adapt the behaviour of the Endmark, Footnotes Made Easy, WPS Hide Login and HrefMaster plugins (all GPL). Pexels client: inc/pexels.php follows the request in Pexels' official JavaScript client (MIT licence). Justified text: assets/css/justify.css and inc/justify.php adapt the owner's Auto Justify Content plugin (GPL). Contents list: the [auto_toc] shortcode follows the interface of Ikram Hawramani's WordPress Table-of-Contents Shortcode Done Properly (MIT licence, 2025). The code is the theme's own.
Share and profile icons (assets/icons/social/): Minimalist Social Icons Pack 2.8, GPL; the profile row adds Instagram, YouTube, TikTok, Mastodon, GitHub, Substack and 29 more networks from the same pack. The LinkedIn and Scribd icons originate from Font Awesome Free (https://fontawesome.com), CC BY 4.0; the credit is carried on the Credits page. The brand marks remain trademarks of their owners. assets/icons/share.svg and link.svg are the theme's own.
Default social image: Birmingham Qur'an manuscript (Cadbury Research Library, University of Birmingham), public domain, via Wikimedia Commons.
The classical commentaries (inc/data/tafsir/): English renderings prepared for this website from the public-domain Arabic texts of al-Tabari, al-Baghawi, al-Qurtubi, Ibn Kathir, Tanwir al-Miqbas, al-Jalalayn, al-Durr al-Manthur and al-Sa'di as published at tafsir.app, greattafsirs.com and shamela.ws; the modern editors' apparatus is not translated. Released with the theme under its licence; no second translator has checked them, and the Arabic source is named on every page.
The Gospel According to Islam: text and notes by Ahmad Shafaat (New York: Vantage Press, 1985), used as the base text of this website's gospel. Spelling and scanning errors in the supplied text were corrected; the Gospel of Thomas sections and their notes were added by this website. Gospel of Thomas saying numbers follow the standard edition; the summaries are the website's own, prepared from T. O. Lambdin's translation in The Nag Hammadi Library in English (Brill, 1988).

== Design ==
After Ahmad Shafaat, The Gospel According to Islam (Vantage Press, 1985): chapter-and-verse layout, verse numbers in the margin, rubric-red chapter heads, notes beside the text. Palette: parchment, ink, Qur'anic green, rubric red, gold, lapis.
The ornament layer follows Ismail al-Faruqi, Divine Transcendence and Its Expression (ABIM, Kuala Lumpur, 1983), pp. 28-32: stylisation and geometry as the refusal to let anything in nature stand for the divine, and the endlessly repeating pattern as the expression of God's inexpressibility. Hence the eight-pointed star lattice, the line icons, and no figurative image of anything sacred; the only pictures are manuscripts.
