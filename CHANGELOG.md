# Changelog

All notable changes to The Injil theme. The `Changelog` section of `readme.txt` mirrors this file; `UPGRADING.md` says what each release means for an existing site. Versions follow `Version:` in `style.css` and the tag on `main`.

## 3.71.1

- Fixed: section 19 (the rich man) quotes Qur'an 5:72 and 5:73 twice and gave both copies the same anchor. The first copy alone is anchored. `tests/schema-graph-test.php` now fails on a repeated id on any starter page.

## 3.71.0

- Added: the Journal post "Not in me but in him who sent me", on Jesus as the one sent in John's gospel, dated 26 Jan 2027 so that it publishes on that day. Papyrus 66 is its image.

## 3.70.1

Faults found in an audit of the live site.

- Fixed: the parallax moved home page cards up and down in turn until they covered each other. Cards no longer move.
- Fixed: small gold text on the green hero and footer had a contrast of 2.98:1. It now uses the gold tint.
- Fixed: the contextual linker linked "injil" inside "injil.help". A phrase that is part of a domain name is left alone.
- Fixed: a short paragraph with a drop cap let the next heading wrap beside the initial.
- Fixed: the labels and glosses of the open phone menu sat at different indents, and the entries ran off the left edge.
- Fixed: the breadcrumb and the section list were justified, with wide gaps on phones.
- Fixed: a citation gave the account's log-in name as the author. The site name is used when the account has no name of its own.

## 3.70.0

Quotations and verses.

- Added: `inc/quotations.php`, `assets/css/quotations.css`, `assets/js/quotations.js` and the option `quotations` (Theme Options > Reading > Quotations and verses, default on). All rules sit under `body.ih-qv`, on single posts and pages, not the front page.
- Changed: verse numbers are old-style figures, rubric for the gospel and lapis for Qur'an references, in place of the pills.
- Changed: on a page where each verse has its own line, such as the Qur'an passages and the Gospel of Thomas, the number hangs in the margin.
- Changed: a quotation stands under a large rubric mark, ink italic, with its source on its own line in small capitals.
- Changed: a Qur'anic verse shown in Arabic with its translation is framed in gold with a star at each corner.
- Added: a small "Greek" tag before Greek words in the running text.

## 3.69.0

Pseudepigrapha numbered and linked like the canonical texts.

- Changed: in the 27 sections, each passage from the Gospel of Thomas, the infancy gospels, the early writings and the substitution witnesses carries the next verse number of its page and an anchor named after its source (`#thomas-79`, `#infancy-james-4`). The label of a Thomas saying links to its translation.
- Changed: each saying on the two Gospel of Thomas pages is numbered at `#saying-N`.
- Changed: the bonus epistle is set in numbered, anchored verses.
- Added: citations such as "Thomas 79", "saying 3", "Protevangelium of James 4" or "1 Clement 13:2" link to the passage (`inc/pseudepigrapha.php`), under the same setting as Bible references. A passage the website does not carry is not linked.
- Added: the number a link leads to is lit; `tests/pseudepigrapha-test.php`.

## 3.68.0

Typography and colour.

- Added: `inc/typography.php`, `assets/css/typography.css`, `assets/js/typography.js` and the option `typography` (Theme Options > Reading > Typography and colour, default on). All rules sit under `body.ih-ty`, on single posts and pages, not the front page.
- Changed: page titles in Kagnue over a double rule; second-level headings in italic with the star; third-level in small capitals; fourth-level in red italic.
- Changed: claim labels are ruled small capitals in place of pills.
- Changed: quotations carry a lapis rule in place of the tinted box; comparison tables are hairline-ruled with small-capital headings; a plain section break is a gold rule with the eight-pointed star.
- Changed: BCE, CE and AH are set in small capitals.
- Unchanged: the text face (Sabon), the parchment colour and the text width.

## 3.67.0

The scholarly apparatus.

- Added: `inc/apparatus.php`, `assets/css/apparatus.css`, `assets/js/apparatus.js` and the option `apparatus` (Theme Options > Reading > Scholarly apparatus, default on). All rules sit under `body.ih-ap`.
- Changed: note numbers are rubric red in the text face, add no line spacing and have a 24px target.
- Changed: the note beside a number is a square slip with a gold rule, a pointer and the note's number; a long note says to select the number to read it in full.
- Changed: margin notes are cut to about five lines and open on pointing or focus, joined to their number by a gold thread.
- Changed: the list of notes has a double rule, a small-capitals heading, rubric numbers, a column rule and a "↑ text" link that shows the sentence the reader left.
- Changed: links in the text have a gold rule that thickens on pointing; Bible references are ink over lapis dots; links to other websites carry an arrow.
- Changed: the authors of the books cited in the narrative's notes are set in small capitals and the titles in italic.

## 3.66.0

Pullquotes.

- Added: a pullquote in each of the 52 articles, a sentence of the article word for word with its main phrase marked. The page markup has a new line, `[pull] sentence`, which writes a Pullquote block.
- Changed: the Pullquote block is a green plaque with the star lattice, the colour wash and the fine gold frame of the front-page cover, and a gold eight-pointed star on its top edge (`assets/css/pullquote.css`, `inc/pullquote.php`). It follows the site's colours and the Ornament option.
- Changed: a pullquote that repeats a sentence of its article is hidden from screen readers and search snippets, so the sentence is read once.
- Fixed: a sentence on Pfander's Balance of Truth that granted force to one of his arguments.
- Added: `tests/pullquote-test.php`.

## 3.65.3

- Fixed: the privacy policy said the website has no analytics or advertising. It now names Google Analytics and Google AdSense, which the site loads through the Site Kit plugin, with their cookies and the ways to refuse them. It also covers Google's consent tool, the log of failed log-ins and the saved reading settings.

## 3.65.2

- Changed: links to apostleofdoom.org name the article alone, in the running text and on five front-page cards, whose label now reads "The case in full". The links are the same.

## 3.65.1

- Changed: links to bestofislam.org name the article alone. The site's name is gone from the running text of the pages and from four front-page cards, whose label now reads "Answer". The links are the same.

## 3.65.0

Lighter fonts and clearer search results, from the search audit of 24 Dec 2026.

- Changed: EB Garamond, Amiri, Evangelion CPA, Noto Naskh Arabic and Noto Sans Cuneiform are served as WOFF2 (1.8 MB, from 5.0 MB). Glyphs, character maps and layout tables are unchanged. Six live pages measured in Chromium with the new files load 1.3 to 2.7 MB of fonts, from 4.6 to 5.7 MB.
- Changed: the body and heading font stacks no longer name SBL BibLit (1.6 MB), which every page downloaded for letters such as ḥ and ʿ. EB Garamond supplies them.
- Changed: the Greek glosses in the menus and buttons are set in EB Garamond, so SBL Greek (1.1 MB) loads only on pages with running Greek text.
- Changed: 20 pages whose description was under 70 characters have a full one, as do the Introduction and the short section pages of The Gospel According to Islam. The parts of a long commentary carry their part number in the description.
- Changed: short titles for the FAQs, the measure and the signs page name their subject in search results.
- Added: descriptions for the four Journal categories (`categories` in `inc/data/text.json`). A description written in WordPress comes first.
- Changed: tag archives are `noindex, follow` and stay out of the sitemap, with and without Rank Math.
- Added: `tests/seo-test.php`.

## 3.64.3

Links to the full Muslim reply on islamicdilemma.info.

- Changed: the Islamic Dilemma page (`inc/data/patterns/islamic-dilemma-page.json`) ends its closing note with a link to `https://islamicdilemma.info/muslim-response/`, and its Sources entry for *Reconsidering the "Islamic Dilemma"* links to the same page.

## 3.64.2

Chapter art kept clear of the text.

- Changed: the band is about a third lower (3.25 to 5 rem), its ends fade out and a double rule frames it, so it reads as a manuscript border. It sits in its own row above the text, never behind or over it, and takes no clicks.

## 3.64.1

The chapter art picture is part of the theme.

- Added: `assets/images/tilework.webp` (1600 px, WebP) ships with the theme, so the band shows at once.
- Added: the option `chapter_deco` (on or off, default on). `chapter_deco_image` now sets another picture and is optional.

## 3.64.0

Chapter art.

- Added: an optional decorative band of tilework above the Introduction and the 27 sections of The Gospel According to Islam (`inc/chapter-deco.php`, `assets/css/chapter-deco.css`). Each page shows a different part of one picture. The band is hidden from screen readers and from print.
- Added: the option `chapter_deco_image` (Theme Options > Reading > Chapter art), the address of a picture in the Media Library. With no address nothing shows.
- Not in the theme: the picture is a stock photograph whose licence does not allow passing the file on, and the theme is a public repository, so the file stays out of it.

## 3.63.0

The Basmala.

- Added: the Basmala in Naskh calligraphy above the running head of the Introduction to The Gospel According to Islam. The page markup has a new token `[basmala]`; `assets/images/basmala.svg` is used unchanged as a CSS mask in `style.css` (`.ih-basmala`), so it takes the text colour. The aria label is `markup.basmala` in `inc/data/text.json`.
- Credit: the file is by baba66, German Wikipedia, 22 Mar 2006, under cc-by-sa 2.0 de and the GFDL. It is a separate asset and is credited on the credits page.

## 3.62.1

Quotations on the classical scholars page.

- Added: a short quotation from this website's own English translation under twelve arguments on `/resources/classical-scholars/`, each followed by the work, volume and page. Every quotation was checked as an exact passage of the translation in the research workbook.

## 3.62.0

Classical Muslim scholars on the Gospels.

- Added: the page `/resources/classical-scholars/`. It takes the arguments about the Gospels and ʿĪsā that four or more of nine classical Muslim scholars made (ʿAbd al-Jabbār to Turmeda), in this website's own words, with the Gospel passage, the volume and page of each edition and a list of the editions. Short title "Classical scholars: the Gospels" in `inc/data/seo-titles.json`. The Resources section page points to it.
- Not used: translations in the research workbook (their terms are not known), withdrawn records, and the one passage the workbook marks as unrecovered.

## 3.61.0

The Sitemap, dates and the corrections log.

- Changed: the Sitemap page shows a jump bar and a card for each section (Start here, the six sections, the Journal, About this website), each with a count and a line on every page, in the manner of the grouped sitemaps of large sites. Built when the page loads by `inc/sitemap.php`; `assets/css/sitemap.css`.
- Changed: dates shown to readers use `j M Y` (1 Jan 2020) in the templates and in the Journal meta rows.
- Changed: the corrections log shows each date once, as a heading row over the corrections of that day, and lists the corrections of 19 and 20 December 2026.

## 3.60.8

Two sections on the Gospel of Thomas page.

- Added: "Early mentions" (Origen, Cyril of Jerusalem) and "Is it a Gnostic gospel?" (the dispute over the label, after Williams, King and Brakke), with what Thomas says of salvation and the kingdom set against the Qur'an. Three sources added to the page.

## 3.60.7

Notes on characters the Qur'an does not name.

- Added: note 48 on Pontius Pilate (with Caiaphas and Herod Antipas) and note 104 on Judas Iscariot and the unnamed disciples. Joseph already has note 34. Later notes move up, so the narrative has 233 notes.
- Fixed: the composition page sent readers to the wrong note for the two datings of the baptism; it now says note 51.

## 3.60.6

Shorter footnotes and a note on Mary Magdalene.

- Changed: thirty narrative notes that ran past 800 characters (among them 3, 8, 28, 39, 51, 81, 181 and 187) keep their sources and arguments in fewer words. The longest is now about 1,250 characters.
- Added: note 217, on the speculation that Mary Magdalene was the wife of Jesus, with its sources (the Gospel of Philip, the Jesus's Wife fragment and its exposure as a forgery, Holy Blood, Holy Grail, The Da Vinci Code) and the answer. Later notes move up by one, so the narrative has 231 notes.

## 3.60.5

A shorter Qur'an 61:6 note.

- Changed: narrative note 27 ran to about 2,900 characters and filled the screen as a tooltip. It now keeps the Isaiah 9:6 and Qumran argument and states the three expected figures in two sentences, with the references. The note is about 1,070 characters.
- Changed: a footnote tooltip is capped at 18rem (60% of the screen height) and fades at the foot. The full note stays in the list at the end of the page.

## 3.60.4

A capital pronoun means God.

- Fixed: "He", "His", "Him" and "Himself" for Jesus, John and other people are lowercase in `narrative.json` (the three reports in section 27, "he hath a demon", "he hath said it", "he that hath a purse" and others) and in the bonus chapter to the Galatians. The heading "Jesus and his followers" and the matching line on the composition page follow. Capitals stay where the pronoun is God, and at the start of a sentence.
- Not changed: titles of books ("Jesus and His Teachings") and the translated tafsir reports, which keep their authors' wording.

## 3.60.3

A style pass over the site text.

- Changed: wording on the Qur'an, Paul, pillar and Journal pages. Phrases that pointed at unnamed scholars ("some scholars read", "a question scholars argue", "scholars have sorted") now state the claim directly, and the excerpt of "Did Nicaea choose the books?" no longer opens with a denial.
- Checked, no change needed: contractions, em dashes, the banned vocabulary and the stacked-opening and triad sweeps found nothing in the authored text. The hits for "rich", "journey", "boast" and "Testament" are literal uses (the rich man, a journey, a boast answered, the New Testament).

## 3.60.2

The base text is credited where credit belongs, and not repeated.

- Changed: the author of the base text is no longer named in the running text of the gospel contents page, the site page, the bonus page, the Qur'an page, the corrections log, three notes of the narrative, `readme.txt` and the theme description. He stays on the credits page, the composition page, the bibliography and the schema author.
- Fixed: the note counts on the gospel pages now say 230, as the narrative has had since 3.58.1.

## 3.60.1

One question fewer on the commentaries page.

- Removed: the question "Why are there no Shia commentaries?" and its answer, from `index_after` in `inc/data/text.json`.

## 3.60.0

A chapter list beside each gospel section.

- Added: section side navigation (`inc/section-nav.php`, `assets/css/section-nav.css`). Each of the 27 sections of The Gospel According to Islam lists the 4 to 6 sections of its chapter beside the text, marks the current one (`aria-current="page"`) and links to all 27. It is built on the server from `narrative.json` and added through the `the_content` filter, so the saved pages do not change and it works without JavaScript. From 1000px it is a sticky column on the left; below that it sits above the text. Option `section_nav`, default 1.
- Changed: margin notes stand down on these pages, where the chapter list and the Bible columns already share the width.
- Added: `tests/section-nav-test.php`.

## 3.59.0

Notes in the margin, and a reading comfort button.

- Added: margin notes (`inc/margin-notes.php`, `assets/js/margin-notes.js`, `assets/css/margin-notes.css`). From 1100px each footnote is copied into the right-hand margin beside the paragraph that cites it, stacked so none overlaps, and the number lights its note on hover or focus. Below 1100px, in print and without JavaScript nothing changes: the list under "Notes" stays the note. The tooltip stands down while a margin note shows. Option `margin_notes`, default 1.
- Added: a reading comfort button (`inc/reading-controls.php`, `assets/js/reading-controls.js`, `assets/css/reading-controls.css`). A fixed "Aa" button on posts and pages opens a panel with 5 text sizes, 3 line spacings and Reset. The choice is kept in `localStorage` under `ih-rc`, applied from the head before the first paint, and never sent anywhere. Only the body text changes. Option `reading_controls`, default 1.

## 3.58.3

The Journal posts get tags.

- Added: each of the 12 posts carries 6 or fewer lowercase tags in `posts.json`, set with the post and added to any tags you made yourself. `tests/journal-test.php` fails on an entry with no tags, more than 6, a repeat, or a tag that is not lowercase words.

## 3.58.2

Full-width pictures keep their shape.

- Fixed: a picture with no paragraph after it (the manuscript at the head of each section of the Gospel according to Islam, among others) was stretched to the full width at a fixed 320px height, so a tall image shrank into the middle of a wide, empty frame. It now keeps its own proportions, up to 380px high, set at the left with its caption beside it on the right (`style.css`).

## 3.58.1

One footnote number to a statement.

- Fixed: "Protevangelium of James 4" on the resources page no longer links to the Epistle of James. A reference written "Protevangelium of James N" is never linked.
- Added: `tests/footnote-rule-test.php` and a fixed rule in `SSOT.md`: one footnote number to one statement.
- Fixed: the narrative carried runs of footnote numbers after one statement (2, 3, 4; 13, 14; 20, 21, 22; 225, 226; 231, 232). Each run is now one note under one number, and the later notes are renumbered, 237 notes becoming 230. Cross-references between notes follow the new numbers.

## 3.58.0

A table of the passages the four gospels share.

- Added: the page /gospels/synoptic-parallels/, 361 passages in 18 sections from the prologue to the endings, each with its place in Matthew, Mark, Luke and John. Every reference links to the text on thebible.exposed. The tables scroll sideways on a phone, an index of sections sits at the top, and printing shows the tables only.
- Added: the shortcode `[synoptic_parallels]` (`inc/synoptic.php`, data in `inc/data/synoptic.json`, style in `assets/css/synoptic.css`).
- Added: `tests/synoptic-test.php`.
- Changed: the starter pages are now 188. The synoptic problem page and the new page link to each other in the Read next row.

## 3.57.1

The read more gate wears the theme.

- Changed: a new colour scheme, Theme, is the default for the read more gate. Its button is the theme's own: Qur'anic green on parchment, deep green on hover, a pill, with the fade in the parchment colour. The Automatic, Light, Dark and Custom schemes remain. A site that already saved the Reading settings keeps the scheme it chose.
- Changed: the gate button takes the theme button's padding and weight.

## 3.57.0

The Journal list gets a lead layout.

- Changed: on screens 900 pixels wide and more, the first page of the Journal list (the Journal page, the posts page and the archives) puts the newest entry large and centred beside a stack of two, then the rest in threes, with hairlines between and a heavy rule under the page title. Later pages and narrow screens keep the boxed cards. One entry fills the width; two give the lead and one side entry. (`assets/css/journal.css`)
- Added: the post's featured image above each entry in the Journal page template (`templates/page-journal.html`). An entry without one shows none.

## 3.56.0

A single post reads more like a journal article.

- Added: "More in this topic" under a post (`[injil_help_more_in_topic]` in `templates/single.html`, markup in `inc/article.php`, styles in `assets/css/article.css`). It lists up to three more posts from the first category, newest first, with the date, under a heavy rule. Nothing prints when the category has no other post.
- Changed: the title of a single post is larger and balanced across lines, and a short rule joins the date to the rest of the byline (`assets/css/journal.css`).
- Added: `tests/more-in-topic-test.php`.

## 3.55.0

A read more gate for long posts.

- Added: `inc/read-more.php`, `assets/css/read-more.css` and `assets/js/read-more.js`. A long post shows its opening, fades the rest and offers a "Read Full Article" button. The whole text stays in the HTML the server sends, so search engines and AI crawlers read all of it. Without JavaScript, without CSS `:has()` support and when printing, the article shows in full. A footnote link, an anchor link or tabbing below the fold opens it, and a post that barely passes the fold opens at once.
- Added: a card in Theme Options > Reading: on or off, the post types, every screen or phones only (with the phone width), the height shown, the fewest words, the button text, the fade height, the corner radius, four colour schemes (Automatic, Light, Dark, Custom with six colours), categories, tags and posts that are never folded, and full text for signed-in users. It is on by default for posts of 350 words or more.
- Added: the filters `injil_help_gate_applies` and `injil_help_gate_priority`, and `tests/read-more-test.php`.

## 3.54.3

Google Scholar tags on sites with an SEO plugin.

- Fixed: the Google Scholar tags (`citation_title`, `citation_author` and the rest) were left out while Yoast, Rank Math or All in One SEO was active, although none of them prints those tags. They now print whenever the option is on. The filter `injil_help_cite_scholar_with_seo_plugin` is gone; `injil_help_cite_scholar_meta` still edits the tags.

## 3.54.2

Bible reference links: three more review fixes.

- Fixed: a range end of `0` ("John 3:16-0", "Mark 14-0", "Mark 14:1-0:8") leaves the reference unlinked, and a continuation such as "17-99:0" stops instead of carrying chapter 99 forward.
- Fixed: the name of a continuation link keeps the part-verse letter ("17a" reads "John 3:17a").
- Changed: the duplicate `title` attribute is gone. The `aria-label` stays.

## 3.54.1

Bible reference links: stricter checks and a fuller name for each link.

- Fixed: the end of a range is checked like the start. "John 3:16-999", "Mark 14-99" and "John 3:16-5" are left unlinked, as an out-of-range start already was.
- Fixed: an invalid numbered book such as "1 John 9:1" is left alone as a whole. Its tail is no longer read as "John 9:1".
- Fixed: after a range that ends in a later chapter, a bare verse belongs to that chapter. "Mark 14:1-16:8, 12" now links "12" to chapter 16.
- Changed: every Bible reference link carries an `aria-label` with the full reference, so a fragment such as "31-35" has a complete name for a screen reader.
- Changed: the dotted underline stays in print, so a reference remains distinguishable from plain text on paper.

## 3.54.0

Three plugins built in: Abstract Box, CitePress and the rest of Endmark.

- Added: Abstract box (`inc/abstract-box.php`, `assets/css/abstract-box.css`), after the Abstract Box plugin 2.2.9. The `[abstract]` shortcode and the Abstract box block print a boxed, titled summary in one of eight looks (modern, academic, minimal, card, ruled, editorial, summary, bulletin) with a title element of your choice. Colours follow the palette unless Theme Options > Academic or the shortcode sets them. Schema.org JSON-LD puts the abstract text in the page's `abstract` property, as a CreativeWork, ScholarlyArticle or Article.
- Added: Citations (`inc/citepress.php`, `assets/css/citepress.css`, `assets/js/citepress.js`), after the CitePress plugin 3.0.1. A "Cite this page" box under each article gives the page in twenty styles with a style picker, a copy button and downloads in BibTeX, RIS, EndNote, CSL-JSON, CFF and Dublin Core. `[cite]` (and the old `[citepress_cite]`) and the Citation box block place one by hand; `[cite mode="inline"]` prints a short reference such as (Juferi, 2026). Google Scholar tags go into the head. The copy and the downloads are made in the reader's browser and nothing is sent anywhere. The plugin's analytics tables and numbered bibliography are not built in.
- Added: the rest of Endmark. A picture in place of the symbol (with an SVG switch), three places for the mark (end of the last paragraph, before the Notes, end of the text), a smallest word count, exclusions by category, tag and page ID, no mark on phones or AMP, a margin, a Disable switch in the End mark box beside the editor, the `[endmark]` shortcode, the End mark block and optional JSON-LD (`WebPageElement` or `CreativeWork`).
- Added: a ninth tab, Academic, in Theme Options, for the abstract box and the citations. `assets/js/blocks.js` is the editor script for the three blocks. `tests/academic-test.php` and new checks in `tests/embedded-plugins-test.php`.
- Added: the filters `injil_help_cite_styles`, `injil_help_cite_inline_templates`, `injil_help_cite_authors`, `injil_help_cite_enabled`, `injil_help_cite_scholar_meta`, `injil_help_abstract_schema_enabled`, `injil_help_abstract_schema_type`, `injil_help_endmark_enabled` and `injil_help_endmark_schema_payload`. Each module steps aside while its plugin is active.

## 3.53.0

Bible references link to The Bible Exposed.

- Added: a cited verse links to the reader at thebible.exposed (`inc/bible-links.php`, `assets/css/bibleref.css`, `tests/bible-links-test.php`). "John 3:16" goes to `/bible/john/3/#v16`, a range goes to its first verse, "Mark 14" goes to the chapter, and in "Mark 3:21, 31-35; 6:3" each part links on its own. Only the reference is wrapped, in a link with a dotted underline that sets it apart from the solid links to pages on this site. About 1,400 references in the starter pages are covered.
- Added: spellings are the full names, the usual abbreviations (Matt., Mk, 1 Cor, Ps and the rest), Roman and written-out numbers (II Timothy, First Peter), and the one-chapter books ("Jude 3"). A chapter or verse past the end of a book is not linked, and neither is anything that is not a Bible book (the Qur'an, the Gospel of Thomas, Barnabas, the Didache). 1 Enoch, 1 Clement and 2 Clement link as well, because the reader carries them.
- Added: never inside a heading, an existing link, code, Arabic, Hebrew or Greek text, the gospel columns, a footnote number or the breadcrumb. Theme Options > Contextual links > Bible references switches the links off; the filters `injil_help_bible_refs_enabled` and `injil_help_bible_ref_base` change the choice and the address.

## 3.52.4

One link on the Islamic Dilemma page.

- Changed: in "Confirming is not certifying every word" on `/islamic-dilemma/`, the words naming the Qur’an as *muhaymin*, guardian over the scripture before it (5:48), link to a fuller reply on that verse (`inc/data/patterns/islamic-dilemma-page.json`).

## 3.52.3

More profile networks.

- Added: 29 more networks for the profile icons (Theme Options > Sharing > Profile links), all from the Minimalist Social Icons Pack already used for the share row: Discord, Medium, Spotify, SoundCloud, Twitch, Vimeo, Snapchat, Signal, WeChat, Tumblr, Flickr, Behance, Dribbble, Quora, Issuu, Scribd, Goodreads, Academia.edu, Wikipedia, Wikidata, WordPress, WordPress.org profile, ORCID, OCLC WorldCat, VIAF, ISNI, Fiverr, Suno and GTribe. The icons are in `assets/icons/social/`. Only a profile with an address shows, so nothing changes on the site until one is entered. Scribd's icon is by Font Awesome (CC BY 4.0): the Credits page text names it with LinkedIn.

## 3.52.2

The drop cap frame is a pointed arch.

- Changed: the star frame of 3.52.1 is a pointed arch with a double line and a three-lobed finial. The shape is a church lancet window and a mosque mihrab at once, so it belongs to both traditions without being either. Stored choices of "diamond" and "star" read as "arch"; the option is Theme Options > Reading > Drop cap > Pointed arch. The contents marker keeps the eight-pointed star.

## 3.52.1

A fourth drop cap, and the diamond becomes the site's own star.

- Changed: the "diamond" drop cap is now an eight-pointed star in a double line, the khatim of Islamic geometry that the section ornament already uses, and the current section in the contents list is marked with an eight-pointed star in place of the diamond. A stored choice of "diamond" reads as "star".
- Added: Theme Options > Reading > Drop cap > Blackletter. The first capital is set in UnifrakturCook (SIL Open Font License; `assets/fonts/UnifrakturCook-Bold.ttf` with `OFL-UnifrakturCook.txt`), three lines deep, in the red accent and with no outline. The font file is served unmodified and loads only when this choice is on. Pages that open with an Arabic line, a gloss or a hub grid get no drop cap, as before.

## 3.52.0

Four more plugins built in, a wider text column, and PHP 8.4 as the minimum.

- Changed: the theme requires PHP 8.4 or later (`Requires PHP` in `style.css` and `readme.txt`, `README.md`, `SSOT.md`). WordPress refuses to install or switch to the theme on an older PHP; for a theme copied in by hand, `functions.php` stops and shows an admin notice. The new files use typed signatures, `never`, `str_contains` and `str_ends_with`. No code of the theme used a feature removed or deprecated in PHP 8.4 (implicit nullable parameter types and the like).
- Changed: running text fills the page column. The 46rem reading measure is gone (`--ih-measure` is 100%), so paragraphs, lists, folds, notes, the "Read next" box and the share row end on the same right edge as the header, the grids and the footer. A plate in the text sits at the right from 900px with the words wrapping beside it; a plate above a block of columns spans the column in a framed band. The earlier measure returns with `--ih-measure:46rem` in Additional CSS.
- Added: Drop cap (`inc/dropcap.php`, `assets/css/dropcap.css`). The first letter of the first running paragraph of a post or page is set large under a double-lined pointed arch, a church lancet window and a mosque mihrab in one shape. It is `::first-letter` styling only, so screen readers and search engines read the word whole; right-to-left text, gloss lines and hub pages get none. The arch is drawn in the red accent chosen under Colours. Theme Options > Reading > Drop cap sets arch, plain letter, blackletter or none.
- Changed: the contents list (`assets/css/toc.css`, new `assets/js/toc.js`) is a boxed list under a heading in capitals, with an eight-pointed star on the section being read. From 1100px it stays in a left rail beside the text while the page scrolls. The notes under "Notes" run in two columns from 900px.
- Added: End mark (`inc/endmark.php`, `assets/css/endmark.css`), after the Endmark plugin 4.4.0. A small ornament closes the last running paragraph before the Notes or Sources. Theme Options > Reading > End mark sets it on or off, the post types, the symbol (star, diamond, square, fleuron or up to four characters of your own) and the colour. Hub pages, quotations, lists, tables, figures, folds and label lines get none. It is skipped while the Endmark plugin is active.
- Added: Footnote tooltips (`inc/footnote-tips.php`, `assets/js/footnote-tips.js`, `assets/css/footnote-tips.css`), after Footnotes Made Easy. Pointing at or tabbing to a note number shows the note beside it; Escape closes it; a click still goes to the note, and a touch screen gets no tooltip. Plain JavaScript, no jQuery. Switch it off under Theme Options > Reading.
- Added: Hidden log-in address (`inc/hide-login.php`), after WPS Hide Login. Theme Options > Security > Hidden log-in address sets one address, and `/wp-login.php`, `/wp-register.php` and `/wp-admin/` answer with the 404 page for anyone not logged in. Nothing is redirected. Links the site makes to the form use the new address. A reserved word or an existing page is refused; the constant `INJIL_HELP_HIDE_LOGIN_OFF` in `wp-config.php` brings the usual address back. Empty by default; off on multisite and while WPS Hide Login is active.
- Added: Hreflang tags (`inc/hreflang.php`), after HrefMaster. The editor of every public post type gets the box "Language versions": the page's own language and one line per other version ("code | address"). The head prints the self-reference, the versions and, by choice, an x-default; a page with no versions prints nothing. Codes and addresses are checked on saving. Theme Options > SEO > Language versions sets the site language, the x-default and the switch. The page's own language becomes its `lang` attribute.
- Added: `tests/embedded-plugins-test.php` (24 checks: end mark placement and exclusions, hreflang codes and lines).

## 3.51.16

The FAQs are an accordion, and the front-page FAQ band loses its double box.

- Changed: the FAQ band on the front page and the list on `/answers/` use fold-out items (`is-style-faq` Details blocks) in one column, closed until opened. Each summary opens with the claim label (scholarly consensus, minority view or Islamic position) and then the question; the answer and the link to the full evidence sit inside. The FAQPage in the structured data reads the same questions as before, with the label left out of the question text (`inc/schema.php`); with Rank Math active, Rank Math keeps the page's schema as set out under Theme Options > SEO.
- Fixed: the head of the FAQ band was a second tinted card inside the tinted band; it now sits flat inside it. The "All FAQs" link keeps its distance from the last item.

## 3.51.15

Front-page section heads no longer collapse into a column of single letters.

- Fixed: at 1200px and wider, a section head that carries a plate (the five gospels, Paul, the Qur'an and the other front-page parts) was split into two columns inside a column that is already one third of the page, which left the text about 30px wide and ran it letter by letter down 7,000 pixels. The two-column head now applies only from 900px to 1199px; from 1200px the plate stacks under the text, and the head aligns to the top of its row instead of stretching to the height of the cards.

## 3.51.14

The copying charge in its scholarly form, named and answered.

- Added: on `resources/borrowing`, a section "The charge in its scholarly form" takes the five works that make the case at length, each with its claim stated from the work and a reply: Theodor Nöldeke, "Hatte Muḥammad christliche Lehrer?" (1858); Wilhelm Rudolph, *Die Abhängigkeit des Qorans von Judentum und Christentum* (1922); Heinrich Speyer, *Die biblischen Erzählungen im Qoran* (1931); Charles Cutler Torrey, *The Jewish Foundation of Islam* (1933); and Tommaso Tesei, "Echoes of Pseudepigrapha in the Qur'ān" (2020). A closing part, labelled as the Islamic position, shows that Nöldeke and Torrey reject the Christian teachers that Rudolph and Speyer, who credit both religions, put first, and that Tesei calls the route "an unsolvable question". Each claim carries its page from the work, read on 8 December 2026 (Speyer from a scan, by OCR).
- Added: the five works and Ṣaḥīḥ al-Bukhārī no. 3 (Waraqa's death soon after the first revelation, read in the Sulṭāniyyah edition at shamela.ws) in the page's sources. The works are cited by their publication details.

## 3.51.13

A concession removed.

- Changed: on the Islamic Dilemma page, under "The first step: what the Qur'an says is with them", "This website grants a weaker and more exact form, because that is what the verses say" now reads "The verses affirm a weaker and more exact form, and this website holds to what they say". The position rests on the verses, in the site's own voice. No fact or source changes.
- Fixed: the update after a version change read each page before building the theme's text and checked it for your edits afterwards, against that first copy. An edit saved in another tab in between could be overwritten. The page is now read again, past the cache, right before the check.

## 3.51.12

A concession removed.

- Changed: on `resources/borrowing`, under "What the Qur'an's first hearers already knew", "This website accepts that stories of Mary circulated before the Qur'an" now reads "Stories of Mary circulated before the Qur'an", a statement of fact in the site's own voice. No fact or source changes.
- Fixed: the update after a version change could miss a data file. During an FTP upload an admin screen could load once the new `functions.php` was on the server but before the JSON it goes with, and the run then stamped the version on the old text, so the new text never reached the pages. The stamp now also holds the fingerprint of `inc/data/` (`injil_help_populated_data`), and the job runs again when a data file changes after it. Pages with unchanged text and pages you edited are left alone, as before.

## 3.51.11

A concession removed.

- Changed: on `resources/objections` the reply to “Jesus’ crucifixion is certain history” opened with “Agreed”. It now states what the Qur’an says, that they did not kill him and did not crucify him and that God raised him (4:157-158), and points to the page on the end of his earthly mission. No fact or source changes.

## 3.51.10

One more objection answered.

- Added: an entry on `resources/objections` for the Christian reply, made in a video debate on the Islamic Dilemma, to the Muslim answers that rest on the rabbis and an oral Torah, on an Injīl older than the gospels, and on an appeal to mystery. It answers the written scroll of Medina (Muslim 1699), the Christians of Najrān and 85:4-10, the manuscripts, the Qur’an’s mention of Muḥammad in the Torah and the Gospel, and the Ebionites. The speakers are not named.

## 3.51.9

Tighter vertical spacing.

- Changed: the page padding above and below the main column drops from the largest step (up to 80px) to the next (up to 48px); the rule under the page title and the breadcrumb row sit closer to what follows; second-level headings in the text start 24px below the block above, third- and fourth-level headings 16px. CSS only.

## 3.51.8

Wide is the default page width.

- Changed: `content_width` now defaults to wide, the 1240px of the header and footer, instead of the 720px reading column, which left wide empty margins on large screens. Running text still stops at 46rem and starts at the left edge, in line with the page head.
- Changed: a site saved on the reading column moves to wide once, the first time it loads (option `injil_help_width_3518`), as 3.32.0 did for full width. Choose the reading column again under Theme Options > Branding to keep it.

## 3.51.7

Plates and colour marks line up with the text.

- Fixed: a plate in a page body was narrower than the text column; it now fills the 46rem reading column. The saying marks (agrees, beyond the measure, unclear) sat about 40px right of the headings because of the list’s own padding, and justified text stretched the gaps in a mark with a badge; they now start at the left edge and stay ragged. CSS only.

## 3.51.6

The header menu can be read.

- Fixed: the Arabic and Greek line under each label in the header menu was set at 14px and 12px beside a 15px label, too small to read, and the Arabic had no room for its vowel marks. The label is now 16px, the Greek 15px and the Arabic 21px with a line height of 1.7. The menu still fits beside the title at 1180px, and below that width it collapses to the button, and the open menu on a phone keeps its own sizes.
## 3.51.5

Images open in a lightbox.

- Changed: a click on a plate or featured image opens the image larger in a dialog (`assets/js/lightbox.js`, `assets/css/lightbox.css`) instead of following the link to Wikimedia Commons, Pexels or Pixabay. The source link stays in the caption, and the dialog repeats it. Escape, a click outside the image or the close button shuts it. A click with Ctrl, Cmd, Shift or Alt still follows the link. Without `<dialog>` support the link works as before.

## 3.51.4

The plate sits beside the page head text.

- Changed: on the Gospel, Gospels, Paul and Jesus in the Qur’an section pages, the manuscript plate sat under the introduction and left the right of the head empty. From 900 pixels up the head is two columns, text left and plate right; below that the plate stacks as before. CSS only.

## 3.51.3

The reading column lines up with the page head.

- Fixed: on pages set to the wide or full width, paragraphs, lists, headings, folds and capsules were centred in a 46rem measure while the head card above them sat at the left edge, so the text started about 230 pixels to the right of the head with empty space on both sides. The measure now starts at the left edge, in line with the head. Pages at the narrow default width look the same.

## 3.51.2

The pages answer critics without conceding them a point, as the rule of 30 November 2026 in `SSOT.md` requires.

- Changed: on the Islamic Dilemma page, four sentences that credited the historical reply or the argument's proponents with being right, or called a question fair, now state the site's position in its own words: the Qur'an does not say the earlier scripture was lost; Gabriel Said Reynolds has written that the Qur'an stands closer to the New Testament than the New Testament stands to the Hebrew Bible; the usage of "son of God" in the Hebrew Bible is enough on its own; the Muslim reading of the texts on Aḥmad stands on the texts themselves.
- Changed: on the copying-charge page the heading "What can be conceded" is now "What the Qur'an's first hearers already knew", over the same paragraph. On the objections page the Oasis video's objection is introduced "as the video makes it".
- Changed: two Journal posts lose their concessions. The post on "a word from God" goes straight to the answer, and the post on Codex Sinaiticus states the textual critics' view of it as a fact, then answers what it cannot prove.
- Every fact, quotation and source on these pages is unchanged. "Stated fairly" stays in the excerpts and front-page lines, where it describes how accurately the site quotes the other side.

## 3.51.1

The three question pages move to the Qur'an section.

- Changed: `islamic-dilemma/same-god`, `islamic-dilemma/name-of-jesus` and `islamic-dilemma/son-of-god` are now `quran/same-god`, `quran/name-of-jesus` and `quran/son-of-god`. They sit in the Jesus in the Qur'an section, where their subject belongs, and the Qur'an section index lists them in a new paragraph. Title tags, Read next links and internal links follow. The text of the pages is unchanged.
- Note: there is no redirect, as the owner decided. An address from 3.50.0 or 3.51.0 answers 404. On a site that already loaded the old pages, the first admin load after the update takes the three old pages to the Trash if they were not edited.

## 3.51.0

Two pages for the searches left over from the keyword files.

- Added: `islamic-dilemma/name-of-jesus` (title tag "Muslim name for Jesus: ʿĪsā"): ʿĪsā ibn Maryam 25 times, al-Masīḥ 11 times, the Qur'an's other titles, the Hebrew, Greek and Syriac forms (Jeffery, 1938), Yasūʿ, and six questions. The origin of ʿĪsā is stated as scholars' reading, with the competing guesses named.
- Added: `islamic-dilemma/son-of-god` (title tag "Is Jesus the Son of God?"): the title in the Hebrew scriptures (Exodus 4:22, 2 Samuel 7:14, Psalm 2:7, Job 1:6, Luke 3:38), in the gospels (Luke 1:35, Matthew 3:17, Mark 14:61-62, Mark 13:32, John 10:34-36, 20:17), in the creed of 381, and in the Qur'an (19:35; 9:30; 4:171; 3:59; 43:59), and six questions. Page count 185 to 187. The Bible and Qur'an wordings were written from memory, not from a text open at the time, and are marked for a check.
- Changed: the same-God page links to both.

## 3.50.1

- Added: on `islamic-dilemma/same-god`, two short quotations from *Peace-Building by, Between, and Beyond Muslims and Evangelical Christians* (Abu-Nimer and Augsburger, Lexington Books, 2009; in copyright, quoted with credit): J. Dudley Woodberry, chapter 14, and Asma Afsaruddin, chapter 16. Both were read in the EPUB the owner supplied.

## 3.50.0

The same-God page.

- Added: `islamic-dilemma/same-god` ("Do Muslims and Christians worship the same God?", title tag "Same God? Muslims and Christians"): what the Qur'an says (29:46; 3:64; 4:171; 5:72-73; 19:36), what Vatican II says (*Nostra Aetate* 3, *Lumen Gentium* 16, checked against the Vatican and US bishops' texts), *A Common Word* (13 October 2007) and the Yale reply, Volf's book, the Wheaton College case of 2015 to 2016, the word Allāh, where the two agree and part, and six questions. Page count 184 to 185. Written for the searches on "do Christians and Muslims worship the same God", which run at about a thousand a month.
- Changed: the Messiah in Islam page links to it.

## 3.49.0

The Gospel of Barnabas page.

- Added: `gospels/barnabas` ("The Gospel of Barnabas: what it says and when it was written", title tag "Gospel of Barnabas: what it is"). Built from the 1907 Ragg edition (public domain), whose introduction and English text were read in full: the Vienna manuscript (Cod. 2662) and its history through Cramer, Toland and Prince Eugene; the lost Spanish text; Ragg's evidence for a late date (the watermark, the Vulgate, medieval Italian scenes, Dante, the jubilee every hundred years); four claims of the book (Jesus is not the Messiah, Muhammad is, Judas dies in his place, Jesus is not God); where it parts from the Qur'an; the Gelasian Decree; six questions. Page count 183 to 184. The page was written for the searches on "gospel of barnabas", which run at several hundred a month.
- Changed: the What is the Injil page, the raised page and the Five Gospels index link to it; `related.json` and `seo-titles.json` have its entries.
- Note: no manuscript images are set on the page yet. Commons returned a rate limit when asked for some.

## 3.48.0

Three lexicon glosses, and two taken out.

- Added: Ḥamīd al-Dīn al-Farāhī, *Mufradāt al-Qurʾān* (arabiclexicon.hawramani.com, read again once the site's certificate was renewed), on three Glossary entries and only where the word bears on this website's questions: Injīl (the name is Greek and means glad tidings; a name shared between the whole book sent down and what remained with the People of the Book), Muhaymin (the one relied upon, and the agent) and Naṣārā (the two parties, of Simon and of Paul). Each quotation was checked against the entry text and links to it.
- Removed: two marginal lexicon sentences from 3.41.0, *mizbar* for the pen under Zabūr and "the coolness of a breeze" under Rūḥ, because they do not bear on the site's questions.
- Note: the other pending lexicons have no entry for any Glossary term that matters here, so none of their text is used. Their entries are on the dictionaries page for readers.

## 3.47.0

Images for the Journal.

- Added: a plate for each of the 12 Journal entries, under `journal/<slug>` in `inc/data/images.json`. All are public-domain or CC0 manuscripts from Wikimedia Commons, chosen for the post: Papyrus 66 (John 7:52 runs on to 8:12 with no adultery story), a Syriac gospel book from Urmia, the opening of Āl ʿImrān in the Baybars Qur’an, Papyrus 53 (Gethsemane in Matthew 26), the opening of al-Nisāʾ, the Nash Papyrus (the Shema), the shorter ending of Mark in Codex Sinaiticus, a leaf of Sūrat Maryam, the Muratorian Fragment, the Rylands papyrus of the creed of Nicaea, a West Syriac New Testament of 1569 and Papyrus 46.
- Changed: `injil_help_journal_content()` puts the entry's plate under its first paragraph, as the pages have it, and `injil_help_image_target()` finds the post for a `journal/` key through `injil_help_journal_find()`, so the admin pass sets it as the featured image and the image sitemap lists it. An entry you have edited keeps its text, and one with a featured image of its own keeps that.
- Fixed: a Journal seeding that writes a post clears the featured-image stamp, so a post seeded after the image pass ran in the same request still gets its plate.

## 3.46.1

- Added: a paragraph on `paul/ebionites` with M. R. James's cautions on the evidence (1924, public domain): the Ebionites of Irenaeus are "a more primitive sect" than those of Epiphanius; the fragments Epiphanius quotes are a different book from the Gospel according to the Hebrews, whose baptism differs, although Eusebius says the Ebionites used only that gospel; and the Ebionite gospel was "designed to support a particular set of views", as the Passover saying shows. Each quotation was checked against the PDF text.

## 3.46.0

The Qur'an parallels page, from M. R. James.

- Added: a section on `resources/borrowing` ("Did the Qur'an borrow its stories?") that sets M. R. James's 1924 translation (public domain) beside the Qur'an at seven points: Anna's vow, Mary fed by an angel, the angel's news, the birth in the cave with the midwife and Salome, the clay sparrows, the withering curse and the palm. Each quotation was checked against the text of the PDF, and each Qur'anic reference is given by verse.
- Added: James's own dates and descriptions. The Protevangelium is as old as the second century; the Infancy Gospel of Thomas survives in late Greek copies, with a sixth-century Syriac version and a fifth or sixth-century Latin palimpsest as the earliest authorities; Pseudo-Matthew is a Latin compilation possibly of the eighth or ninth century, with no manuscript before the eleventh; the Arabic Gospel of the Infancy is a late compilation whose cradle speech sits in a chapter James calls a late note prefixed. The page draws only the conclusion that, on his dating, the palm and the cradle speech are in books later than the Qur'an or of uncertain date.
- Added: James in the page's Sources.

## 3.45.0

Sources from biblicalstudies.org.uk and its mirror, read from the PDFs the owner supplied. The site's own pages were not read, since it sits behind a bot check and its robots.txt refuses AI crawlers.

- Added: M. R. James, *The Apocryphal New Testament* (1924, public domain), on `paul/ebionites` (Epiphanius on the Gospel of the Ebionites: the baptism voice "This day have I begotten thee", "begotten of the seed of a man", "created, as one of the archangels", pp. 9 to 10, with the Qur'an's 3:59 and 112:3 set beside it) and on `paul/james` (Jerome on the Gospel according to the Hebrews: the risen Lord appears to James, pp. 3 to 4). Each quotation was checked against the PDF text.
- Added: on `islamic-dilemma/torah-in-islam`, W. F. Albright's 1951 judgment on the accuracy of the Hebrew consonantal text as quoted by G. Ch. Aalders (*Evangelical Quarterly* 24.1, 1952), and two sentences of Peter Ackroyd (*The Old Testament Tradition*, 1963, pp. 13 to 14) on the prophets and Jesus recalling people to what was known. The in-copyright works are quoted briefly with credit.
- Added: the three works in the Source library and in the pages' Sources lists.

## 3.44.1

Fixes from the CodeAnt review of 3.26.0 to 3.44.0, checked one by one against the code and the data.

- Fixed: further plates (`more`) now appear on pages built from a pattern. `injil_help_add_page_image()` returned before spreading them on the Islamic Dilemma pillar, the criterion page, the Thomas correlation page, the four discrepancy tables and `paul`, so the images added in 3.39.0 and 3.40.0 for those pages never showed. A pattern that already holds its own plate (`paul`) gets its further plates too, and a pattern whose top-level blocks are groups takes a plate after any block when no paragraph follows.
- Fixed: a Pixabay image among the `more` plates is now found by `injil_help_image_key_from_src()`, so it is hidden until its Media Library copy exists, as the licence needs; the image sitemap leaves a Pixabay image out while there is no copy.
- Fixed: a page file that cannot be read (missing, or cut short while an update is still uploading) now fails the whole starter-page list, so a run never records the new version with a section of pages left out. It tries again on the next admin load.
- Fixed: Journal seeding takes the same atomic lock as page writing (`injil_help_journal_seeding`), so two admin requests cannot both insert a post and leave a duplicate with a suffixed address.
- Fixed: Justified text. The stylesheet spares `.no-justify`, which the settings and the readme promise, and Arabic, Qur'anic and right-to-left paragraphs. A selector with a comma inside `:is()` or `:not()` is no longer split in two (`injil_help_justify_split()`).
- Fixed: the contents list. An unquoted heading id is kept, not duplicated. The automatic list finds the breadcrumb even when Rank Math adds its own class. `toc.css` loads only on a page whose stored text can carry a list.
- Fixed: eight plates are taken off gospel-section pages whose text does not hold the verses on the leaf (Matthew 12:4-5, 13:55-56, 18:32 to 19:3, 19:5-7, 11:26-27, Luke 7:36-45, Luke 10:38-42, John 18:1-5), and a citation typo (John 3:17-18; 3:31-32). On two pages the next plate becomes the featured image. Counting what each page shows, 45 pages carry four images, 18 carry three and 8 carry two; 250 images in all. The "four on every page" and "60 of 71" in the 3.39.0 and 3.40.0 notes were wrong.
- Fixed: the Glossary entries for al-Masīḥ and al-Ḥawāriyyūn quote Lane in marks, as the rule says. The Aḥmad page names the two Sufyāns that its HadithGraph chain could mean. The dictionaries page says why Lane links to the site's home page.
- Fixed: the upgrade notes said edits to a rewritten page would be replaced. The update keeps a page you edited; Theme Options > Content > Update all pages from the theme replaces it. Notes also say the job starts on the first admin load, since a large site finishes over the next few. `readme.txt` no longer calls the Pexels and Pixabay photographs public domain, says where an API key is stored, and drops a contents-list entry filed under 3.6.1.
- Changed: `tests/justify-test.php` (19 checks), `tests/toc-test.php` (35, skips the parser check without ext-dom) and `tests/journal-test.php` (a lock check).

## 3.44.0

A Journal post from the two screenshots.

- Added: the Journal post `paul-and-altered-gospel` ("Paul and the altered gospel", category Paul of Tarsus, 19 November 2026): Augustine, Letter 82 (Schaff text), and the *NLT Study Bible* note on Galatians 2:11-14, with the owner's two screenshots set in the post. The Augustine screenshot comes from a Bible app that names neither work nor translator, so the post cites the public-domain Schaff text and says so.
- Added: the markup line `[fig] file | alt | caption` in `inc/starter-content.php`, for an image in `assets/images/journal/`, and the `.ih-fig` rules in `assets/css/article.css`. The two screenshots are stored as WebP (153 KB and 164 KB).

## 3.43.1

- Added: a paragraph on `paul/acts-galatians` citing the *NLT Study Bible* (Tyndale House Publishers), note on Galatians 2:11-14: Paul's accusers likely claimed he altered the gospel, and he answers by showing he defended its truth when Peter failed. Quoted verbatim and whole (four sentences) as a block quote, with its credit in the lead-in and a Sources line.
- Changed: "The same letter" in the next paragraph reads "Galatians itself", since the paragraph before it now names Augustine's letter.

## 3.43.0

Antioch in the Acts and Galatians page.

- Added: two paragraphs on `paul/acts-galatians` under Antioch. Jerome read the quarrel as staged; Augustine, in Letter 82 (about 405, sections 5 and 24 to 25, Schaff's NPNF translation), held that this brought suspicion on the whole of Scripture and weighed Paul's oath in Galatians 1:20 above the commentators. Galatians 1:6-12 shows both sides arguing from one delivered gospel, which the page ties to the Injīl of Q 5:46. The Augustine quotations are short fragments checked against the NPNF text; a Sources line is added.

## 3.42.0

Justified text, built into the theme.

- Added: `inc/justify.php` and `assets/css/justify.css`, the theme's own version of the owner's Auto Justify Content plugin. Rules are a static stylesheet switched by body classes, with no `!important`; only selectors an editor adds are printed inline. Paragraphs and list items of the page text are justified with inter-word spacing and a left last line; hyphenation, a phones-ragged switch and a scope of every page or Journal posts only are options. Centred paragraphs, labels, glosses, citations and the notes are spared.
- Added: Theme Options > Reading > Justified text (five options), and `tests/justify-test.php`, 15 checks.
- Left out: the plugin's Elementor selectors and its separate settings screen, since the theme has neither Elementor content nor a second options page.

## 3.41.0

More of the approved lexicons in the Glossary.

- Added: Ibn al-Athīr, *al-Nihāya*, on Zabūr (*zabartu al-kitāb*, writing with care; *mizbar*, the pen) and Muhaymin (the watcher, the witness, the one entrusted, the one who stands over creation, and the view that the word comes from *amāna*). Al-Jawharī and al-Fayyūmī on Shirk (partnership first, then disbelief; also a share). Al-Ṣāḥib ibn ʿAbbād and al-Jurjānī on Rūḥ (the coolness of a breeze; the subtle, knowing faculty). Each quotation was checked against the entry text and links to it.
- Note: arabiclexicon.hawramani.com presented an expired TLS certificate when this release was built, so the entries of the lexicons not yet cited could not be read. Salmoné, al-Farāhī, Ibn Abī Thābit, Mawdūdī, al-Hilālī, Ibn Qutayba, Ibn Mālik, al-Suyūṭī (*al-Muhadhdhib*), the Cairo Academy and ʿUmar wait for the site to be reachable. Nothing from them was quoted unchecked.

## 3.40.0

The last single-image pages.

- Added: 33 public-domain and CC0 images from Wikimedia Commons on the 11 pages that had one. The five Gospel According to Islam sections take Matthew, Luke and codex leaves. The four discrepancy pages take papyri of the passages they argue over: Papyrus 1 and Papyrus 4 for the genealogies and the nativity, Papyrus 45 and Papyrus 37 for the Last Supper, Papyrus 90 and Papyrus 45 for the trial and crucifixion. Acts and Galatians take Papyrus 53 and Romans from Codex Alexandrinus; James takes the catholic epistles in Alexandrinus and Sinaiticus.
- Note: for the five gospel sections no papyrus covers the exact verses, so the captions name the passage each leaf carries and nothing more.
- Total: 258 images on 71 pages.

## 3.39.0

More plates for pages that had one.

- Added: 45 images from Wikimedia Commons (all public domain) on 15 pages. Qur'an folios on `islamic-dilemma`, `islamic-dilemma/secular-form`, `islamic-dilemma/balance-of-truth`, `islamic-dilemma/what-is-injil`, `method`, `why-islam`, `servant-of-god` and `quran/birth` (Sūrat al-Māʾida and Sūrat Maryam leaves where the file names the sūra); Codex Claromontanus and Papyrus 46 on `paul`, `paul/false-apostles` and `paul/leave-gospel-of-paul`; Nag Hammadi Codex II pages on the four Thomas pages (under 1000 px, so stored as WebP).
- Total: 225 images on 71 pages; 11 pages still have one image.

## 3.38.5

New material now supersedes old material. No feature removed and no option key or identifier renamed. The data file ships empty, so nothing is superseded until an address pair is added. A rename needs a `former` slug, and items the data no longer holds move to the Trash on the second update after this release (the first records a baseline).

- Added: `inc/supersede.php` and `inc/data/supersedes.json`, a map of old address to new address for pages and Journal posts (`journal/<slug>`).
- Added: a superseded item answers with a 301 to its replacement (also from the Trash), joins the unlisted posts so lists, search, feeds and sitemaps leave it out, and is moved to the Trash by the update unless it was edited. A chain of replacements ends at the live item, and a cycle supersedes nothing.
- Added: a Journal entry may list `former` slugs. An unedited post under one is renamed in place and the old address redirects.
- Added: items the theme wrote that its data no longer holds move to the Trash when unedited, and are kept when edited. A post with no content hash counts as edited.
- Added: guards. Removals stop when the number of items falls more than 10 percent below the last good run, when the page or Journal data cannot be read, and when `INJIL_HELP_DISABLE_SUPERSEDE` is true in `wp-config.php`.
- Added: Theme Options, Content shows a dry run of the next update, a log of the last 100 changes (`injil_help_sync_log`) and, for an edited item, a comparison with the theme's copy. The update notice also reports what the retirement did.
- Added: `tests/supersede-test.php`, 29 checks.

## 3.38.4

Canon claims and three Journal posts.

- Changed: the glossary entry for the canon, the answer on how Christians receive the list of books and the Muratorian fragment line on the timeline (`inc/data/pages/resources.json`). The lists settled over the fourth and fifth centuries through teachers, bishops and regional councils, and the Muratorian date is stated as contested.
- Added: Journal posts `who-chose-four-gospels`, `did-nicaea-choose-books` and `syriac-bible-twenty-two-books`, with short titles in `inc/data/seo-titles.json`.
- Added: Samuel Davidson, The Canon of the Bible (1877), in the source library, the timeline sources and the responses sources; and under Credits in `readme.txt`.

## 3.38.3

Theme Options settings UI audit.

- Audited against the admin design brief: tabs (arrow keys, Home, End), cards, toggle switches, choice cards, live range values, colour cards, header and footer all pass at 782 and 375 pixels. No table layouts.
- Fixed: range sliders were 16 pixels tall (2.5.8); they are now at least 24. The five scroll areas on the Security tab take keyboard focus and have names (2.1.1).

## 3.38.2

WCAG 2.2 AA audit.

- Fixed: search and index result titles jumped from level one to level three (1.3.1, 2.4.6); they are now level two, sized as before. Their links keep a 24-pixel target (2.5.8).
- Fixed: a table that scrolls sideways could not be reached by keyboard (2.1.1). `inc/a11y.php` gives each core table figure `tabindex="0"`, `role="region"` and a numbered name.
- Added: `tests/a11y-axe.js`, an axe-core run at 1280 and 375 pixels; `RESOURCES.md`, the one record of copyright and asset licences.

## 3.38.1

Mobile-first audit on 9 November 2026, measured at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels on 14 page types. No page scrolled sideways before or after. No feature removed, no class, id or hook renamed.

- Fixed: layout shift on the Bible pages, the wide-table pages and the Journal list (0.10 to 0.20 in the lab at 320 to 414 pixels). The theme now preloads the two faces the reading copy and the labels use, EB Garamond and Evangelion CPA, plus Kagnue on the Bible sections (the chapter numeral), from `functions.php`. The shift fell to between 0.00 and 0.002.
- Changed: the front-page section grid, the answer cards and the entry cards in `style.css` now start from one column and add columns with `min-width` queries (641 and 1200 pixels), in place of `max-width` queries that took columns away. The column count is identical at every width from 320 to 1280 pixels.
- Fixed: a caption with one very long word wraps inside its figure (`responsive.css`).
- Fixed: the footer brand mark has a 44-pixel tap area on phones and touch screens, and the log-in screen links, the "Remember me" label and the password eye have 44-pixel targets (`responsive.css`, `login.css`).


## 3.38.0

The dictionaries page.

- Added: `resources/dictionaries` ("Arabic dictionaries"), the 44 lexicons of arabiclexicon.hawramani.com that the website consults, in seven groups, each with author, work, one plain line and a link. Page count 182 to 183.
- Changed: the Resources index card and overview, and `related.json` for the glossary, sources and the new page.

## 3.37.0

Pexels client, built into the theme at the owner's request.

- Added: `inc/pexels.php`, a PHP port of the request in Pexels' official JavaScript client (MIT): search, curated, one photo and collections, a twelve-hour cache, a ten-minute flag and admin notice after a 401, and `injil_help_pexels_entry()` to build an `images.json` entry (key `pexels-{id}`, "Photo: name, Pexels License.").
- Added: the option `pexels_key` (Theme Options › Content › Images and privacy), the constant `INJIL_HELP_PEXELS_KEY` and the filter `injil_help_pexels_key`. No key is in the repository; with none, nothing is requested.
- Added: `tests/pexels-test.php`, 15 checks.
## 3.36.1

The Theme Options page uses the full width of the screen. No feature or setting removed.

- Changed: `assets/css/admin.css` drops the 1080px `max-width` on `.ih-options`, gives switch rows a flexible text column in place of the 1fr/1.6fr split, and loosens the width limits on the header text (70ch to 110ch) and the usage box (90ch to none). The rules at 782px and below are unchanged.

## 3.36.0

Pixabay images, approved by the owner on 7 November 2026.

- Added: 12 Pixabay photographs on nine pages (Torah in Islam, the raised Jesus, Aḥmad, Glossary, Timeline, Borrowing, Manuscripts). An entry has `"source": "pixabay"`, the 1280 px `url` and the `page`; the key is `pixabay-{id}`.
- Changed: `inc/images.php`, `inc/schema.php` and `inc/schema-extend.php` handle the source; the credit reads "Photo: name, Pixabay Content License." and the structured data names the licence. A Pixabay plate shows only from its Media Library copy, since the licence forbids hotlinking.
- Changed: `SSOT.md`, the credits page, the privacy policy and the readmes name Pixabay; the earlier ban is lifted.

## 3.35.0

Six more lexicons from arabiclexicon.hawramani.com, approved by the owner on 7 November 2026: al-Fīrūzābādī (already used), Ghulām Thaʿlab, Salmoné, Ḥamīd al-Dīn al-Farāhī, Ibn Abī Thābit and Ibn Fāris.

- Added: Ibn Fāris's *Maqāyīs al-Lugha* on Kalima (the word extends to a story and a whole ode, with 4:46), Tawaffā (to take all of it and leave nothing), al-Māʾida (two roots, motion and feeding) and al-Masīḥ (one side of the face wiped, whence the Dajjāl).
- Added: Ghulām Thaʿlab's *al-ʿAsharāt* on Injīl: the senses of *najl*, among them "child", and the view that Injīl is taken from all of them.
- Changed: `SSOT.md` adds Ghulām Thaʿlab, Salmoné, al-Farāhī, Ibn Abī Thābit and Ibn Fāris to the approved lexicons.

Salmoné, al-Farāhī and Ibn Abī Thābit are approved and not yet used: no Glossary term called for them.

## 3.34.0

The Glossary and two Qur'an pages draw on more of the classical dictionaries at arabiclexicon.hawramani.com. The owner approved the sources on 7 November 2026.

- Added: Abū Ḥayyān's *Tuḥfat al-Arīb* on Injīl (from *najl*, "origin"), Zabūr, al-Masīḥ (six views of its derivation), Rūḥ ("God gave him life"), al-Ḥawāriyyūn ("the chosen of the prophets"), Āya, Fiṭra.
- Added: al-Rāghib al-Iṣfahānī's *al-Mufradāt* on Zabūr, Kalima (the reasons ʿĪsā is called a word), Rūḥ (called a spirit for raising the dead), al-Ḥawāriyyūn (fullers, hunters, or purifiers of souls) and al-Māʾida (food or knowledge).
- Added: al-Zamakhsharī's *Asās al-Balāgha* on Muhaymin and Fiṭra ("every child is born on the *fiṭra*"), and al-Fīrūzābādī's *al-Qāmūs al-Muḥīṭ* on Tawaffā.
- Added: the page on the Messiah in Islam gives al-Rāghib's reasons for calling ʿĪsā a word and a spirit, and the table page gives his two views of what the disciples asked for. Both list him under Sources.
- Changed: `SSOT.md` records the approved list of Arabic lexicons and the limit on quoting them.

Each Arabic phrase was read in the entry it comes from.

## 3.33.0

More manuscript images, matched to the verses each page covers. The owner repeated the list of image sources on 7 November 2026.

- Added: 56 images from Wikimedia Commons, all public domain and all manuscripts: the early papyri of Matthew, Mark, Luke and John. A gospel section gets the leaves that carry its own verses, for example Papyrus 102 (Matthew 4:11-12) for the baptism and temptation, and Papyrus 52 (John 18:31-33) for the trial. The pages for Matthew and Luke take the rest of their papyri.
- Each caption gives the papyrus number, the library and the passage, and the alt text says it is a Greek papyrus fragment. No image repeats on another page, and no image already on a page changed.
- Result: 168 images on 70 pages; 22 pages have the full four, up from 7.
- Not changed: the rule in `SSOT.md` that every image is a manuscript or an inscription.

## 3.32.0

The layout reads at every width, and the Gospel According to Islam takes in six early writings.

- Changed: the reading column is the default content width, 720px of text under the 1240px header, footer, front page and grids. Full width had been the default since 3.6.1 and ran each line of text across the whole screen, about 1,870px on a 1,920px display. A site on that default moves to the reading column once (option `injil_help_width_312`); choosing full width again under Theme Options > Branding keeps it.
- Changed: in every width, running text stops at `--ih-measure`, 46rem: paragraphs, lists, headings, folds, answer capsules, asides and the intro of section heads. Grids, tables, plates, the hero and the dilemma diagram keep the full width. Checked at 390, 768, 1,024, 1,440 and 1,920px on twelve pages: nothing scrolls sideways.
- Added: sayings of Jesus from 1 Clement, the Epistle of Barnabas, the Gospel of Mary, the Epistle of the Apostles, Tatian's Diatessaron and the Didache, each tested against the Qur'an. The 21 that do not contradict it are woven into sections 8, 9, 13, 18, 21, 22 and 24 of the Gospel According to Islam with a colour mark and a note (`inc/data/early-writings.json`). The Didache appears in notes only.
- Added: `/gospel-according-to-islam/early-writings/`, which names the sources, the translations and the rule, and `/gospel-according-to-islam/early-writings/set-aside/`, which lists the 26 passages left out with the reason for each. They include the Epistle of the Apostles' prophecy of Paul (chapters 31 and 33), set aside because it has Jesus speak from heaven after God raised him (Qur'an 5:117).
- Changed: the translations are in the public domain: Roberts and Donaldson (1 Clement, Barnabas), M. R. James, 1924 (the Epistle of the Apostles), Mark Mattison (the Gospel of Mary), Hope Hogg (the Diatessaron) and M. B. Riddle (the Didache). The Lightfoot pages at earlychristianwritings.com refused automated requests, so the Ante-Nicene Fathers texts were used for 1 Clement and Barnabas.

## 3.31.0

A contents list for pages, from the plugin the owner supplied on 6 November 2026: Ikram Hawramani's *WordPress Table-of-Contents Shortcode Done Properly* (MIT licence, 2025). The theme takes its shortcode interface and writes its own code, because the plugin cannot work inside a theme as written.

- Added: the `[auto_toc]` shortcode (`inc/toc.php`) with `tags` and `title`, and `assets/css/toc.css`. It lists the headings of a page as a nested list and gives a heading without an id one made from its text.
- Added: Theme Options > Branding > Layout > "Add a contents list to long pages" (`toc_auto`, off by default). A page with 4 or more level-two headings gets the list after the breadcrumb row.
- Added: a `[toc]` line in the page markup. The Glossary and Objections pages use it.
- Added: `tests/toc-test.php`, 34 checks.
- Fixed in the port: the plugin looks for its shortcode at `the_content` priority 99, after WordPress has expanded it at 11, so it finds nothing. The theme leaves a marker at 11 and fills it at 13.
- Fixed in the port: the plugin gives every heading a new id, which would break the notes anchors and the footnote links. The theme keeps an id the author gave and never repeats one on the page.
- Fixed in the port: the plugin rewrites the whole text through `DOMDocument`. The theme changes only the opening tag of a heading that lacks an id. The nested list is also closed properly when the levels jump or fall, which the plugin's is not.
- Changed: `SSOT.md` credits the plugin.

## 3.30.0

The Aḥmad page now names the Companion and the chains behind the ḥadīth of the Prophet's five names, which 3.29.0 left unstated because the reference could not be checked then. The owner asked for both on 6 November 2026.

- Added: the Companion is Jubayr ibn Muṭʿim, and the ḥadīth is in al-Bukhārī (3532) and Muslim (2354) as well as Mālik's *Muwaṭṭaʾ*. The numbers are al-Rūdānī's, from *Jamʿ al-fawāʾid* no. 6358.
- Added: a short biography of Jubayr from Ibn ʿAbd al-Barr's *al-Istīʿāb*, with a link to his entry in the Hadith Transmitters Encyclopedia.
- Added: three chains found in Mālik's *Muwaṭṭaʾ*, Ibn Wahb's *Jāmiʿ* and Ibn al-Ghaṭrīf's *Juzʾ*, written one to a line in the form HadithGraph reads. Each runs through al-Zuhrī, Muḥammad ibn Jubayr and Jubayr ibn Muṭʿim.
- Changed: `SSOT.md` credits turath.io, whose full-text search was used to check the ḥadīth against the books. Nothing is quoted from it.

Each chain was read in the Arabic text of the book it names. The chains of al-Bukhārī and Muslim themselves were not read, so none is given for them.

## 3.29.0

Two reading aids from hawramani.com, approved by the owner on 6 November 2026: the Hadith Transmitters Encyclopedia (hadithtransmitters.hawramani.com) and HadithGraph (hawramani.com/hadithgraph/).

- Added: a Glossary entry for Isnād and Rijāl that explains the terms and links to both tools and to the instructions for HadithGraph.
- Added: the Aḥmad page says where a reader can look up each transmitter in the chain of the ḥadīth it cites, and draw the chains. Both tools are listed under Sources there.
- Changed: `SSOT.md` credits Ikram Hawramani's two tools as reading aids. The site quotes nothing from them.

The theme fetches nothing from either site. The links open only when a reader clicks them. The two tools are third-party services: the Encyclopedia is a search over biographical dictionaries, and HadithGraph runs in the reader's browser on chains the reader types in.

## 3.28.0

Injīl and Tawrāt, which Lane's lexicon does not treat, now rest on the other classical dictionaries at arabiclexicon.hawramani.com. The owner asked for a second source on 6 November 2026.

- Added: the Glossary entries for Injīl and Tawrāt report the classical views. Ibn Manẓūr calls Injīl a Hebrew or Syriac name and records the view that it is Arabic; al-Fayyūmī gives the derivation from *najaltuhu*. Abū Mūsā al-Madīnī reads Tawrāt as "brightness and light", and al-Rāghib al-Iṣfahānī as "the book they inherited from Mūsā".
- Added: the pages on the Injīl and the Torah in Islam carry the same, with Jawharī's definition of the Injīl, Ibn Manẓūr's note on the ḥadīth "whose chests are their gospels", and the lexicons under Sources.
- Changed: `SSOT.md` names the dictionaries and says the English renderings of their Arabic are the site's own.

The modern view stays beside them: Jeffery traces Injīl to the Greek *euangelion*, and Tawrāt to the Hebrew *torah*.

## 3.27.0

Lane's Arabic-English Lexicon now backs more of the Arabic on the site, under the owner's approval of 6 November 2026.

- Added: Lane glosses for Zabūr, Rūḥ, ʿAbd, Ahl al-Kitāb, Naṣārā, Tawaffā, al-Māʾida and Fiṭra in the Glossary, each a few quoted words with a link to the entry.
- Added: the page on the end of ʿĪsā's earthly mission cites Lane on *tawaffā* (death or sleep), and the table page gives the Arabic derivations of *māʾida* beside the Ethiopic loanword view. Both list the lexicon under Sources.
- Not added: Injīl, Tawrāt, Muhaymin, Āya, Shirk and Sūra. The Lane text on the Hawramani site has no usable entry for them.

## 3.26.0

The Glossary and the Aḥmad page cite Lane's Arabic-English Lexicon. The owner approved the source on 6 November 2026.

- Added: short glosses from Lane for al-Masīḥ, al-Ḥawāriyyūn, Taḥrīf and Aḥmad in the Glossary. Each quotes a few words and links to the entry on arabiclexicon.hawramani.com.
- Added: the Aḥmad page cites Lane for the root ḥ-m-d and lists the lexicon under Sources.
- Changed: `SSOT.md` names Lane and the Hawramani site among the credits and says how a gloss is written.

The theme fetches nothing from that site. The links open only when a reader clicks them.

## 3.25.10

The settings and readme speak of the other sites in plain words, and the docs name the subfolder favicon step. No feature or setting removed.

- Changed: the Contextual links tab, its help text and the code comments in `inc/contextual-links.php` and `inc/security.php` say "the other sites" and "the shared phrase map". The `ctx_sister` option keys and the `ih-ctx-link--sister` class keep their names.
- Changed: `readme.txt` and `README.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.

## 3.25.9

The browser icon set is complete. No feature or setting removed.

- Added: `assets/images/favicon.svg` (the brandmark without its metadata, 832 bytes), `favicon.ico` (16, 32 and 48px), `favicon-32.png`, `apple-touch-icon.png` (180px on the paper colour), `icon-192.png`, `icon-512.png`, `icon-maskable-512.png` and `site.webmanifest`, all rendered from `assets/brandmark.svg`.
- Added: `inc/favicon.php`. The brandmark mode prints the SVG, 32px, touch icon, manifest and `theme-color` (#1f5c4a) on the site, the log-in screen and the admin. A custom favicon URL still prints that one link, and a Site Icon still gets WordPress's own tags.
- Added: `/favicon.ico` answers with the icon in brandmark mode, with a day's cache and an ETag (304 while unchanged; HEAD gets the headers alone). With a custom favicon URL it redirects there; with a Site Icon, WordPress redirects to it.
- Added: the error pages and drop-ins carry the brandmark as their tab icon, as a `data:` address, so it shows on any path and in a subfolder install.
- Changed: the favicon code moves from `functions.php` to `inc/favicon.php`, and the SVG link names `assets/images/favicon.svg` in place of `assets/brandmark.svg`.

## 3.25.8

Documentation only.

- Changed: the FTP update steps in `readme.txt` and `UPGRADING.md` send the theme's `.htaccess` file first, so its private files stay closed to visitors while the rest uploads.
- Changed: the Nginx theme rule in `README.md` matches `injil[.-]help[^/]*`, so it also covers the `-new` and `-old` folders of an FTP update, and the FTP steps tell Nginx sites to add it first.
- Changed: `.claude/skills/theme-docs/SKILL.md` takes the refreshed standard.

## 3.25.7

The anatomy of a Journal post, and the old commentary addresses fixed. No option key, function or hook was renamed or removed.

- Fixed: the November 2026 log shows 304 requests from 1 November for commentary addresses of 3.5 and earlier, such as `/quran/commentaries/az-zukhruf-57-65/jalalayn/`, answering 404 while their pages answered 200. The FTP log shows why. The PHP went up at 10:57 and `inc/data/tafsir/` at 11:10. A visit in between built the former-address map without the commentary pages and cached it for a week under the version alone. Two changes fix it. The map's cache key now carries a fingerprint of the data files (`injil_help_data_fingerprint()`: names, sizes and times), so it is rebuilt when they land. And `injil_help_former_commentary_target()` resolves every commentary address of an earlier scheme from the groups and works in `inc/data/commentaries.json` alone: the old group slugs, with or without a work, a part number (`tabari/2`) or a WordPress copy (`2-2`). The answer is a 301 to the published page, or a 302 to the nearest published page above it until the page is published. All 187 addresses the log shows resolve, with the commentary texts present or absent. `tests/former-redirect-test.php` covers the shapes.
- Added: the post's excerpt under the title (`ih-dek`), and in the meta row the reading time and "Updated" with the date when the post changed a day or more after it was published (`[injil_help_article_meta]`, `inc/article.php`).
- Added: "In short", the key points from a new Key points box (`_injil_help_points`) in the answer capsule's style, under the breadcrumb row. The WebPage `speakable` adds `.ih-points` when it shows.
- Added: the contents, a list of the post's sections from three level-two headings up. Headings without an id get one from their text.
- Added: the Sources list and the Notes framed together as one block (`.ih-sources`). The headings and lists stay as they were, so the citations read from them are unchanged. A Sources item with no italic title is now cited by its whole line, with its address when it has one.
- The FAQ on a post is the theme's FAQ style, as on the pages; the FAQPage is built from those same blocks, so it appears only when the questions are on the page. No byline was added.
- Licence: the theme is GNU GPL version 3 or later (`style.css`, `readme.txt`), with the full text in a new `LICENSE` file. Fonts, texts and images keep their own licences.
- New files: `inc/article.php`, `assets/css/article.css`, `tests/former-redirect-test.php`, `LICENSE`.

## 3.25.6

Documentation release. No option key, function, hook or address changed.

- `readme.txt` gains an Updating section: Git Updater, the uploader's "Replace active with uploaded", and FTP (show hidden files, upload to a temporary folder and rename it into place, never upload WordPress without `wp-config.php`). Its settings list covers the eight tabs (Reading was missing, and the count said seven), the log-in screen on Branding, the profile links on Sharing and the Error pages section. Three questions are new: the development files, the Security locks and the error pages. Its public text no longer calls the linked sites sister sites or the themes a network of seven.
- `README.md` lists all 25 files in `inc/` in the file map, `errors/`, `bin/`, `tests/` and the theme `.htaccess`, the Contextual links tab and the log-in keys on Branding, every filter the theme provides and a table of `wp-config.php` constants. It no longer says the theme has no test files, and it gives the test commands.
- `SSOT.md` records the folder on the live server, every filter and constant, the development-file clean-up, the test commands in the push checklist and the rule against calling the linked sites a network. The populate lock is stale after two minutes, as the code has it; the file said one.
- `UPGRADING.md` sorts the roadmap into Next, Later and Ideas, each item with its reason and evidence, drops what shipped (plates served from the Media Library, the tests in the repository), and adds the general update steps.
- The 18 font families carry 29 `fontFace` entries; the README said 18 entries.
- This file gains a 3.9.1 entry.

## 3.25.5

The rest of the fixes from the live log of November 2026: XML-RPC with a way to keep it for Jetpack, a server block for WordPress's own files, and the installer lock in the notes. No option key, function or hook was renamed or removed.

- The log showed 586 POSTs to `xmlrpc.php`, password guesses, answered with 200. XML-RPC is off as before while "Turn off XML-RPC" is on: `xmlrpc_enabled` is false, `xmlrpc_methods` is empty (the pingback methods go with the rest), the `X-Pingback` header and the RSD link go, and `xmlrpc.php` answers 403. It now stays on while the Jetpack plugin is active, which needs it, or with `define( 'INJIL_HELP_ALLOW_XMLRPC', true );` (`injil_help_sec_xmlrpc_allowed()`, `injil_help_sec_xmlrpc_off()`). The "Block xmlrpc.php" section of `.htaccess` follows the same test. Password logins through XML-RPC stay refused while the XML-RPC or REST switch is on.
- A second marked section in the site's `.htaccess`, "The Injil: deny direct core files", answers 403 for the PHP files in `wp-includes` (TinyMCE's loader and `ms-files.php` excepted), `wp-settings.php`, `wp-config-sample.php`, `readme.html`, `wp-admin/install.php`, `wp-admin/setup-config.php` and, while XML-RPC is off, `xmlrpc.php` (`injil_help_sec_core_lines()`). It carries WordPress's folder when WordPress sits in a subfolder of the `.htaccess` folder, and is left out when WordPress sits outside it (`injil_help_sec_core_prefix()`). On an Apache without mod_rewrite, `RedirectMatch 403` lines refuse the same files by their URL path (`injil_help_sec_core_base()`). `define( 'INJIL_HELP_ALLOW_CORE_FILES', true );` takes it out. A theme switch removes it with the xmlrpc.php section.
- The hourly `.htaccess` check runs again at once when what the sections should hold has changed: Jetpack switched on or off, a constant added, the XML-RPC switch moved (`injil_help_sec_htaccess_state()`). A failed write, or a `.htaccess` the theme cannot write, reads as "could not write" and is tried again on the next admin screen.
- Where the theme cannot write `.htaccess`, the Security tab shows both sections to paste after the WordPress section (`injil_help_sec_htaccess_snippet()`). On Nginx it points to the server-block rules in the README instead. It also says when Jetpack or the constant keeps XML-RPC on, and names the core-file section and its constant.
- `UPGRADING.md` and the README carry the installer lock. The site was taken over through an open `setup-config.php` while WordPress core sat without `wp-config.php`, a state in which the theme never loads. The notes give the rule that refuses `setup-config.php` and `install.php` once the site is installed, for `.htaccess`, an Apache virtual host and Nginx, and say never to upload core without `wp-config.php`. The `.htaccess` rule also covers WordPress in a subfolder. The README also gives the Nginx form of the core-file rules, with `xmlrpc.php` in a rule of its own for sites that keep XML-RPC on.
- `tests/live-logs-test.php` checks the switch, the Jetpack and constant cases, the lines and which paths they refuse and leave open, the subfolder prefix, the writing, retry and removal of both sections, and the paste lines. The rules were also run on Apache 2.4, with and without mod_rewrite, at the domain root, in a subfolder site and with WordPress in its own folder.

## 3.25.4

A page no longer fails when the structured data meets a malformed block, and a theme caught half uploaded answers 503. No option key, function or hook was renamed or removed.

- The fatal error on the front page (29 October and 1 November 2026, "Attempt to assign property "parsed_block" on null" in `class-wp-block.php`) came from `injil_help_expand_patterns()`. It swapped each `core/pattern` block for the pattern's blocks and left `innerContent` alone. A pattern that was not registered, as while the theme was being uploaded or when a stored template names a pattern that has gone, left a `null` with no inner block, and core's `WP_Block::render()` stopped the request inside `wp_head`. Visitors got a page cut off after the head.
- `injil_help_expand_patterns()` now puts each expansion in the place of its placeholder, one `null` per block, and stops a pattern that names itself. `injil_help_schema_normalise_block()` gives any block exactly one `null` per inner block. `injil_help_schema_render()` renders through both and, if a render still throws, reads the block's own markup (`injil_help_schema_block_markup()`). Every `render_block()` call in `inc/schema.php` goes through it, and if building the graph throws, `injil_help_schema_graph_safe()` returns an empty graph: the `wp_head` printer sends the page without it, and the Rank Math merge sends Rank Math's nodes as they are.
- A block with more inner blocks than placeholders used to lose the extra ones from the FAQ answers and quotations. They are read now.
- `injil_help_term_link()` (`inc/seo.php`) calls `get_term_link()` only for a term whose taxonomy is registered. The graph called it on every archive, and on a post type archive core read `query_var` on false (`taxonomy.php` line 4751).
- `functions.php` checks every file in `inc/` before it reads one, loads each inside a try and checks the flag each sets on its last line, so a file cut short where it still parses is caught too (`injil_help_theme_files()`, `injil_help_load_theme_files()`). A missing or half-written file is logged and visitors get a 503 page with `Retry-After` (`injil_help_serve_incomplete()`: the static page in `wp-content/injil-help-errors/`, then `errors/503.html`, then a few lines of HTML). The login screen, cron, AJAX and the command line go on without the theme. On 25 October 2026 a missing `inc/options.php` was a fatal error.
- The REST users routes answer only logged-in users (`injil_help_sec_hide_user_routes()`). `?author=N` goes to the About page before WordPress can redirect it to the author's slug (`injil_help_sec_author_query()`), and oEmbed answers lose the author's name and link (`injil_help_sec_oembed_author()`).
- A former address whose target page is missing, a draft or private now goes for now (302) to the nearest published page above the target, such as the group or work page of a commentary (`injil_help_published_ancestor()`). The logs showed about 650 requests for `/quran/commentaries/al-muminun-50/` and `an-nisa-155-159/` answered 404.
- The privacy page WordPress drafts on install held the path `privacy-policy`, so the theme counted the page as written and `/privacy-policy/` answered 404. `injil_help_installer_draft()` lets the content sync fill it in and publish it, when it is the page named in `wp_page_for_privacy_policy` and nobody has edited it. A privacy draft the owner wrote or changed stays a draft.
- The theme ships an `.htaccess` that refuses `.git*`, `.claude`, `tests`, `bin` and the Markdown files on Apache. On a production site the development files the release archive leaves out are deleted from the theme folder on the next admin screen (`injil_help_dev_cleanup()`). A local, development or staging site keeps them, and so does a local host name, a private address or a site that defines `INJIL_HELP_KEEP_DEV_FILES`.
- Every PHP file in `tests/` and `bin/` answers a web request with a 404 and runs nothing.
- `tests/schema-render-test.php` reproduces the fatal error with a block that has more placeholders than inner blocks, and checks the opposite shape, the front-page template with a pattern missing, the fall-back render, the term links and the 503 guard. `tests/hardening-test.php` covers the account-name guards, the redirect fall-back, the privacy page, the clean-up and the `.htaccess`.

## 3.25.3

The front page follows one story from top to bottom. No section, pattern slug, option key, function or hook was renamed or removed.

- `templates/front-page.html` renders the FAQs (`home-answers`) before Resources (`home-resources`), so the reader meets the objections after the evidence and ends on the sources and the corrections log.
- The FAQs carry the label "Part VI · The questions" (it was "In brief") and Resources "Part VII · Test it yourself" (it was "Apparatus"). The section headings are unchanged.
- The intros of the Five Gospels, Paul of Tarsus, Jesus in the Qur'an, the Gospel According to Islam, the FAQs and Resources each open with a line that leads on from the section before.
- `SSOT.md` and `README.md` record the order and the job of each section.
- The README says `injil_help_error_remove()` leaves the error pages in place on a network, as the code already did.

## 3.25.2

The web server error pages work on a site in a subfolder. No option key, function or hook was renamed or removed.

- `injil_help_error_install()` also writes a copy of each static page into `wp-content/injil-help-errors/` with the site's name and home address (`injil_help_error_static_files()`, `injil_help_error_file_source()`). The automatic install, the admin check, the status table and `injil_help_error_remove()` cover these copies as they cover the drop-ins. `injil_help_error_htaccess_snippet()` points at that folder. `errors/` stays as the copy for a site at the domain root.
- `CLAUDE.md` and `FARUQI.md` moved into `.claude/`, which `.gitattributes` already kept out of the release archive. Their two root entries in `.gitattributes` are gone, and `SSOT.md` and `.claude/CLAUDE.md` name the new paths, the check for the banned word among them.
- `injil_help_error_install()` puts a new file in place with a hard link, which fails when a file has appeared since the check, and checks an existing file again just before the swap. A file someone else wrote in the meantime is never replaced.
- The README says to take the `ErrorDocument` lines out of `.htaccess` when switching theme. `SSOT.md` lists `tests/error-pages-test.php` among the tests kept in the repository.
- `tests/error-pages-test.php` covers the static copies, with the `.htaccess` lines under a subfolder.

## 3.25.1

The error pages install themselves. No option key, function or hook was renamed or removed.

- `injil_help_error_auto_install()` runs `injil_help_error_install()` on `after_switch_theme`. `injil_help_error_maybe_install()` runs it on `admin_init` for a user with `edit_theme_options` when a file is missing, is another theme's leftover, or was written for another version, site name or home address (option `injil_help_error_pages_fingerprint`). The Install error pages button stays.
- A drop-in another theme left behind, marked "Written by the ... theme; safe to delete", is replaced at install (`injil_help_error_is_other_theme()`, state `theme`). A file without such a mark is still never touched.
- `injil_help_error_remove()` on `switch_theme` deletes the drop-ins that carry the theme's marker, and only those.
- `errors/504.html` (gateway timeout) in the design of the 502 page, with its words in `text.json`, and an `ErrorDocument 504` line in the section and the README.
- `tests/error-pages-test.php` covers the automatic install, the replacement, the removal and the 504 page.

## 3.25.0

The owner is declared as the schema author, in the markup only. No option key, function or hook was renamed or removed; two constants were added.

- `INJIL_HELP_SCHEMA_AUTHOR_NAME` and `INJIL_HELP_SCHEMA_AUTHOR_URL` (`inc/schema.php`) give the author Person its name and url, `https://menj.bio`. The sameAs list keeps the Theme Options entries and always includes `https://menj.bio`.
- `injil_help_schema_unname()` leaves the author Person's name, url and sameAs alone and strips the name from every other node, as before.
- Every page node now names the author Person. With Rank Math, its own Person nodes are removed, references to them point at the theme's author, and its Article and WebPage take that author.
- `tests/schema-graph-test.php` requires one author Person with the name, url and sameAs, the author on every page and article node, and the name nowhere else.

## 3.24.0

New answers on the Islamic Dilemma pages and a corrected reading of *muṣaddiq*. No option key, function or hook was renamed or removed.

- `patterns/islamic-dilemma-page.json` and `patterns/answers-page.json` carry three new questions, each answered in under 60 words: "Is there a Christian dilemma?", "Can the Qur’an reinterpret the Bible without calling it altered?" and one on Qur’an 3:81. The FAQPage markup is built from the same blocks, so it picks them up.
- The secular-form page reads *muṣaddiq* as confirming, declaring true, after 3:50, which states confirming the Torah and making lawful as two acts. Matthew 5:17 is now cited as the Christian reading of "fulfil", set against it.
- "The biblical dilemma" gains a paragraph on Daniel 9 rereading Jeremiah's seventy years and on the Qumran commentary on Habakkuk, and a line that the test proves too much and proves nothing for the Qur’an.
- `/islamic-dilemma/torah-in-islam/` adds Tawrāt as law and instruction, with the oral Torah marked as a scholarly view, and Genesis 18 and Moses' hand (20:22; 27:12; 28:32) as retellings.
- The Organization and author Person always list `https://menj.bio` in `sameAs`; `tests/schema-graph-test.php` checks it.

## 3.23.0

Error pages for the moments WordPress cannot build a page, and a `noindex` on the 404 page. No option key, function or hook was renamed or removed.

- `inc/error-pages.php` writes `wp-content/maintenance.php`, `php-error.php` and `db-error.php` when an administrator presses Install error pages at the foot of Theme Options. The handler checks `manage_options` and a nonce. A file is written to a temporary name and then renamed, so WordPress never reads half of one. On a network only the main site writes.
- Each file carries the marker `The Injil error page drop-in` and its kind. The button writes a missing file or one with that marker and leaves every other file alone. The table beside it reads not installed, installed, outdated or another file left alone.
- `maintenance.php` sends 503 with `Retry-After: 600`. `php-error.php` sends 500 and says "Something went wrong". `db-error.php` sends 503 with `Retry-After: 600` and says "We cannot reach our database". All three send `X-Robots-Tag: noindex`, the robots meta tag and `Cache-Control: no-store`.
- `inc/error-page-html.php` builds the pages in the site's paper, green and gold, with the brandmark inline and a dark version for a dark system setting. The style is inline and no WordPress function runs, so a page shows with the theme half uploaded or the database down. The words are in `text.json` (`errors`). Titles keep the title rule.
- `errors/403.html`, `500.html`, `502.html` and `503.html` are static copies for the web server's `ErrorDocument` lines, built by `bin/build-error-pages.php`. The README lists the `.htaccess` lines.
- The 404 page sends `noindex, follow`.
- `tests/error-pages-test.php` checks each status, header and wording, runs each file without WordPress, checks the installer against foreign and outdated files, and compares `errors/` with the builder.

## 3.22.0

The log-in screen gets a switch, a note and a pass for WCAG 2.2 AA. No option key, function or hook was renamed or removed.

- Theme Options › Branding has a Log-in screen card. `login_design` (on by default) turns the theme's dress on wp-login.php on or off; `login_message` adds one line of plain text above the form, on the log-in screen only.
- While a plugin that styles the log-in screen is active (LoginPress, Custom Login, Login Logo, Branda, Admin Custom Login, Login Designer, Erident), the theme leaves the screen to it. The filter `injil_help_login_plugin_active` adds others. WPS Hide Login only moves the address, so the design follows it there. The title tag keeps the site's rule either way.
- The body carries `ih-login`, and `ih-login--interim` in the pop-up shown when a session expires. The pop-up drops the lattice and sets a tighter column.
- Focus rings and field edges use the green and the muted brown, which reach 3:1 against the ground; the gold stays as ornament. The links under the card, the checkbox and the show-password button are at least 24px. Phones get a card with less padding.
- The closures in `inc/login.php` are named functions now, so a child theme can unhook them.
- `tests/login-test.php` checks the switch, the plugin check, the classes, the note and every title.

## 3.21.2

Two faults in the search base, found by the review of the same code on the TBE theme. No option key, function or hook was renamed or removed.

- A post type registered on `init` after priority 1 could take the stored base. The late `init` hook switched to the fallback but flushed while `$wp_rewrite->search_base` still held the old base, so the rebuilt rules kept it. The hook now sets the base in force on every load, before any flush, so the rules and the search links agree.
- When a post type or taxonomy registers `search` itself, the fallback was reserved too. A refused base now falls back to the first free one of `search`, `find` and `search-results` (`injil_help_search_fallback_base()`), and the notice names the base used.
- The page check exempted `search`, so a page at `/search/` lost its child paths to the search rule. Every base is checked against the pages now, the fallback candidates included.
- When `search`, `find` and `search-results` are all taken, the fallback numbers the last (`search-results-2`, `search-results-3` and on) until one is free.
- `tests/plugin-features-test.php` checks all of these.

## 3.21.1

A review of the matching change on the TBE theme found two faults in the search base under Settings › Permalinks. No option key, function or hook was renamed or removed.

- The help text said the base takes letters, digits and hyphens only, but `sanitize_key()` kept underscores. `injil_help_search_clean_base()` now removes them, so `my_search` is stored as `mysearch`, and the help text says so.
- A base that WordPress keeps for itself (`feed`, `page`, `tag`, `author`, `wp-json` and the like) or the Journal's base would have clashed with those rewrite rules. So would the address of a page: a base of `gospels` would have turned `/gospels/mark/` into a search. Such a base is refused on save with a notice, and `search` is used. The list is in `injil_help_search_reserved_bases()`, with a filter of the same name.
- The reserved list also takes the live category and tag bases from Settings › Permalinks and the rewrite slug of every registered post type and taxonomy, through `injil_help_search_live_slugs()`.
- A base stored before it was refused left the saved rewrite rules on the old base. The option `injil_help_search_rules_base` records the base the rules were built with, and `init` flushes once when the base in force differs.
- An array posted for the field (`injil_help_search_base[]=x`) made `sanitize_key()` throw a TypeError on PHP 8. The value is checked with `is_string()` first.
- `tests/plugin-features-test.php` checks all of these.

## 3.21.0

The owner asked for four plugins to be built into the theme: the Minimalist Social Icons Pack, Reading Progress Bar, Unlist Posts & Pages and Pretty Search Permalinks. No option key, function, hook or class was renamed or removed.

- What existed already: the share row used ten icons from the Minimalist Social Icons Pack as CSS masks, and the SEO tab had the sameAs profile list for the graph. Both are kept as they were. The theme had no reading bar, no unlisting and no search rewrite.
- Profile links (`inc/social.php`, `assets/css/social.css`). Theme Options › Sharing has a new Profile links card with an address field for each of 13 networks and a switch, on by default, for the footer. The icons are inline SVG with `fill="currentColor"`, `aria-hidden` and `focusable="false"`; each link is named by its `aria-label` and is 44 pixels square. The row shows under the footer links, and anywhere through the `[injil_help_social]` shortcode or the new Profile links pattern (`inc/data/patterns/profile-links.json`). Six icons are new in `assets/icons/social/` (Instagram, YouTube, TikTok, Mastodon, GitHub, Substack), each stripped of its title and role. With no address set, nothing is printed and no stylesheet loads. Filter: `injil_help_social_networks`.
- Reading progress bar (`inc/progress.php`, `assets/css/progress.css`, `assets/js/progress.js`). A new Reading tab sets it on or off, the post types, the top or bottom edge, a height of 1 to 12 pixels and the colours of the bar and its track. It shows on single posts and pages, never on the front page, and the two files load only there. The script uses a passive scroll listener and one `requestAnimationFrame` per frame and moves the fill by a transform. Reduced motion drops the transition. Above 600 pixels a top bar starts under the admin bar; below that the admin bar scrolls away and covers the bar until it does. The bar is `aria-hidden`: the scroll bar already tells every reader where they are, and a live progressbar would be announced on every scroll. No bar prints while the plugin is active.
- Unlisted posts (`inc/unlist.php`, `inc/unlist-admin.php`, `assets/js/unlist-admin.js`). Each public post type gets an Unlist box in the editor sidebar, an Unlisted column, a Quick Edit checkbox, a Bulk Edit choice, the "Unlisted" post state and an "Unlisted (n)" view. An unlisted post opens at its address and is left out of the home page, archives, feeds, search, REST collections, Query Loops, the core sitemaps, Rank Math's sitemap, the image sitemap, `wp_list_pages()`, the page-list block, the previous and next links and the "Read next" row. Its head carries `noindex`, set through `rank_math/frontend/robots` when Rank Math writes the head. Admin screens, and AJAX calls that come from this site's admin, still see it, as in the plugin. Each post keeps its state in the post meta `_injil_help_unlisted`, and every save rebuilds the option `injil_help_unlisted` from that meta, so two saves at once cannot undo each other. The list is mirrored to the plugin's `unlist_posts`. When the plugin has changed that list (on a site that ran it, or after it was switched on again and used), the theme takes the change over on its next read. The image sitemap reads the plugin's list while the plugin is active. Filter: `injil_help_unlist_enabled`.
- Search addresses (`inc/search-permalinks.php`). `/?s=term` answers 301 to `/search/term/`, and `/?s=term&paged=2` to `/search/term/page/2/`; other query arguments are carried over, arrays such as `post_type[]` included, and an empty search is never redirected. The base is set under Settings › Permalinks › Optional, as the plugin does, in the option `injil_help_search_base`. `INJIL_HELP_RULES` goes to 5, so the rewrite rules are flushed once after this update and never on an ordinary load. Filter: `injil_help_search_permalinks_enabled`.
- Each of the three behaviour features steps aside while its plugin is active.
- `tests/plugin-features-test.php` checks the unlisted filtering and the search addresses.

## 3.20.2

The Schema Markup Validator run of 4 November flagged two faults in the graph. No option key, function, hook or @id was renamed or removed, and every policy address stays.

- The speakable `cssSelector` named `.entry-content > p` on every page. The front page is built from its template and has no `.entry-content`, and the answers page puts its paragraphs inside groups, so the selector matched nothing on either. The new `injil_help_schema_speakable_selectors()` gives `h1` on every page, `.ih-cover-lede` where the hero lede is, `.ih-intro` where a section intro is (front page excepted), and `.entry-content > p` only when a paragraph block sits at the top level of the post's content.
- The Organization carried `masthead` and `verificationFactCheckingPolicy`, which schema.org defines on NewsMediaOrganization only. The node is typed `["Organization", "NewsMediaOrganization"]` now, and both properties keep their addresses (/about/ and /method/).
- A version change rewrites the starter pages and the Journal posts the theme wrote. `injil_help_page_is_edited()` counted a post with no `_injil_help_hash` as unedited, so on the first admin load after an update both seeders overwrote any page or post the theme had never stamped, whatever the owner had put in it. A post with no stored hash counts as edited now, and both seeders keep it. "Update all pages from the theme" still writes such a page.
- The speakable classes are matched as whole tokens of the `class` attribute, so a paragraph with `ih-intro-extra` gives no `.ih-intro` selector.
- `tests/schema-graph-test.php` renders each starter page and the front page and checks each speakable selector against that markup, and a page with no SpeakableSpecification fails. It also fails a node that carries `masthead` or `verificationFactCheckingPolicy` without the NewsMediaOrganization type. Both checks fail on 3.20.1.
- `tests/journal-test.php` strips the hashes from two Journal posts and from a customised starter page, then runs the seeders: all 3 must come through untouched, and a forced page update must still write the page. These checks fail on 3.20.1.

## 3.20.1

A CodeAnt finding on the sister themes: Theme Options built every panel on every load. Here the Content tab ran `injil_help_starter_pages()` and one `injil_help_find_page()` lookup per starter page whatever tab was open. No option key, function or hook was renamed or removed.

- The starter page list and its two buttons move into `injil_help_render_starter_pages()`. The screen builds it only on `?tab=content`. On any other load the Content tab holds a placeholder with an "Open the Content tab" link, and `admin.js` fetches the list the first time the tab is shown, through the new `wp_ajax_injil_help_starter_pages` action. That action checks `edit_theme_options` and the `injil_help_starter_pages` nonce (localised as `injilHelpPopulate.pagesNonce`).
- The confirm prompt and the batched page writer bind through delegation on the screen, so the fetched buttons work as before.
- The placeholder gets `aria-busy` from `admin.js` when the fetch starts, so it is never left busy where the script or `fetch` is missing.
- The `?tab=` read checks `is_string()` first, so `?tab[]=x` cannot make `sanitize_key()` throw a TypeError on PHP 8.
- `admin.js` opens the tab named by `?tab=` when the address has no fragment.
- The settings fields stay in every panel, so a save from any tab keeps the others. The security reports were already fetched over admin-ajax and are unchanged. The server markup carries no `tabindex="-1"`; the script sets the roving tabindex.

## 3.20.0

The owner's upgrade rules of 4 November 2026, applied without removing a feature or renaming a public identifier. The theme folder keeps its name, `injil-help`.

- Theme Options is rebuilt to the settings design system of the brief. Cards replace every `form-table`. The tabs are a WAI-ARIA tablist: `role="tab"` links with `aria-selected`, a roving `tabindex`, arrow keys, Home and End, and no reload. They scroll sideways on a narrow screen. A header carries the icon, the title, a line of description and the version; a footer links to the theme details and Site Health.
- Every on-off setting is a switch (a checkbox with `role="switch"`), the ten networks and both post types included. Content width, ornament, parallax, the gospel layout and the SEO output are selector cards (radio inputs with an active border). The two contextual-link limits are range sliders whose value shows in an `<output>` as they move. The nine colour pickers sit in a responsive grid. Below 782 pixels rows stack, controls go full width and the cards fall to one column.
- Each tab opens with a note on how to use it.
- `assets/css/admin.css` and `assets/js/admin.js` are rewritten and still load only on `appearance_page_injil-help-options`. The script has no globals beyond the localised settings it already read. New helpers in `inc/options.php`: `injil_help_ui_row()`, `injil_help_ui_switch()`, `injil_help_ui_toggle()`, `injil_help_ui_cards()`, `injil_help_ui_range()`, `injil_help_ui_input()`, `injil_help_ui_card_open()`, `injil_help_ui_card_close()`, `injil_help_ui_usage()` and `injil_help_options_tabs()`. `injil_help_sec_field()` and `injil_help_sec_render_settings()` keep their signatures and print the card layout. Every existing option key, default and sanitiser is unchanged; one key is new, `remote_images` (below). As before, the Security switches still need `manage_options`.
- Each switch is named by its action ("Turn off XML-RPC", "Show share links on posts", "Show X in the share row"), with its explanation attached through `aria-describedby`.
- `injil_help_render_options()` checks `edit_theme_options` before it prints anything.
- Privacy: a plate whose only copy is on Wikimedia Commons or Pexels is left out of the page until the Media Library holds it. The new option `remote_images` (off by default; Theme Options › Content) and the filter `injil_help_remote_images` bring back loading from the source. `injil_help_pattern_images()` lists the four Commons plates of the patterns that `images.json` does not carry, and the admin-load copier fetches them too, on a budget of their own so a failing page plate cannot hold them back. A page with a featured image of its own still gets its plate copied. An option lock (`injil_help_image_lock`, stale after 5 minutes) stops two admin requests copying the same plate at once. The Privacy page says so.
- `title-tag` and `automatic-feed-links` are declared in `after_setup_theme`; core gave them to the block theme already.
- `readme.txt` gains Description, Features, Usage, FAQ, Privacy, Upgrade Notice and Copyright and licences sections. The last lists every bundled font, image and script with its licence and source.

## 3.19.0

A mobile and accessibility pass, made to two of the owner's briefs of 4 November 2026: the mobile-first theme audit and the WCAG 2.2 AA policy. Pages were rendered at 9 widths from 320 to 1280 pixels and checked with axe-core, the keyboard, text spacing and a 200% zoom. No page scrolled sideways before or after.

- `assets/css/responsive.css` is new and loads after the ornament on every view. Base rules serve the phone; the media queries say where each stops.
- The keyboard focus ring is two rings: a 2px outline in the ink colour on a 2px halo in the page colour, swapped on the green panels. One of the two stays visible whatever the Colours tab holds. The gold ring measured 2.3:1 against the parchment, under the 3:1 WCAG 1.4.11 asks for.
- At 320 and 360 pixels the menu button sat on top of the site title and hid "Injīl". The title now takes a second line there; from 600 pixels the header is as it was.
- Footer links, breadcrumbs, post categories, the previous and next links, page numbers and the share buttons are 44 pixels tall on phones and touch screens. Page numbers are 24 pixels wide on every screen (WCAG 2.5.8); the digits were 9 pixels wide and 13 apart. The icon-only share links are 44 pixels wide on phones as well as tall.
- The Greek glosses in the menu, the footer and the section heads carry `lang="el"`, and two Arabic words in running text carry `lang="ar"` (WCAG 3.1.2). The glosses in the patterns are wrapped in a span, so the paragraph blocks stay valid. The pages built from these patterns, and `/islamic-dilemma/what-is-injil/`, are rewritten once after the update; a page the owner edited is kept.
- The Copy link button announces "copied" or the failure through a polite live region (WCAG 4.1.3).
- The header menu's Journal item is named "Journal" in the structured data; it read "JournalΗΜΕΡΑ" since 3.18.0. `injil_help_schema_navigation()` now drops each gloss span before it strips the tags, in place of a list of known glosses, and `tests/schema-graph-test.php` checks every name.
- A long word in a plate caption breaks instead of spilling past the panel when the reader widens the text spacing (WCAG 1.4.12).

## 3.18.1

Every image the structured data refers to now has a node in the same graph.

- The cause: the page's `primaryImageOfPage` pointed at the featured image's uploaded address, while the theme made `ImageObject` nodes only from the figures in the body. When the two addresses differed, the reference pointed at nothing. On 3.13.1 they always differed, since the figures still loaded from Commons; on 3.18.0 they still could, for instance after a file was stored again as AVIF. `/islamic-dilemma/` and `/gospels/mark/` showed it.
- The featured image now gets its own `ImageObject`, with the caption, credit and licence of its `images.json` entry (found through the Commons file recorded on the attachment). A figure of the same file becomes that node, so the image is described once. The match is on the file (its Commons name, or the uploaded file name without its size suffix and extension), so a figure with a missing or different licence link still merges.
- Any reference to an image address that no node defines is given an `ImageObject`, in the theme's graph and in the Rank Math merge alike, where Rank Math's own `primaryImageOfPage` or Article `image` may point at an upload it does not define.
- `encodingFormat` follows the address first, so an AVIF or WebP copy is described as AVIF or WebP. `image/avif` is known.
- A cited journal article in a Sources list carries a `headline`.
- `tests/schema-graph-test.php` gives every page with an image a sideloaded featured image, half of them AVIF, and has Rank Math refer to it. It fails on any unresolved `@id`, on a referenced image without `contentUrl`, `creditText` or `license`, on any article node of any Article subtype, NewsArticle and TechArticle among them, nested or not, without a headline, and on a second ImageObject for the featured file when the figure's licence link is missing or changed.

## 3.18.0

The site has a Journal: dated posts beside the pages.

- The Journal page is at `/journal/`, a starter page with the new template `templates/page-journal.html`, which lists the posts newest first. The reading settings are left alone. The header menu and the footer's Reference list link to it.
- Posts live at `/journal/<slug>/` (`inc/journal.php`: a rewrite rule and the `post_link` filter). An old `/<slug>/` address redirects there through WordPress's canonical redirect. `INJIL_HELP_RULES` is 4, so the rules are flushed once after the update.
- `templates/single.html`, `archive.html` and `home.html` are restyled to match the theme. Their CSS is `assets/css/journal.css`, loaded on those views only.
- A post's breadcrumb reads Home, Journal, the post, in the visible row and in the `BreadcrumbList` alike (`injil_help_breadcrumb_parents()`). Each post is a `BlogPosting` in the page's one `@graph`, with its citations from the Sources list.
- The posts are JSON in `inc/data/posts.json`, in the same compact markup as the pages. `injil_help_journal_seed()` writes them once per version with the fixed `post_date` each entry carries. A past date is published at once; a date still to come is scheduled, and WordPress publishes it on the day. A second run writes nothing. A post you edit or bin is kept as it is.
- 8 posts: 3 in October, 1 on 15 November and 4 in December, from the woman taken in adultery to the peace of Qur'an 19:33. Their title tags are in `inc/data/seo-titles.json` under `journal/<slug>`.
- The WordPress sample post is still binned on activation.
- `tests/journal-test.php` checks every entry (a slug of words only, the title tag length, 700 to 1,100 words, notes and sources, links to pages that exist) and the seeding: the status from the date, the exact date, a second run that changes nothing, and kept edits. `tests/schema-graph-test.php` now also builds each post's graph.

## 3.17.0

Pages can now carry more than one image.

- An entry in `inc/data/images.json` may add `"more"`: up to three further images, each with `file`, `alt`, `caption` and `credit`. They are placed after paragraphs, evenly through the text and clear of the notes. The first image stays where it was.
- The images are manuscripts and inscriptions from Wikimedia Commons, as `SSOT.md` requires. 112 images now stand on 61 pages: the 27 gospel sections that had none are covered where Commons has a fitting manuscript, and 26 pages gained one to three more.
- A sideloaded image is stored in the Media Library as AVIF, or as WebP when it is under 1000 pixels wide, scaled to at most 1600 pixels. A server whose image library cannot write the format keeps the source format. Nothing is added to the theme: the files load from Commons until the admin pass copies them.
- The admin pass that gave pages their featured image now also copies the extra images, six images per admin load, and records failures for a day.
- The Qur'an translation, the base text and the fonts are unchanged.

## 3.16.0

- The Read next row carries the owner's pixel arrow after its label (`assets/images/arrow-next.webp`, in the ornament layer of `assets/css/ornament.css`, so Ornament off removes it). Each is animated WebP drawn at its own pixel size, for decoration only; the link text is unchanged. Readers who ask for reduced motion see a still first frame.

## 3.15.0

- The Islamic Dilemma page credits its source study by title only. The author's name no longer appears on the front end.

The structured data takes the shared model of the network's schema plan (3 November 2026). Every type the graph carried before stays. The owner keeps all schema.org markup, including the types Google does not show.

- The Qur'an verses shown in English (the `ih-vq` reference spans) are each a `Quotation` with its text and reference, under a `Chapter` for its surah, which is part of the Qur'an `Book` (now with `genre` Scripture). The article cites them.
- The two full texts of Thomas carry an `ItemList` of their sayings in order, each a `Quotation`. The timeline carries an `ItemList` of its events in order.
- Every glossary term has its own `@id` and `inDefinedTermSet`. A term whose entry reads "(also spelt Injil, Injeel)" lists those spellings as `alternateName`; such entries were missed before.
- Images take their credit, licence, licence page, format and photographer from `inc/data/images.json`, and their width and height when the page gives them.
- The subjects in `inc/data/schema-entities.json` are defined once per page with the `@id` home URL plus `#entity-` and the key, and referenced by that `@id`. The four canonical gospels are new entries; the comparison tables are `about` the gospels their columns name.
- The header links are parts of the page's `SiteNavigationElement`. The site links in the body (outside "Read next") are `significantLink`.
- Articles add `abstract` (the first paragraph), `dateCreated`, `copyrightYear`, `accessMode`, `accessModeSufficient` and `accessibilityFeature`.
- With Rank Math, these fill what its Article and WebPage leave empty, in its one graph.
- The calligraphic mark is removed from every value, and a paragraph that names the owner is never used as an abstract.
- `tests/schema-graph-test.php` builds all 181 starter pages and checks each graph, alone and merged with Rank Math: valid JSON, unique `@id`s, every reference resolved, the required properties present, and no mark, owner's name or banned word.
- An Author name in Theme Options that holds the owner's name gives way to the site name. A last pass over the theme's graph and the merged Rank Math graph removes the owner's name from every value, author nodes included. The theme matches the name by SHA-1 digest and never writes it.
- A saying of Thomas that runs over several paragraphs, Saying 3 among them, is now quoted whole.
- A Pexels image takes its format from its address, since its key in `images.json` has no extension.
- A caption that reads "Photograph by" names the photographer as `creator` and `copyrightHolder`, as a "Photo:" credit already did.
- The test puts a stand-in owner's name in the Author name and in Rank Math's author, and fails if any word of any string matches a withheld digest. It also fails on a second definition of a nested `@id`, excuses only the `@id`s of its stand-in Rank Math graph, and fails when the page, Quotation, DefinedTerm, Chapter or Event totals fall below those of this release.

The new code is `inc/schema-extend.php`. The credits page lists no image one by one, so it gets no image list; no manuscript has a page of its own, so there is no `ItemPage`.

## 3.14.1

Links to the sister sites follow their new addresses. On 3 November 2026 the owner ruled that no address on the network carries a verse number, a count or a year, and every site answers its old addresses with a 301.

- `inc/data/network-links.json` is the same file in all seven themes again. This site's copy already held the paths from 3.11.0, and the others now carry them too. It takes `/journal/prophet-like-moses/` on Abrahamic Religions, `/deuteronomy-prophecy-and-the-paraclete/`, `/crusades-facts/`, `/taqiyya-myths/` and `/islamophobia-facts/` on Best of Islam, `/articles/sword-verse-jizya/` on Compelling Evidence and `/rebuttals/quran-wife-beating-verse-in-context/` on murtadd.org.
- The front-page Qur'an section (`home-quran` pattern) links the Best of Islam article at `/deuteronomy-prophecy-and-the-paraclete/`.

No address on this site changes.

## 3.14.0

Google's SEO Starter Guide, applied where `SSOT.md` allows. The structured data types themselves are unchanged; the conflicts are listed for the owner below.

- Archives (terms, post types, dates, the posts page) print `<link rel="canonical">`, with `/page/N/` on paged views. Before, only the front page and single pages had one.
- The core users sitemap is off, and an author archive (`/author/…/` or `?author=`) answers 301 to `/about/`. Every page is published under the site's name, so the archive only repeated the site under the account's name.
- A plate (`.ih-plate`) whose image the theme has sideloaded into the Media Library is served from there, with its class `wp-image-{id}`. WordPress then adds width, height, srcset and lazy loading. Commons serves no size with its redirect, so the browser could not reserve the space. A plate with no local copy loads lazily and decodes asynchronously, except the front page cover image.
- An image sitemap at `/image-sitemap.xml` lists each page that has an image entry, with its featured image (or the source file when the sideload has not run). `robots.txt` names it. With Rank Math's sitemap on, Rank Math lists the images and the theme's sitemap stands down.
- The front page cover image is fetched at high priority, with no lazy loading and no async decoding, so it paints with the page. The image sitemap now opens with the front page and that cover: the Media Library copy once sideloaded, else the address in the hero pattern.
- The author Person carries a `url` when the Author URL option is empty: the About page. Google's Article guidance asks for one.
- All 181 starter pages were run through the title builder: every title is under 60 characters, none is cut and none repeats.

Left for the owner. Google's list of supported structured data leaves out several types that `SSOT.md` keeps: `FAQPage`, `SearchAction` on WebSite (the sitelinks search box was retired in November 2024), `SpeakableSpecification` on pages that are not news, `Event` for the timeline (Google reads Event as something people can attend), `Dataset` for the correlation page (no downloadable data), and the page-element nodes (`WPHeader`, `WPFooter`, `SiteNavigationElement`). They stay until the owner rules on them.

## 3.13.1

Fixes to the Security tab and the starter pages.

- The spam patterns carry the `i` flag, so upper-case Cyrillic is caught on hosts without mbstring.
- The spam gate exempts a post only when it carries `_injil_help_hash`, or when the theme itself is writing its pages. A matching title or slug grants nothing, so a deleted starter slug cannot shelter a new post. XML-RPC, REST without a cookie session and WP-CLI count as outside the editor; the theme's own page writing does not.
- Private posts stay private. Only Publish and Scheduled are held as Pending; a private post that reads as spam is logged as `flagged-private`.
- Trashed spam answers 410 at its query address, /?p=ID, as well as at its permalink.
- The daily tallies are folded with a delete that removes only the value read, so a late increment is kept for the next fold. The attack table holds 30 days, today included.
- Failed logins older than 24 hours drop out of the notice and the report at once, and a count restarts when its first failure is more than a day old.
- .htaccess is reported as written only when WordPress confirms the write.
- The reports on the Security tab load when the tab is opened, so the other tabs of Theme Options no longer pay for their queries. The trash button stays off for the whole of a scan.
- `tests/security-detector-test.php` fails when `inc/data/` or its page files are missing or unreadable, and checks upper-case text against the raw patterns.
- The former-URL map is cached by `INJIL_HELP_VERSION`. Its 301 goes out only to a published page. A `-N` copy without the theme's hash is treated as edited: it becomes a draft and never goes to the bin.

## 3.13.0

- The former-URL redirect sends its 301 only once the page stands at its present address. While an update is still moving pages, the slug-history handler sends a 302 instead, so no browser or search engine caches a permanent redirect to an address that would still answer 404.
- Refused XML-RPC requests and other security counters are now one atomic upsert on a small daily row, folded into the thirty-day counts once a day, instead of a rewrite of the whole counts option on every request.

The protection built for the Abrahamic theme (2.87.0) after the October 2026 attack on abrahamic-religions.com, ported here: password guessing through XML-RPC from 701 rotating addresses under forged "Jetpack by WordPress.com" user agents, a correct password found, then a casino spam post every 18 to 20 minutes through wp.newPost under the owner's own account.

- New `inc/security.php`, `inc/security-detector.php`, `assets/js/security.js` and `assets/css/security.css`. The application-password filter moves from `functions.php` into `inc/security.php`; its setting, `block_app_passwords`, and its default are unchanged.
- Theme Options › Security grows from one switch to five, all on by default: Turn off XML-RPC (`block_xmlrpc`: xmlrpc.php answers 403, counted per day rather than logged per request, and on Apache a "Block xmlrpc.php" section is kept in .htaccess), Block application passwords, REST API changes only from a logged-in browser (`block_rest_writes`: a logged-in write must come from a cookie session with a valid `wp_rest` nonce; anonymous requests, reads, the block editor and Rank Math are unchanged), Hold suspected gambling spam as Pending (`spam_gate`) and 410 Gone for removed spam (`spam_gone`).
- A password sent through XML-RPC is refused even when XML-RPC is switched back on, and an admin notice says the password is known. Failed logins are counted by account name, since the attack changed address on every try.
- The spam gate holds as Pending any post or page that reads as gambling spam, and anything published from outside the editor. The pages the theme writes are exempt: they carry `_injil_help_hash` (see 3.13.1).
- The Security tab carries a batch scan (100 at a time) with a move-to-Trash button (never a permanent delete), clean-up of empty spam categories on request, buttons to revoke all application passwords and log out all sessions, reports (administrators, attacks per day, accounts being guessed, posts per day, burst publishing, starter pages with gambling links) and the security log. Only administrators (`manage_options`) see or change any of it.
- `define( 'INJIL_HELP_SECURITY_LOCK', false );` in wp-config.php turns the XML-RPC, application-password and REST locks off without changing the options.
- `tests/security-detector-test.php` scores every page definition, pattern and string in `inc/data/` (15,961 items) at zero and flags all 52 attack samples. The bare word "bet" (the Hebrew letter), "slot", "spins" and "odds" no longer count, so Bethlehem, Bethel, the alphabet, "Mary spins purple thread" and the Bonus pages read clean.

- Every URL the site had before stays alive: a former path redirects to the present word-based URL with a 301. The map comes from the `former` lists the pages already carry, so it covers the 27 numbered gospel sections, the nine commentary groups with verse numbers in their slugs, every numbered commentary part and /about-the-author/. WordPress copies of these (/gospel-according-to-islam/1-2/, /quran/commentaries/al-imran-33-64/tabari/2-3/) and of a present path (/about-2/) redirect too, and so does any address below a former path.
- The update now clears copies in every case. Before, a `-2` copy survived when the page itself had already moved. Now unedited copies go to the bin and edited ones become drafts.
- The redirect for /about-the-author/ is folded into the general one.
- Scan of all 176 page paths: none carries a verse number, a numeric prefix or a `-N` suffix.

## 3.12.0

The log-in screen, and structured data for every element and piece of content that fits a schema.org type.

- The log-in screen wears the site's dress in place of the WordPress defaults: the brandmark and the site name in Kagnue, linking to the site; the gloss of the header, وَلۡيَحۡكُمۡ أَهۡلُ ٱلۡإِنجِيلِ (Q 5:47), in KFGQPC Hafs; the gold star lattice and the washes of the front-page hero; a card with Evangelion labels, a gold focus ring and a green pill button. `assets/css/login.css` reads only the theme.json tokens, which `inc/login.php` prints on that screen with the font faces and any colours set under Theme Options. The words are in `text.json` (`login`), and the title tag reads "Log in | The Rightly-Guided Injīl".
- `inc/schema-content.php` adds to the graph:
  - the editorial policies on the Organization (publishingPrinciples, verificationFactCheckingPolicy, correctionsPolicy, actionableFeedbackPolicy, masthead);
  - the page's elements: WPHeader, SiteNavigationElement and WPFooter on every page, mainContentOfPage, the notes and the share row as WebPageElements with their CSS selectors;
  - the share row's networks as ShareActions, and the "Read next" row as relatedLink;
  - 263 Claims on 43 pages, from the claim labels and the status badges;
  - each objection-and-reply block as a Question, the best Christian reply as suggestedAnswer, the response as acceptedAnswer;
  - the 32 claims on the responses page, each with the article it first appeared in;
  - the corrections log as 5 CorrectionComments, each also on the page it corrected;
  - the Qur'anic glosses as Quotations tied to their verse;
  - the 20 rows of the manuscripts table as Manuscripts;
  - the Thomas full texts (Mattison; Patterson and Meyer) and The Clear Quran (Mustafa Khattab) as translation CreativeWorks;
  - each part's subjects as about and mentions, from the new `inc/data/schema-entities.json`, with Wikidata sameAs only where the identity is certain (Paul of Tarsus, the Torah, the Bible, the New Testament, Islam, Christianity, Muḥammad, Maryam).
- The 404 page has a graph; the log-in screen has none, since WordPress marks it noindex.
- The 404 page is the site's own: a green hero with the gloss of Q 1:6, ٱهۡدِنَا ٱلصِّرَٰطَ ٱلۡمُسۡتَقِيمَ ("guide us on the straight path"), a large 404 in Kagnue, a search field, and the six parts of the website in a row-of-three grid of tinted, numbered cards. The page is the JSON pattern `inc/data/patterns/page-404.json`; `templates/404.html` only places it.
- Checked by running the graph for all 181 pages, the front page and a 404: 183 graphs, every node typed, none of the new nodes empty, the largest graph 31 KB.

## 3.11.1

Fixes from a review of the 3.9.0 to 3.11.0 code and an audit of all 181 pages against SSOT.md.

- The redirect from a moved page runs at `template_redirect` priority 9, before WordPress's `redirect_canonical()` guesses at a 404, so the old address always goes where `slug-history.json` says.
- The structured data took the journal of a quoted article from a point found with `mb_strpos()`, a character count, and cut there with `substr()`, which counts bytes. With curly quotes and transliterated names before it, the cut fell early, and a title with an italic word in it would have given that word as the journal. It now uses `strpos()`. No citation on the site was affected yet: 0 of 151 change.
- Theme Options, SEO: the home and pillar title fields say how many characters fit beside " | " and the site name, and that a longer title is cut.
- A comment in `functions.php` now says every pattern is JSON.
- `injil_help_title_room()` gives the characters left beside " | " and the site name, never below 0, and both the title tag and the Theme Options hint use it; a site name over 56 characters showed a negative number in the hint.
- Leave the gospel of Paul of Tarsus said "Paul’s formula" once; it now says "the formula of Paul of Tarsus", as SSOT.md asks. The rest of the audit found no breach: every page has inbound links, every key in images.json, seo-titles.json and related.json is a page, the laʿnat Allāh mark stands only in its 4 recorded places, and the em dashes left are in reproduced texts (The Clear Quran on /quran/passages/ and Shafaat's Introduction).

## 3.11.0

URL slugs drop the articles "the", "a" and "an": 32 of the 181 pages move. Every old address answers with a 301 to the new one.

- The pillar page moves from /the-islamic-dilemma/ to /islamic-dilemma/, and its 4 child pages with it; What is the Injīl? becomes /islamic-dilemma/what-is-injil/.
- /paul/leave-the-gospel-of-paul/ becomes /paul/leave-gospel-of-paul/.
- 2 commentary groups and their 16 work pages move: /quran/commentaries/table-and-questioning/ and /quran/commentaries/son-of-mary-as-example/.
- 8 sections of The Gospel According to Islam move, among them /gospel-according-to-islam/john-baptist/ and /gospel-according-to-islam/hour-and-promise-of-counsellor/.
- New data file `inc/data/slug-history.json` lists each old path with its new one. `injil_help_starter_pages()` adds the old paths to each page's `former`, so the update renames the existing pages in place (same IDs, edits and featured images), and `injil_help_redirect_moved_page()` sends a request for an old path to the new one with a 301. It replaces the single redirect for /about-the-author/, which is now one line of the same file. While the update is still moving pages, a renamed parent can stand at its new path before its renamed child does; until the child moves, the old address is sent with a 302 to wherever the page stands, and the 301 takes over once the rename is done.
- Every internal link, "Read next" row, image key, front-page pattern, header and footer link, and this site's 4 entries in `network-links.json` use the new paths. `INJIL_HELP_PILLAR_SLUG` is `islamic-dilemma`.
- SSOT.md: no slug contains "the", "a" or "an".

Title tags.

- Every title tag is "page part | site name", under 60 characters. With the site name The Rightly-Guided Injīl the page part has 32 characters. 132 of the 181 page titles are longer; each has a short title in the new `inc/data/seo-titles.json` ("What is the Injil (Injeel)?", "Questions in the temple", "al-Ṭabarī on 3:33-64, part 2"). The page's own heading is unchanged.
- `injil_help_document_title()` builds the title for every request, the front page, search and 404 included, and fits anything still too long at a colon or between words. It also answers the title filters of Rank Math, Yoast and SEOPress, so their titles follow the same rule.
- The default pillar title is "The Islamic Dilemma explained". All 181 titles are unique; the longest is 59 characters.
- SSOT.md and CLAUDE.md state the rule.

Images from Pexels.

- What is the Injīl?, the Torah in Islam, Why Islam?, Who you are as a servant of God and Leave the gospel of Paul of Tarsus each gain an image, chosen to keep the site's rule that its only images are texts: a medieval Latin manuscript, a Sefer Torah, a Qur'an manuscript open at al-Anbiyāʾ 21:105-112, an illuminated Arabic manuscript, and a Greek inscription in marble.
- `inc/images.php` takes an image from Pexels as well as Commons: an entry with `"source": "pexels"` gives the photo's `url` and `page`, the plate loads the photo from images.pexels.com and links its Pexels page, and the featured image is sideloaded from the same URL. `inc/schema.php` gives such an image the Pexels License URL; the "Photo: name" credit names its creator.
- SSOT.md, the credits page and the privacy policy name Pexels. Pixabay is not used, because its licence requires a copy on the site's own server and the plates load from the source.

Every content seed is JSON.

- The 15 PHP patterns, the 8 front-page sections and the 7 building blocks for the editor, are now JSON in `inc/data/patterns/`, with the same slugs and the same output. The `patterns/` folder is gone. functions.php already registers every JSON pattern there.
- The words the markup writes into pages (Scholarly consensus, Minority view, Islamic position, the 5 status badges, "Notes" and "Back to the text") and the tagline set on activation move from PHP strings to `text.json`, under `markup` and `site`. Every page renders byte for byte as before.


## 3.10.0

Three pages that speak to the Christian reader directly, in answer to the "Why Jesus?" and "identity in Christ" pages of the Islamic Dilemma website. Each is between 1,600 and 2,500 words.

- /why-islam/, "Why Islam? The message in one page": the one God, shirk as the sin not forgiven to one who dies on it (4:48), the Messiah's own words against the Trinity (Mark 10:18; 13:32; John 17:3), forgiveness before the cross (Mark 2:5; Matthew 9:13), the way back (5:74; 39:53), the testimony with the words on ʿĪsā from al-Bukhārī 3435, what changes in daily life, what the Qur'an says of Christians, and 6 FAQs.
- /paul/leave-the-gospel-of-paul/, "Leave the gospel of Paul of Tarsus": where his gospel came from, the 4 places it parts from the words of Jesus, the law, the death, the charge in Jerusalem (Acts 21:20-24), the disciples and James, his own method (1 Corinthians 9:20-22), what leaving him means in practice, and 5 FAQs.
- /servant-of-god/, "Who you are as a servant of God": what the Qur'an says the believer is, item by item, from 51:56 to 84:6, with steps to take tonight and 4 FAQs.
- The laʿnat Allāh mark after Paul of Tarsus, by the owner's decision, once on Leave the gospel of Paul of Tarsus and once on Why Islam?; SSOT.md records the exception.
- Linked from /quran/servant/, /paul/false-apostles/ and /paul/paul-against-jesus/; related.json gives each a "Read next" row. 181 pages.
- The background page job starts again from the first page when it was begun under another version. A job left unfinished by one update used to resume at its old offset in the new, longer page list, skip the pages added before that offset, and still record the new version as done.

The arguments of the Islamic Dilemma website (islamicdilemma.com) answered. The site is named; the person behind it is not. Its devotional pages are left alone.

- /resources/responses/ gains a fifth section with 11 claims and replies. Among them: "where is this separate book?" (Mark 1:14-15, where Jesus preaches the gospel before any of the four books exists); the "book in the hands of Christians in 700" (the Qur'an was revealed between 610 and 632); 29:46 and 5:48 read in full; how and when the text changed, from the Qur'an's 4 verbs and the bracketed passages in Nestle-Aland; and the claim that one lie weighs the same as murder, answered from John 19:11, Luke 12:47-48 and Luke 18:13-14. The page notes that the website's home page and its own Injil page give 2 different definitions of the Injil.
- The pillar FAQ gains 3 questions: 29:46, how revealed guidance could be altered (5:44, 15:9, Jeremiah 8:8), and the ways the Qur'an says it was altered.
- What is the Injīl? adds Mark 1:14-15 to "Is the Injīl the Bible?", and sets the seed of 48:29 beside Mark 4:26-29.
- The excerpt of the responses page, the Resources index and the source library count the website with the 4 articles.

## 3.9.1

Tagged on its own branch. Its change, the security counters as one atomic upsert on a small daily row, reached sites in 3.13.0 and is listed there.

## 3.9.0

Keyword work from the October 2026 keyword lists (the editorially refined list of 3,259 keywords and the superlist of 4,226). Each search intent has one owner page.

- New page /the-islamic-dilemma/what-is-the-injil/ ("What is the Injīl? The meaning of Injil and Injeel in Islam") owns "injil", "injeel", "what is the injil", "injeel meaning", "injil in English", "is the injil the bible" and "koran vs bible". It covers the meaning and spellings of the word, the 12 verses that name it, the Bible and the New Testament, the language Jesus spoke, how the Injīl was revealed, what happened to it, the Gospel of Barnabas, and the Qur'an and the Bible compared, with 10 FAQs.
- New page /the-islamic-dilemma/torah-in-islam/ ("The Torah in Islam: the Tawrāt and the Qur'an") owns the Torah keywords of the superlist: "islam torah", "taurat book", "quran vs torah", "torah in the quran", "do muslims read the torah". The 18 verses, the Pentateuch, a comparison table marked agrees, conflicts and unclear, and 7 FAQs.
- /quran/ hub: a new excerpt ("What does the Qur'an say about Jesus?") and 5 FAQs: the Muslim name for Jesus, how many times he is mentioned, which verses are about him, whether the Qur'an calls him a Muslim, and what it says about Jews and Christians (5:82 among them).
- /quran/servant/ gains 2 FAQs: "Does the Qur'an say Jesus is God?" and "Does the Qur'an call Jesus the word of God?".
- The glossary entries for Injīl and Tawrāt give the English spellings and link the new pages; the pillar FAQ and the /quran/ hub link What is the Injīl?; related.json gives both pages a "Read next" row.
- Home meta description names the Injil (Injeel) and what the Qur'an says about Jesus.
- The two parts of the Islamic Dilemma are its two claims throughout. The front-page diagram reads "Claim 1" and "Claim 2", "Both claims rest on one assumption"; the pillar and Pfander pages say "both claims" and "two-part form"; the diagram's CSS classes are now `ih-claim*`. The al-Jalālayn footnote on 3:50 glosses <em>ṣīṣiya</em> as a spur, spike or hard protrusion. SSOT.md bans the old term.
- The writing rules in `.claude/skills/anti-ai-writing-style/SKILL.md` are now the house style for every piece of English prose (SSOT.md, CLAUDE.md). Both stay out of the release archive.
- Facts checked before release: the counts of ʿĪsā (25), ibn Maryam (23), al-Masīḥ (11), al-Injīl (12 verses) and al-Tawrāh (18) against the Tanzil simple-clean text; the Ramaḍān report (Aḥmad, <em>Musnad</em> 16984, graded <em>ḥasan</em> by al-Albānī, its chain faulted by others); the Gospel of Barnabas jubilee passage; the 2012 Ankara manuscript reports; Rashi on Deuteronomy 18:15.
- Review fixes: the Torah page marks the seventh day as unclear, with Exodus 31:17 beside Genesis 2:2 and 50:38; the readme's install steps say the pages are written in 20-second steps over the first admin screen loads; the `\bhorn` check in SSOT.md and CLAUDE.md excludes the two files that state the rule; the style skill's audit script splits sentences on `?` and `!` and catches sentence-initial triads, and its one exception to the banned list is stated plainly.
- 178 pages. The version bump makes the update create the 2 new pages and rewrite the changed ones on existing sites unless the owner edited them.

## 3.8.2

- "About the author" is now "About", at /about/: the page describes the website and names no person. The old page is moved to the new address in place (its ID and any edits stay), and /about-the-author/ redirects to /about/ with a 301. The footer link, the related-pages map and the structured data (AboutPage) follow.
- The owner's name is removed from the site: the About page, the credits, the source library and the Islamic Dilemma page now cite the owner's works by title only. The structured data no longer falls back to the WordPress author's display name for the author node; it uses the name set in Theme Options, or the site name.
- The Contact page and the default profile links (sameAs) use menj.bio in place of menj.org.
- The About page no longer links Apostle of Doom, which SSOT.md forbids presenting as a sister site.

## 3.8.1

- Coverage check of the 55 starter page entries (TF-IDF over titles, headings and text): no two pages overlap strongly; the one subject gap is closed. /quran/raised/ ("The end of his earthly mission") never used the words of its title in its text; one sentence under "How Muslims have read it" now says that, on the majority reading, the raising to God ends his earthly mission and his return (4:159) is still to come. No other text changed.
- The version bump makes the update rewrite that page on existing sites unless the owner edited it.

## 3.8.0

- The Islamic Dilemma pillar page carries no "across the network" box: SSOT.md forbids presenting bestofislam.org and apostleofdoom.org as sister sites, so the box planned for 3.7.4 is removed before release.

Keyword ownership from the October 2026 keyword map: each primary keyword has one owner page on this site.

- The Islamic Dilemma pillar (/the-islamic-dilemma/) keeps "Islamic dilemma" as its focus keyword. Title tag (`pillar_title` default in `inc/seo.php`): "The Islamic Dilemma: What It Is and Why It Fails". Meta (excerpt) opens on "What is the Islamic Dilemma?". Its FAQ block gains "What is the Islamic Dilemma?" and "Is there a book on the Islamic Dilemma?", and "Is the Islamic Dilemma a good argument?" becomes "Is the Islamic Dilemma valid?".
- /quran/servant/ owns "messiah in islam" and "who is the messiah in islam": title "The Messiah in Islam: a servant and a messenger", a new excerpt, new H2s "Who is the Messiah in Islam?", "What “Messiah” means in the Qur’an" (al-Ṭabarī on 3:45, reports 7063-7066, checked on shamela.ws) and "Are Muslims waiting for the Messiah?" (al-Bukhārī 3448 and 3439, checked on shamela.ws), and six FAQs, among them "Do Muslims believe in Jesus?" and "Is Jesus the son of God in Islam?". The count of al-Masīḥ is corrected to 11 times in 9 verses (checked on api.quran.com). The son-of-God FAQ moves there from the /quran/ hub, which takes "Did Jesus have disciples in the Qur’an?" in its place. No new /quran/messiah/ page: the servant page was the close match.
- /paul/ hub owns "gospel of paul": title "Paul of Tarsus and his gospel", H1 the same (it was "Paul of Tarsus, the false apostle", which competed with /paul/false-apostles/), a new excerpt, an H2 "The gospel of Paul of Tarsus and the Injīl", and the FAQ "What is the gospel of Paul of Tarsus?" in place of "Did Paul of Tarsus and Jesus teach the same thing?", which moves to /paul/paul-against-jesus/.
- /paul/paul-against-jesus/ ("paul vs jesus"): excerpt opens "Paul of Tarsus vs Jesus"; three FAQs. Title and H1 unchanged.
- /paul/false-apostles/ ("was paul a false apostle"): title "The false apostles: was Paul of Tarsus one?", a new excerpt, three FAQs. The laʿnat Allāh mark stays where it was; none is added.
- /paul/acts-galatians/ ("how long was paul in arabia"): title "Acts against Galatians: Paul of Tarsus in Arabia and Jerusalem", a new excerpt, an H2 "Paul of Tarsus in Arabia" and three FAQs.
- Prose revised to the house style.
- The version bump makes the update rewrite these pages on existing sites unless the owner edited them.

## 3.7.4

- On-page SEO checked, nothing else changed: the keyword "the Islamic Dilemma" is already in the title tag ("The Islamic Dilemma, answered: Qur’an 5:47 and the Injīl"), the H1, the meta description (the page excerpt) and the first 100 words. No new article.

## 3.7.3

- Five content errors from the content review are corrected.
  - Ibn Isḥāq's 7 hours of death is the Christians' claim, which he reports (al-Ṭabarī on 3:55); the Islamic Dilemma page gave it as his own view. The sentence now says so.
  - "Taught to write" (3:48; 5:110): the page called the reading a slip and a misreading, but al-Ṭabarī, al-Jalālayn, al-Baghawī, al-Qurṭubī (from Ibn Jurayj) and Ibn Kathīr, in the site's own translations, all gloss <em>al-kitāb</em> there as writing. The page now concedes the reading and answers what the argument builds on it.
  - 46:30 was quoted as confirming "what came after Moses"; the verse calls the Qur'an "a Book sent down after Moses, confirming what was before it".
  - The al-Saʿdī commentary on 3:55 is retranslated from his Arabic (quran.com tafsir 91). The passage on the descent of Jesus and the quotation of 24:55 are not in his text and are removed; his remarks on God's exaltation, the restraint of the Children of Israel (5:110) and the Christians and then the Muslims prevailing are added.
  - The alt text of the Codex Sinaiticus image on the Mark page no longer says the codex has the shorter ending; it ends Mark at 16:8.

## 3.7.2

- The Qur'anic face is served as `assets/fonts/KFGQPC-Hafs-Uthmanic.woff2` (107 KB) in place of the original TTF (298 KB, removed). The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Recorded in SSOT.md; the credits page says so.
- Contextual links run on posts and pages only (`is_singular( array( 'post', 'page' ) )`). Attachment pages and any other singular type are no longer linked.
- Saving Theme Options no longer fails when a Contextual links textarea holds invalid UTF-8: the lines are split without the `u` flag, which returned `false` and made `array_map()` throw; `sanitize_text_field()` then drops the invalid bytes.
- A phrase too long for PCRE, added on the Contextual links tab, no longer costs the other phrases in its pattern: a pattern that fails to compile is split in two until it compiles, and only the phrase that cannot compile is left out (`injil_help_ctx_patterns()`).
- Without mbstring, a phrase with a non-ASCII capital (Ṣābiʾūn) still matches its lower-case form in the text: a missed lookup is retried phrase by phrase, case-insensitively (`injil_help_ctx_lookup()`).
- The phrase patterns are scanned as one pattern would be: from the end of the last match, the earliest match of any pattern, the longest at one place. Collecting each pattern's matches apart missed a phrase that a passed-over match in another pattern overlapped ("King Saul and Paul of Tarsus" linked nothing when King Saul was already linked); 178 of 1,720 overlapping chains of real phrases were wrong, now none.
- The breadcrumb's links no longer count as links the text already makes, so the prose of a sub-page links its parent page again.
- A list item holding two paragraphs gets one new link, not one in each paragraph.
- A nested list item gets a link of its own: the outer item's link no longer uses up the items in a list inside it, and a link in a nested item no longer uses up the outer item's.
- An element left unclosed inside a region where no link may go closes with that region, so it no longer switches links off for the rest of the page.
- Addresses and slugs on the Contextual links tab keep their percent-encoded characters: `sanitize_text_field()` deleted every `%XX`, so `/gospels/%D8%A7/` was saved as `/gospels//`. The phrase is sanitised as text and the address with `esc_url_raw()`; a line without a valid address is dropped (`injil_help_sanitize_ctx_line()`, `injil_help_sanitize_ctx_slug()`).
- The four card sections on the front page are filled so the cards reach the foot of the heading and plate beside them, with no empty space under the grid at desktop widths: The Gospel According to Islam has 15 sections (adds I, VI, XI, XIV, XVI, XXI, XXIII, XXV, XXVII); Jesus in the Qur'an adds the full passages page, the borrowing objection and four bestofislam.org articles; Paul of Tarsus adds the bonus epistle and five apostleofdoom.org chapters; the five gospels add four of the discrepancy tables, the extracanonical manuscripts and the sayings of Thomas set aside. A card for a sister site carries the class `ih-entry--sister`, a full address with `rel="noopener"`, and the site's name with a small arrow in its `ih-meta` line (`style.css`). The patterns are included by `templates/front-page.html`, so the front page takes the cards with no step, unless the template was edited in the Site Editor (see UPGRADING.md).

## 3.7.1

- KFGQPC HAFS Uthmanic Script, the Qur'anic face, now ships with its licence: `assets/fonts/KFGQPC-Hafs-Uthmanic-LICENSE.txt`. The licence allows use, copying and distribution free of charge and forbids any modification, so the TTF stays exactly as issued (not converted to WOFF or WOFF2, not subset). The credits page names it. It remains the face for Qur'anic Arabic only, through the class `ih-quran`; hadith keep Noto Naskh Arabic and all other Arabic keeps Amiri. The same face is now the Qur'anic font of all seven themes of the network.
- A Qur'anic verse set as its own block (an `ih-quran` paragraph that is not a one-line gloss) gets a line height of 2.1 and right-to-left isolation, so the small high marks and the ayah-end sign have room. Letter spacing on `ih-quran` is held at zero.

## 3.7.0

- Contextual links. In the running text of a page, the first mention of a phrase the network map knows becomes a link to the inner page that treats it: a page on this site (the Gospel of Thomas, the Last Supper, the annunciation) or a page on one of the six sister sites (Paul of Tarsus on apostleofdoom.org, the Talmud and the crucifixion on bestofislam.org, Galilee and Ibrāhīm on abrahamic-religions.com, taḥrīf on compelling-evidence.com, and so on). There is no section or list of links: the links are in the sentences.
- The map is `inc/data/network-links.json`: 404 inner pages and 913 phrases across the seven sites, each phrase owned by one page, every path checked against the theme that serves it. The same file ships, byte for byte, in all seven themes.
- Links are made as the page renders (`inc/contextual-links.php`, `the_content` at 15); the stored text is untouched. Never in a heading, a quotation, a verse, the gospel text (`.ih-bible`), Arabic, a note, a table, the breadcrumb or an existing link. At most one new link in a paragraph or list item; each page linked once, and never the page itself; a page the text already links to is not linked again.
- A region where no link may go ends only at its own closing tag: every element inside it is tracked, so a nested `div` inside an Arabic or verse `div` cannot end the region early.
- New tab, Theme Options › Contextual links: links to this site and to the sister sites switched on or off separately, at most 4 and 3 on a page by default, more phrases of your own (`phrase | /path/` or a sister-site address), and pages that get none.

## 3.6.7

- لعنة الله, "the curse of God", is set after the name of Paul of Tarsus as a calligraphic mark, like the honorific ligatures. It is used twice:
  - on the Epistle's autograph line, where the writer leaves Paul of Tarsus's shadow;
  - on The false apostles, in the sentence that gives the website's verdict, that Paul of Tarsus failed the first community's test.
- The mark is `assets/images/lanat-allah.svg`: the outlines of Dubidam Arabic Regular (NamelaType), shaped by HarfBuzz, vowelled as لعنةُ الله. Dubidam's metadata names a free personal-use licence; a web licence is the site owner's to hold. `.ih-lanah` in `style.css` shows it as a mask in the palette's rubric red, so it follows the Colours tab and dark mode, and screen readers read it as "لعنة الله, the curse of God".
- It is placed by hand and kept rare. It does not appear in titles, excerpts, menus or structured data.

## 3.6.6

- Content intended for the database is stored only as JSON, as a security requirement. The 17 patterns that supply whole pages (`islamic-dilemma-page`, `criterion-statement`, the five `section-*` indexes, `answers-page`, `how-composed`, `corrections-log`, the five `discrepancy-*` tables, `manuscripts-table`, `thomas-correlation`) moved from PHP files in `patterns/` to `inc/data/patterns/{name}.json` (`title`, `slug`, `description`, `categories`, `keywords`, `content` as a list of lines of block markup). `injil_help_pattern_file()` reads them, refusing a name that is not a plain slug and a malformed file; `injil_help_page_content()` uses it instead of the pattern registry; `functions.php` registers the same files as block patterns, so the editor's injil.help category is unchanged. The four translated labels in them ("Full evidence:", "Islamic position", "Scholarly consensus", "The criterion") are now plain text, as the theme ships no translations. All 176 pages were built before and after and compared: titles, excerpts and content are byte for byte the same, so the update rewrites nothing. `patterns/` keeps only the front-page sections and the building blocks, which the theme never writes to the database. The theme reads no `.html` or `.txt` file to populate the database.
- A run in which a page could not be written (a missing or malformed data file) no longer stamps the version, so it is retried on the next admin screen load, the first run after activation included; the result notice still names the failure. `injil_help_pattern_file()` caches only patterns it loaded.
- The rest of the page text that lived in PHP moved to JSON as well: the eight commentaries and nine verse groups to `inc/data/commentaries.json`, and the words of the commentary pages (index, FAQs, group and part pages, colophon, the folds in the gospel), of the gospel sections (running heads, navigation, titles, excerpts), of The Qur'an on Jesus and the "Read next" label to `inc/data/text.json`, read with `injil_help_text()`. All 176 pages were compared before and after: the same, except for the credit below. If either file is missing or malformed the page list is empty and nothing is written.
- The Qur'an on Jesus (`/quran/passages/`) names its source on the page: the introduction credits Alham Ahmed's <em>The Gospel According to the Quran: Jesus and His Teachings</em> (Noor Lal Foundation, 2021), and a closing Source section gives the edition, the copyright holder and the translation, <em>The Clear Quran</em> by Dr. Mustafa Khattab, used with the Al-Furqaan Foundation's permission. The work was already credited on the credits page, the composition page, the sources list and the gospel index, but not on the page that carries all 45 passages.
- How this gospel was composed: the credits now say who wrote the 237 notes: 23 are the Clear Quran's footnotes to the Qur'anic passages, as Alham Ahmed's compilation prints them; most of the rest are Shafaat's; this website wrote the notes on the Qur'anic reading of the arrest, the substitution and the raising in sections 25 to 27 and rewrote the notes listed on the page. The FAQ answer had credited Shafaat with all the notes, and the section on the notes had given all the notes to the last three sections to the website, though seven of them are Shafaat's and seven the Clear Quran's. The page is rewritten on the update unless it was edited.
- Writing style v2 applied to all of the site's own text.
  - Reframes ("not X but Y", "The question is not X. It is Y.") now state the positive claim.
  - Vague authorities ("scholars say", "most scholars") now name the source the page already cites, such as Baur, Knox, Georgi, Raymond Brown, al-Kairānawī or Accad; where no source is named, the sentence now carries the claim without an unnamed authority.
  - Padding triads and anaphoric runs are cut, and counts are written as digits (27 sections, 8 works).
  - Long paragraphs are split, and page-announcement and recap sentences are cut.
  - Curly quotes and apostrophes are used throughout, entities included, and headings are in sentence case ("Paul of Tarsus, the false apostle"; "The Islamic Dilemma, answered", which is also the default home and pillar title).
- The commentary translations follow the hard rules: their 744 em dashes are now commas or parentheses, "in order to" is now "to", and "Moreover" is now "Also". Their wording is otherwise the translation as it was.
- Reproduced texts are left as their authors published them, as the style guide exempts them: Shafaat's gospel and notes, the Clear Quran, and the Mattison and Patterson-Meyer translations of Thomas.
- Two errors found on the way are corrected. The Thomas sayings-order test said a correlation near 0 is what copying would leave, against its own conclusion; it is what independence would show. The verse-index pattern called the Qur'an section Part III; it is Part IV.

## 3.6.5

- Rank Math SEO: the theme works inside it instead of stepping aside. With the plugin active and Theme Options › SEO on Automatic, Rank Math owns the head (title, description, canonical, robots, Open Graph, sitemap) and there is one structured-data graph, Rank Math's: the theme adds through `rank_math/json_ld` every node Rank Math does not make (Book and Chapter for the gospel, the commentaries and their translations, DefinedTermSet, Table, Dataset, Event, Quotation, FAQPage, the two subjects, the site navigation, the manuscript images with their licence) and gives Rank Math's Article its citations, subjects and the chapter or translation it belongs to; every reference to the theme's own organisation, page and article is pointed at Rank Math's, so nothing dangles and no node is printed twice. The theme's author stays its own Person node, since Rank Math's publisher may be an Organization. The theme declares `rank-math-breadcrumbs` support and prints Rank Math's trail in its breadcrumb row, so the visible trail and Rank Math's BreadcrumbList are one list. When Rank Math's homepage description is empty, the theme's is used. "Always on" still prints the theme's own head and graph as well; "Always off" leaves everything to the plugin. New file `inc/rank-math.php`.
- The front-page FAQ band has eight questions, two full rows of four (two columns below 1200px, one on phones); the two added, on what the Qur'an says about Jesus and whether a Muslim gospel is a new idea, come from the FAQs page, where the second now carries its label. The Five Gospels section on the front page has nine cards (the full text of Thomas and the sayings-order test added) and the other sections six, in three fixed columns, so every card grid ends on a full row at every width. The section head sits above its cards below 1200px.
- The Content tab's buttons report what they did. "Update all pages" and "Create missing pages" used to write all 176 pages in one request, which on an ordinary host could outrun PHP's time limit and never come back to the screen, so no message appeared. They now write the pages in batches of about twelve seconds over admin-ajax, show "Writing the pages: 40 of 176 done" while they work, and then reload the screen with the result at the top: how many pages were created, updated, already up to date, kept because you edited them, or could not be written. If another update is running they wait and retry; if a request fails the message says so and pressing the button again carries on. Without JavaScript the link still runs the whole job in one request and shows the same result. The automatic rewrite after activation or a theme update runs the same way, about twenty seconds per admin screen load, with a notice showing its progress and a notice when it is done. Code: `injil_help_populate_page()`, `injil_help_populate_step()`, `injil_help_populate_job_start()` and `_run()`, `injil_help_populate_summary()`, the `wp_ajax_injil_help_populate_batch` action.
- The two-column flow of prose pages added in 3.6.1 is removed: it split the section navigation and the share row across the columns. Content stays full width; only the gospel text keeps its Bible columns.
- New theme screenshot: the front page's opening band above The Five Gospels section with its nine cards in three full rows, including the two new Thomas cards.

## 3.6.4

- The development documents (SSOT.md, CHANGELOG.md, UPGRADING.md, with README.md and the dot-files already so marked) are `export-ignore`, so the archive Git Updater installs carries only what WordPress reads. The theme has no test files; the release checks live outside the repository.

## 3.6.3

- A last pass against the Google SEO Starter Guide: every page below the front page opens with a visible breadcrumb row (Home, the parent pages, the page), matching the BreadcrumbList; meta descriptions are trimmed to 160 characters at a sentence end; search result pages carry noindex; ten "its own page" anchors are rewritten as descriptive anchor text.
- Structured data widened to every schema.org type the content supports, whatever a search engine chooses to show: Organization gains a ContactPoint; WebSite its SearchAction and the subjects it is about (ʿĪsā ibn Maryam and the Qur'an as Person and Book nodes with Wikidata identifiers); the header navigation is an ItemList of SiteNavigationElement; every page node carries a SpeakableSpecification; article pages are Article + ScholarlyArticle with their Sources list as `citation` (CreativeWork, or ScholarlyArticle in a Periodical); the gospel sections are Chapters of the Book; each commentary page names the Arabic Book, its author and the English CreativeWork that translates it; the glossary is a DefinedTermSet of 71 DefinedTerms; comparison tables are Table nodes; the sayings-order test is a Dataset; the 49 dated entries of the timeline are Events; quotation blocks are Quotation nodes; the About page is ProfilePage and AboutPage; the sitemap's page list and the section indexes are ItemLists; FAQPage stays.

## 3.6.2

- Links to apostleofdoom.org and bestofislam.org are within the running text only: thirty sentences across the Paul of Tarsus pages, the Islamic Dilemma pages, the measure, John, the discrepancies index, the Qur'an pages, the resources pages and the bonus chapter name the article that takes the point further and the site it is on, the way any source is cited. The "On the writer's other websites" line of the Read next row, the footer links and the bestofislam.org sameAs entry added in 3.6.1 are removed; no site is presented as a companion or sister site.

## 3.6.1

- Content is full width by default: the text, tables and plates of every page fill the page between the side gutters, and the header, footer and front page follow. Theme Options › Branding › Content width offers full (default), wide (1240px, the width the header and footer had) and reading column (720px, the former default). The setting is the body class ih-width-full, -wide or -reading; the stylesheet overrides the constrained-layout widths WordPress prints. At full and wide widths a page of running prose is set in two columns on screens from 1280px, as the gospel sections are, so a line never runs past about eighty characters; headings, tables, plates, folds, asides, cards and the Read next row span both columns, and the gospel sections keep their own column setting.
- The Gospel of Thomas page says why Thomas is counted: a new section, "Why Thomas is counted: a sayings gospel of the kind Q was", with the evidence (Robinson’s LOGOI SOPHON on the genre, Crossan’s 37 units common to Thomas and Q, Koester on the six shared parables and the missing Son of Man layer, P.Oxy. 1 at about 200 CE, the shorter parables, the Jesus Seminar’s Five Gospels), the contrary case (Goodacre, Gathercole, Perrin) labelled, and the Qur’anic reason (the Injīl was given to ʿĪsā, and a sayings collection without a passion narrative is the nearest genre), with three questions and the sources; the gospels index FAQ says the same in short.
- "Paul of Tarsus" throughout the site’s own text, headings and link text included (twelve bare "Paul"s corrected); book titles, quotations and the glossary term keep their wording. Rule recorded in SSOT.
- Links to apostleofdoom.org and bestofislam.org where the subject meets (reworked in 3.6.2, which keeps only the links within the text).
- The hero lede and the intro paragraph of every section are justified like the body text; they sat outside the post content and were set ragged.
- Fixes from review: an edit to a starter page's title or excerpt now counts as an edit and keeps the page from being rewritten on update (a second hash, of the title and excerpt, is stored beside the content hash; pages written before 3.6.1 carry only the content hash until rewritten); a select option missing from a saved form falls back to its default instead of storing nothing.
- New theme screenshot of the front page as it now stands.

## 3.6.0

- Every URL is made of words, as the Google SEO Starter Guide asks. The 27 gospel sections move from /gospel-according-to-islam/1/ … /27/ to the words of their titles (/gospel-according-to-islam/john-the-baptist/, /trial-barabbas-and-raising-of-jesus/ …; the slugs are `section_slugs` in inc/data/gospel-islam.json). The commentary groups lose their verse numbers (/quran/commentaries/family-of-imran/, /neither-killed-nor-crucified/, /birth-of-jesus/ …), and a later part of a long commentary is a sibling page named for the work (/quran/commentaries/family-of-imran/tabari-part-two/) instead of a numbered child. On the first admin load the existing pages are renamed in place, keeping their IDs, edits and featured images (`former` paths on the page definitions; `injil_help_adopt_former_page()`); the filter that allowed numeric slugs and the rewrite rules for them are removed. The old URLs are not redirected.
- Internal linking. Every article ends in a "Read next" row of related pages: the curated map inc/data/related.json plus what the builders set (a gospel section names the commentary groups it rests on; a commentary page names the gospel sections, the Qur'an page and the passages page its verses belong with, its group, the index and its other parts). The folds under a gospel section link to every group page the commentary belongs to, and a group page links every part of a work. Before this release four pages had no inbound link from any page's content and 38 had one; now every page has at least one and all but two have two or more.
- New page: Pfander's Balance of Truth (/the-islamic-dilemma/balance-of-truth/). Karl Gottlieb Pfander's Mīzān al-Ḥaqq (German, 1829; Persian, 1835; English by R. H. Weakley, 1866; revised by Tisdall, 1910) is identified as the source of the Christian polemic the site answers: what its first part argues, where each claim meets this website (the identification of the Injīl with the four gospels, "whosoever accepts the Koran must accept them", "not a single passage" naming the corruption, "at what period, by whom", Jesus and the Torah, the collection of the Qur'an, the Prophet foretold), what he has right, the line from Pfander to the Islamic Dilemma, four questions and sources. The book is quoted in short phrases only and never reproduced. Linked from the pillar page (origin paragraph, FAQ, sources, the next-page line), the objections and responses pages, the timeline (1829 to 1835 and 1854 to 1864 entries), the source library (full citation, with al-Kairānawī's Iẕhār al-Ḥaqq and Powell) and the good news of Aḥmad. Starter content is 176 pages.
- The source library and the pillar page link Reconsidering the "Islamic Dilemma" on Academia.edu.
- Hardening: application passwords are switched off by default (`wp_is_application_passwords_available` returns false), so no REST API or XML-RPC log-in with a per-application password is possible. A new Security tab in Theme Options holds the block (`block_app_passwords`, on by default); untick it to let a client that needs them in.

## 3.5.2

- Images for the nativity and crucifixion tables (Giotto's Scrovegni Chapel frescoes, public domain), confirmed on Commons. Thirty pages now carry one; the good news of Aḥmad, the borrowing page and the composition page still do not.

## 3.5.1

- Images from Wikimedia Commons on twenty-eight article pages (the five gospels and the Thomas pages, the discrepancy tables, the six Paul of Tarsus pages, the two Islamic Dilemma pages and the measure, the Qur'an theme pages, the source library and the objections): each a public-domain or CC0 manuscript page or painting chosen for the page, set as a plate near the top with its caption, credit and a link to its Commons page. The same image is sideloaded into the Media Library and set as the page's featured image, a few pages per admin screen load, so the Open Graph card and the structured data carry it. The map is inc/data/images.json (file name, alt, caption, credit), read by inc/images.php; the pages still without one are the nativity and crucifixion tables, the good news of Aḥmad, the borrowing page and the composition page.
- The dilemma section on the front page is drawn as a diagram: the two claims side by side with "or" between them, a labelled rule joining them to the assumption they share, which now spans the width beneath them and says in a line why it fails. The cards used to sit in an open-ended grid that left a fourth empty column on wide screens.
- Fix: the entry cards on the home sections and the index pages no longer stretch to the height of the section head beside them (the grid's rows were filling the stretched container), so the coloured boxes fit their text again.
- Prose pass against the house writing rules: the composition page's departures list is plain bullets and its "not a translation, not a harmony, not a life" run is positive statements; "the measure is its rule" replaces "not its rule"; the pillar page's "reads them as free-standing statements" sentence, "What is worth noting", two "in order to" and "Nobody knows" rewritten.

## 3.5.0

- The Gospel According to Islam is set like a printed Bible: a running head, the section numeral, an argument line (title, verse count, the Qur'anic passages in the section), numbered verses, the Qur'an's own chapter-and-verse numbers in green, two columns on wide screens with a rule between, and the notes at the foot of the text in small type as a reference apparatus. Theme Options > Content > Gospel text layout chooses two columns, one column or plain paragraphs; the markup is the same in every case (assets/css/bible.css; body class ih-gospel-columns, -single or -plain).
- The verse breaks are plain "[v]" markers in inc/data/narrative.json, seeded from Shafaat's own 1985 verse division (all 638 verse starts matched the present text) and numbered at build time, so the division can be moved, added to or removed by editing the data. Qur'anic lines carry "[qS:A]" references. Four markup tokens serve the layout: [bible] ... [/bible], [notes], [p.classes] text, and the two markers; verse anchors (#v12, #q4-157) resolve on every section page.
- The gospel text brought into line with the Qur'an as the measure. Shafaat's ending (a namesake crucified by a clerical error, Jesus released, dying of illness on the road to Galilee) is replaced: they did not kill him, nor crucify him, but it was made to appear so to them, and God raised him to Himself (4:157-158; 3:55), with the commentators' reading that another was seen in his likeness, no name given, the empty tomb as Mark 16:1-8 leaves it, the reports as the sources record them, and his return before the Hour (4:159; 43:61); sections 26 and 27 retitled. Notes rewritten where they read the Qur'an's "Messiah" as a reserve, Jesus as "exploring" his office, a sign as a product of faith, or the devil's words as thoughts in Jesus's mind; "approaching forty" is "about thirty" (Luke 3:23) in step with the timeline; "my heavenly Father" and Mark's "only the Father" read "the Lord" in Jesus's mouth; Genesis 22:18 restored; "messianic trinity" and two polemical notes reworded; the Clear Quran footnote on the substitute brought into line with the commentators. 237 notes. Every departure is listed under "Where this gospel departs from Shafaat" on the composition page and logged on the corrections page; the pages that said his wording was unchanged now say he is the base text and the measure is the rule.
- Fixes from review: the correlation page explains R and p correctly (a near-zero R means no linear relationship was found; p is the probability of such a correlation arising if the orders were unrelated); a missing or malformed body_file fails its page file so nothing half-made is published; saying 62 of the Patterson and Meyer text completed; README version in step.
- The Five Gospels: the first part of the site now counts the Gospel of Thomas with Mark, Matthew, Luke and John in its name, its index pages, the hero, the footer and the FAQ links. The four canonical gospels are still "the four gospels" wherever the text means them.
- The Gospel of Thomas in full, on two pages: Mark M. Mattison's public-domain translation (/gospels/thomas/sayings/) and the Patterson and Meyer translation, used with permission (/gospels/thomas/sayings-patterson-meyer/). The texts are data files (inc/data/thomas-mattison.json, inc/data/thomas-patterson-meyer.json) appended to the page body through the new "body_file" key of a page definition.
- Does Thomas depend on the synoptic gospels? The sayings-order test (/gospels/thomas/correlation/, pattern thomas-correlation): the correlation analysis of the order of the parallel sayings against Matthew, Mark, Luke and Q, with its tables, what it shows and its limits.
- The Thomas introduction now gives the manuscripts precisely (Nag Hammadi Codex II, 2, fourth or fifth century; P.Oxy. 1, 654 and 655 with their dates and sayings), the range of dates with the scholars who hold them, Hippolytus as the first witness to the title, and the debate over independence; the correction is logged.
- Four more discrepancy tables, each with a Thomas column: the genealogies, the birth of Jesus, the last supper and the crucifixion (/gospels/discrepancies/genealogies/, /nativity/, /last-supper/, /crucifixion/; patterns discrepancy-*). The resurrection table gains the Thomas column and a note on why it is empty; the discrepancies index lists the five and explains "None" and "No account".
- The infancy gospels woven into the gospel: items from the Infancy Gospel of James (sections 1, 2 and 5) and the Infancy Gospel of Thomas (sections 4 and 14), summarised from Mattison's public-domain translations, with the same colour marks and notes as the Thomas sayings; the conflicting items (the cursing child) are set aside and the note says so. Data in inc/data/infancy.json, merged by injil_help_gospel_woven_sections() between Thomas and the substitution witnesses.
- Did the Qur'an borrow its stories? (/resources/borrowing/): the charge stated fairly, the parallels with the infancy gospels and where they stop, the question of a route, what can be conceded, and what would count as evidence.
- Manuscripts of the extracanonical gospels (/resources/manuscripts/, pattern manuscripts-table): what survives of Thomas, the infancy gospels and the others, in what language, and when it was copied.
- The pillar page (/the-islamic-dilemma/) keeps its four answers, its objection and reply, its link to the secular-form page and its six questions, and adds from the study Reconsidering the "Islamic Dilemma": where the argument came from (Shamoun, Wood, Pfander, Istifan Ward), the four substitutions it rests on, two further answers (the Bible's own textual history; Paul stands outside and the canon is not of one mind), the four registers of the verses on earlier scripture, five more questions (10:94, 3:84, 5:68, circularity, where the Injil is) and a list of sources. The existing answers are extended with the singular Injil, the Peshitta and the Diatessaron, muhaymin in Ibn Kathir and al-Tabari, and the classical scholarship on tahrif (Adang, Reynolds, Schaffner).
- The synoptic problem page says what Q contains, from The Critical Edition of Q.
- Two notes of the narrative corrected: Quirinius (note 55) and Nephthalim (note 66).
- Credits and the source library name Mattison, Patterson and Meyer, the correlation note, Kirby's Early Christian Writings, The Critical Edition of Q and the study on the Islamic Dilemma with the works it rests on.
- Starter content is now 175 pages; the Content tab lists them all.
- The documentation states that the theme is a custom child theme built for one site, The Rightly-Guided Injil at injil.help, and not intended for any other.

## 3.4.0

- Theme header: name The Injil, author MENJ (https://menj.blog), Theme URI the GitHub repository. The site title stays The Rightly-Guided Injīl.
- The classical commentaries on Jesus: eight tafsir works (al-Tabari, al-Baghawi, al-Qurtubi, Ibn Kathir, Tanwir al-Miqbas, al-Jalalayn, al-Durr al-Manthur, al-Sa'di) translated in full, with every report and its chain, on the verses that tell the story of Jesus (3:33-64, 4:155-159, 5:110-120, 19:16-37, 21:91, 23:50, 43:57-65, 57:27, 61:6). Published under /quran/commentaries/ and folded into fourteen sections of The Gospel According to Islam as "From the commentaries" blocks. Data in inc/data/tafsir/, builder inc/tafsir.php; credited on the credits page and the source library.
- Two markup tokens for page bodies: "? Question" + answer (FAQ entry, collected into FAQPage structured data) and "[details] Title" ... "[/details]" (a folded block). Block style is-style-fold.
- New page /the-islamic-dilemma/secular-form/: the Islamic Dilemma in its recent secular restatement (two steps, four exits) and the historical-critical reply that grants its first step, answered point by point, with the biblical dilemma the method creates for the Christian; linked from the pillar page and the responses page.
- Basilides: the introduction and note at section 26 now carry the attested facts (his dates, his teachers, the gospel attributed to him by Origen and Jerome, the twenty-four books of commentary, Agrippa Castor's lost refutation, Pseudo-Tertullian on martyrdom) with the Catholic Encyclopedia article cited.
- Kagnue, the display face, now also sets the titles of the section index pages and the home sections and the large numerals.
- Sources of the commentaries: the public-domain Arabic at tafsir.app for six works, greattafsirs.com for al-Jalalayn (the tafsir.app copy clips the end of several verses) and shamela.ws (book 12877) for Tanwir al-Miqbas. Where a commentator's chunk runs past the verses about Jesus, Mary, Zachariah and John (4:160-161, 43:66, 57:26, the tail of 5:109) the build cuts it at the commentator's own heading. About 200,000 Arabic words become about 315,000 English words; the gospel sections that carry the folded commentaries are large (section 2 is about 83,000 words), so a page cache is advisable.
- The Qur'an section index, the composition page, the credits page and the source library point to the commentaries; the source library lists the eight works and Lawson's survey of the commentaries on 4:157.
- Starter content is now 166 pages; the Content tab lists them all.
- readme: install steps shortened to the automatic path, the pattern, block-style and template lists brought up to date, the FAQ and markup tokens documented.
## 3.3.0

- Correction: the Basilides note and the crucifixion page no longer say that classical commentators named Simon of Cyrene; none did. The crucifixion page now sets out how the substitute was identified and when: the volunteer disciple and the arresting officer in al-Tabari, Judas in the Gospel of Barnabas, Simon of Cyrene from Basilides in modern apologetics, and the swoon reading from Ghulam Ahmad and Deedat, which the website does not use.
- Three early Christian witnesses to the substitution at the cross are woven into section 26 of The Gospel According to Islam as green-marked passages: the Gospel of Basilides (Irenaeus, Against Heresies 1.24.4: Simon of Cyrene crucified in Jesus's likeness), the crucifixion passage of the Second Treatise of the Great Seth (NHC VII, 2) and that of the Coptic Apocalypse of Peter (NHC VII, 3). In each the laughter attributed to Jesus is set aside, and in the Nag Hammadi texts their docetism and their polemics, with the notes saying so; inc/data/substitution.json, merged with the Thomas sections by injil_help_gospel_woven_sections().
- Al-Faruqi's Divine Transcendence and Its Expression (1983) cited on John (the Semitic sense of the titles and sayings; the Gnostic source of the Logos), Paul of Tarsus against Jesus (the mystery religions and the dying god) and A servant and a messenger (transcendence as the ground of the denials); added to the source library; the Credits page and readme state the arabesque principle behind the ornament.
- Stronger parallax: the lattice, the hero's three layers, the section-banner watermarks and tints, the manuscript plates, the card grids and the footer pattern move at different speeds as the page scrolls. Theme Options > Branding > Parallax depth: Strong, Gentle or Off.
- Structured data rebuilt as one JSON-LD graph per page (inc/schema.php): Organization with logo and sameAs, Person, WebSite with sitelinks search, typed page nodes (WebPage, CollectionPage with ItemList, ProfilePage, ContactPage, SearchResultsPage), BreadcrumbList, Article/BlogPosting with images and word count, Book for the gospel sections, ImageObject licence metadata for every manuscript image, FAQPage wherever there are FAQ items. New Theme Options > SEO fields for the author, profile links and logo.
- Six SEO FAQs on every main page: the pillar page, the measure, the five section indexes and the composition page.
- KFGQPC Hafs is now applied only through the class ih-quran and is reserved for Qur'anic text; ih-ar alone is generic Arabic in Amiri. Every Qur'anic gloss carries ih-quran, dir="rtl" and lang="ar".
- Section index pages carry an overview of the part and a pointer to the next; the corrections log explains how corrections work; the resurrection table has notes on reading it.
- All content is now JSON under inc/data/: the starter pages (pages/*.json), the narrative, the section titles and Introduction, the Qur'anic passages and the Gospel of Thomas sections. The .txt data files and the PHP arrays are gone; the pages render identically.
- The article pages are written in full in place of the earlier outlines: the four gospels, the synoptic problem and the discrepancy index; the six Paul of Tarsus pages; the six Qur'an pages (800 to 1,300 words each, with sources). The timeline runs from 6 BCE to 1985 in four periods; the glossary covers the Arabic, Greek, Hebrew and Syriac terms and the vocabulary of New Testament scholarship; the source library indexes every work cited by kind; About, Contact, Terms, Privacy and Bonus chapters are full pages, and the privacy policy describes the share links.
- Share row under posts and pages: X, Facebook, WhatsApp, Telegram, Reddit, LinkedIn, Bluesky, Threads, Pinterest and LINE, with Copy link and a native share button where the browser allows. Icons from the Minimalist Social Icons Pack as palette-coloured masks. New Theme Options > Sharing tab.
- The default social image is now bundled (assets/images/og-default.jpg) instead of hotlinked from Wikimedia Commons.
- Theme updates rewrite only the starter pages whose text changed and that you have not edited (each page the theme writes carries a hash of its content; an edited page is kept and marked on the Content tab, and only the "Update all pages" button overwrites it), keep no revision for the rewrite, and flush rewrite rules only when permalinks had to be set. Page text is slashed before saving, so backslashes survive. A missing or malformed data file leaves the version unrecorded so the run is retried.
- The Resources section is back on the front page.
- No placeholder content: the corrections log opens with the real record instead of a sample row; the measure states the website's position on alteration; the pillar page's objection, reply, response and two open questions are written; the Objection-and-reply and Gospel-chapter patterns carry worked examples; the unused placeholder cover art is removed; first activation bins WordPress's sample post, page and comment and replaces the default tagline.
- "How this gospel was composed" rewritten in full: the base text, the six-chapter arrangement, the Qur'anic passages set in the story, the notes, the Gospel of Thomas and the measure applied.
- Pages read as one story. Front page: the argument, the books, the man who changed the message, the measure, the gospel restored, the apparatus, then the FAQs; each section carries a Part label. Paul of Tarsus opens with the seven letters, the evidence the rest depends on; the FAQs follow the same order as the site; the Gospels index names the role of the entries that are not one of the four.
- Theme Options page colours follow the Colours tab; badge text and icons use the parchment token instead of white.
- languages/ folder added for translation files; readme corrected on page rewriting.
## 3.2.1

- Starter pages now update themselves: after a theme update, the first admin screen load rewrites every starter page from the new text (once per version). Edits made to those pages are replaced. Theme Options > Content also has an "Update all pages from the theme" button.
- Main navigation links no longer underline on hover.
## 3.2.0

- The Gospel According to Islam now follows The Narrative of Jesus, Son of Mary: the text in paragraphs rather than numbered verses, grouped into six chapters over the same 27 section pages (/gospel-according-to-islam/1/ to /27/), opening with Al-Fatiha and closing with the Qur'an's own statements on God's oneness. Alham Ahmed's Qur'anic passages stand where they fall in the story, under their own headings, and all 235 notes run in one numbering. Where a note says "note 19" it is now a link to that note on its page.
- Source data lives in inc/data/narrative/ (chapter files and two note files); inc/gospel-islam.php builds the pages. The earlier verse files and the per-chapter Qur'an appendices are removed; the full compilation remains on /quran/passages/.
- Obvious scanning errors in the pasted text were corrected (stray marks, broken references such as Micah 5:2 and Mark 11:1-11, "Bethsaida!"); "Paul" in the notes is now "Paul of Tarsus".
## 3.1.1

- Fixes from review: Site Icon instructions for a block theme; the gold label colour now follows the palette; every manuscript image's alt text names its date and holding institution; the Theme Options page loads its styles and remembers the selected tab after saving; the page builder has a lock against creating a page twice; footnote markers work in headings and quotes; short intro and description lines are no longer justified.
## 3.1.0

- New ornament layer: star-lattice background, tinted section banners with watermark icons, hero wash, icons on cards, headings and badges, framed manuscript images, patterned footer and a gentle reveal on scroll. Switchable under Theme Options > Branding > Ornament (Rich, Subtle, Off).
## 3.0.0

- The compiled Qur'anic passages on Jesus (145 verses with headings and footnotes, inc/data/quran-jesus.txt, inc/quran-jesus.php) sit beside the chapters of The Gospel According to Islam that follow them, and are gathered on /quran/passages/.
- The Gospel According to Islam now uses Dr. Ahmad Shafaat's text (Vantage Press, 1985) as its base: 27 chapters in verse form with the author's notes as numbered footnotes, plus the Introduction. The pages carry only the text and notes; all credits are on the separate Credits page (/credits/), linked from the footer. Source and parsing: inc/data/gospel-islam.txt and inc/gospel-islam.php.
- The earlier Gospel of Thomas sections are carried into the matching chapters (2, 8, 9, 22, 24, 26). Starter content is now 73 pages.
## 2.13.0

- New page /resources/responses/: four published articles (Samuel Green, John MacArthur, Entrusted to the Dirt, Stand to Reason) with their claims stated and answered; four new FAQs; cross-links from the Objections page, Resources index and Source library. Starter content is now 49 pages.
## 2.12.0

- New objection and reply on the Objections page: the Oasis and McGrath video "The Gospel(s) in Islam and Christianity"; added to the Source library.
- Fix: the two links in the Gospel of Thomas introduction carried a stray backslash and did not work.
## 2.11.0

- Thomas sayings that are unclear or beyond the measure are now included in the Gospel According to Islam chapters (70 sayings in all), each with a colour badge: green agrees, blue beyond the measure, gold unclear. The set-aside page now lists only the 44 sayings that conflict with the Qur'an (red) or repeat another (grey).
## 2.10.0

- Each Thomas saying used in the Gospel According to Islam now carries a footnote with its canonical parallel and the Qur'anic verse it agrees with (40 sayings).
- New page /gospels/thomas/set-aside/ lists the other 74 sayings, each with the reason it was set aside. Starter content is now 49 pages.
## 2.9.2

- The Gospel of Thomas page is now an introduction, like the other four. Its sayings are woven into the chapters of The Gospel According to Islam (1 to 6) where they agree with the Qur'an as the measure, each marked with its saying number and credited to T. O. Lambdin's translation.
## 2.9.1

- Bonus epistle moved to /bonus/epistle/ (with a /bonus/ parent page) and annotated with 21 footnotes giving scripture references and editorial notes.
## 2.9.0

- New bonus chapter /bonus/epistle/: an English rendering, in Authorised-Version style, of the Malay letter Epistel Kepada Jemaat Paulus.
## 2.8.0

- New page /gospels/thomas/: a digest of the 114 sayings of the Gospel of Thomas in our own words, with canonical parallels and credit to T. O. Lambdin's translation. Added to the Gospels index and the Source library.
## 2.7.0

- Starter content: 49 pages created on activation, with a Content tab in Theme Options to create any that are missing.
- "Paul" is now "Paul of Tarsus" in the main navigation and footer.
- Body text is justified.
## 2.6.0

- New tabbed Theme Options page (Colours, Branding, SEO) under Appearance.
## 2.5.2

- Keyword-rich alt text and titles on all manuscript images; default Open Graph image set.
## 2.5.1

- Version bump so Git Updater offers 2.5.0 changes.
## 2.5.0

- "Answers" and "Short answers" renamed "FAQs" in the header, footer, patterns and docs (the page slug stays /answers/).
- Brandmark added to the footer.
- New screenshot.

