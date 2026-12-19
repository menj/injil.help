# Working on this repository

Read `.claude/FARUQI.md` first. It sets out the Faruqian core, al-tawḥīd as Ismāʿīl Rājī al-Fārūqī expounded it in *Al Tawhid: Its Implications for Thought and Life*, which runs through the themes and content of this site and its eight sister sites. Do not deviate from it.

Then read `SSOT.md`: it holds the fixed facts and the rules for contributors, and it wins over every other file on matters of fact. `README.md` is the technical reference.

Nine rules that apply to every edit:

- **Never concede a point to the Islamophobes or other critics of Islam.** This is a hard rule. Answer every objection; never call it fair, valid or partly right, never hedge it into a draw and never adopt its framing. Quote and grade sources truthfully all the same: a weak report is called weak and the answer comes from the sound evidence. `SSOT.md` (Rules for contributors) has the details.
- **Never use the word "horn".** It is banned for the Islamic Dilemma and everywhere else on the site, in text, titles, excerpts, CSS class names, comments and documentation. The two parts of the dilemma are its two "claims" ("both claims", "the first claim", "its two-part form"). Before committing, run `git grep -niP '\bhorn' -- ':!SSOT.md' ':!.claude/CLAUDE.md'` and expect no output; `SSOT.md` and `.claude/CLAUDE.md` name the word only to ban it.
- **Write every piece of English prose to `.claude/skills/anti-ai-writing-style/SKILL.md`.** Load that skill before drafting or revising page text, excerpts, FAQs, patterns, the readme, README or changelog entries. Quotations and reproduced texts keep their authors' wording.
- **One footnote number to one statement.** Never stack footnote markers (`{{fn:…}}{{fn:…}}`, `[^2][^3]`); merge them into one note. Run `php tests/footnote-rule-test.php` before committing. `SSOT.md` (Rules for contributors) has the details.
- **Every cited Bible verse links to https://thebible.exposed (source: the TBE repository on GitHub).** Write the reference in plain text, such as "John 3:16"; `inc/bible-links.php` makes the link. `SSOT.md` has the details.
- **Name the author of the gospel's base text only on the credits page, the composition page, the bibliography and the schema author.** Never repeat the name, or that the text is his, in running text, excerpts, readmes or notes. `SSOT.md` (Rules for contributors) has the details.
- **A capital pronoun (He, His, Him, Himself) means God and nothing else.** Never capitalise a pronoun for Jesus or any other person. `SSOT.md` (Rules for contributors) has the details.
- **Dates read 1 Jan 2020, a date is never repeated down a column, and the page is "Sitemap" (one word).** `SSOT.md` (Rules for contributors) has the details.
- **Every title tag is `<page title, keyword or description> | <site name>`, under 60 characters.** That leaves 32 characters for the page part. A page whose title is longer needs a short title in `inc/data/seo-titles.json`. `SSOT.md` has the details.

Keep the five base documents to `.claude/skills/theme-docs/SKILL.md` whenever a change affects what they describe.
