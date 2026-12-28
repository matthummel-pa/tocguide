=== TOCguide – Automatic Table of Contents Block with Sticky TOC ===
Contributors: matthummel
Donate link: https://matthummel.com
Tags: table of contents, toc, gutenberg block, navigation, reading time
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatic table of contents (TOC) for posts and pages. Use the Gutenberg block, shortcode, or auto-insert. Sticky, collapsible, optional read times.

== Description ==

**TOCguide adds a table of contents to your WordPress posts and pages, built from the headings you already wrote.** Edit a heading and the list updates with it.

Add it the way that suits you:

* **Gutenberg block:** place the Table of Contents block anywhere in a post
* **Auto-insert:** add a table of contents to every post, page, or custom post type
* **TOC shortcode:** use `[tocguide]` in the classic editor or Elementor

Every feature here is free, with no account and no tracking.

= Why choose TOCguide =

* **It works right away.** Activate it, add the block, and you have a linked table of contents.
* **It stays with the reader.** Make the TOC sticky, or keep it floating beside the post on wide screens.
* **It shows more than links.** Add a read time and a short preview for each section.
* **It fits your design.** Pick one of five styles, then set your own colors, type, and spacing.
* **It keeps the front end simple.** The list is built on your server, the script doesn't need jQuery, and nothing loads on pages without a table of contents.

= Automatic table of contents for WordPress posts and pages =

* Insert it at the top of the content, after the first heading, or fixed on the left
* Choose which post types get one
* Set a minimum number of headings so short posts stay clean
* Posts that already have a table of contents block or shortcode won't get a second one

= Sticky and floating TOC with smooth scrolling =

* Keep the table of contents in view while the reader scrolls
* Float it in a left column on wide screens, and leave it in the post on phones
* Highlight the section on screen
* Set a scroll offset so a sticky header does not cover the heading
* Let readers collapse or close the table of contents
* Offer a focus mode that hides everything but the post

= Choose your headings and numbering =

* Include any level from H1 to H6
* Use bullets, numbers, nested 1.1.1 numbering, letters, or Roman numerals
* Leave out a single heading with the CSS class `no-toc`
* Keep your own HTML anchors. TOCguide adds one only where it's missing

= Styles and layout =

* Default, Minimal, Boxed, Underline, and Card styles
* Color, border, spacing, and type controls in the Gutenberg sidebar
* A style editor with a live preview on desktop, tablet, and phone widths
* Solid or gradient borders, rounded corners, and marker size
* Two columns, compact spacing, and a maximum height with scroll

= Reading Guide: read times, previews, and more =

Reading Guide is off until you want it. Turn on only the parts you need:

* **Read time** for each section and the whole post. Section times also work without the rest of Reading Guide
* **Section previews** with the first words of each section
* **Length bars** that show which sections are short or long
* **Reading progress** that fades sections as readers pass them
* **Author notes** to introduce a section in your own words
* **Citations** in APA, MLA, Chicago, or Harvard format
* **Reader tools** such as private notes, reactions, and a resume button
* **Export** to copy, download, or print the outline

= Where a table of contents helps =

* Long blog posts and how-to guides
* Documentation and knowledge base articles
* Course notes, lessons, and research posts
* Policy pages and long FAQs

= Accessibility =

The table of contents is a labeled navigation landmark made of real links and lists. Its controls work from the keyboard, you can choose a stronger focus ring, and motion is reduced for visitors who ask for that.

= Shortcode examples =

`[tocguide]`

`[tocguide title="On this page" style="boxed" collapsible="1"]`

`[tocguide sticky="1" guide="1" readtime="1"]`

The [TOCguide documentation](https://matthummel-pa.github.io/tocguide/documentation.html) lists every shortcode option and block setting.

= Privacy =

TOCguide collects no personal data and contacts no outside service. Reactions, notes, and reading position stay in the visitor's own browser. It adds no credit link to your site.

= Source code =

The readable JavaScript and SCSS are in `src/`, and the compiled files are in `build/`. To build from [GitHub](https://github.com/matthummel-pa/tocguide), run `npm install && npm run build`.

== Installation ==

1. In your dashboard, go to **Plugins → Add New** and search for "TOCguide".
2. Install and activate it.
3. Edit a post that has headings and add the **Table of Contents** block.
4. To add one to every post, go to **Settings → TOCguide** and choose an auto-insert position.

== Frequently Asked Questions ==

= How do I add a table of contents to a WordPress post? =

Edit the post, click the **+** button, and search for "Table of Contents" or "TOC". Choose the block with the TOCguide icon. Your headings appear as links right away.

= How do I add a table of contents to every post automatically? =

Go to **Settings → TOCguide → Auto-insert**, choose a position, and tick the post types you want.

= How do I make the table of contents sticky? =

Select the block, open **Behavior** in the sidebar, and turn on **Sticky while scrolling**. For auto-inserted lists, use the same option under **Settings → TOCguide → Auto-insert**. For a floating TOC beside the post on wide screens, choose **Fixed left**.

= Can I hide the table of contents on short posts? =

Yes. Set **Minimum headings** in **Settings → TOCguide**. Posts with fewer headings won't show one.

= How do I exclude a heading from the table of contents? =

Select the Heading block, open **Advanced**, and add `no-toc` under **Additional CSS class(es)**.

= Does it work with the WordPress Table of Contents block? =

Yes. That block currently comes with the Gutenberg plugin. You can use both in one post, and they link to the same headings. If you use auto-insert, TOCguide skips posts that already have the WordPress block.

= Does it work with the classic editor? =

Yes. Add the `[tocguide]` shortcode, or turn on auto-insert.

= Does the table of contents work with Elementor? =

Yes. Add a Shortcode widget with `[tocguide]`. TOCguide reads Elementor's Heading and Text Editor widgets. Headings made by other widgets may not appear.

= Does it work with other page builders? =

It can list headings that are saved as normal HTML in the post content. Some builders store headings elsewhere, so try it on one page first.

= Why does a link stop behind my sticky header? =

Raise the scroll offset in **Settings → TOCguide** until the heading clears your header.

= Will a table of contents help my SEO? =

It gives long posts clear links to each section, which helps readers find what they came for. No plugin can promise better rankings or jump links in search results.

= Does it add schema markup? =

Only if you turn it on. TOCguide can print an ItemList in JSON-LD. Leave it off if your SEO plugin already adds table of contents schema.

= How is read time worked out? =

TOCguide counts the words in each section and divides by 200 words per minute, rounded up.

= What happens to my settings if I delete the plugin? =

They stay unless you ticked the option to delete data on uninstall.

= Where do I get help? =

Ask in the support forum here, or open an issue on [GitHub](https://github.com/matthummel-pa/tocguide/issues).

== Screenshots ==

1. An automatic table of contents in a WordPress post, in the Card style.
2. The same table of contents with Roman numerals, section read times, and a gradient border.
3. Fixed left: a floating table of contents that stays beside the post and highlights the current section.
4. Reading Guide adds read times, previews, and length bars to each section.
5. The Table of Contents block in the editor, with heading levels in the sidebar.
6. The style editor: change colors, type, borders, and markers beside a live preview.
7. Auto-insert settings: choose the position and post types.

== Changelog ==

= 1.8.0 =
* New style editor in Settings → TOCguide, in place of the Design tab. Change colors, type, spacing, borders, and markers beside a live preview, then save.
* Letters and Roman numerals for numbered outlines.
* Reading time per section works without the Reading Guide.
* Round the box and marker corners, set the marker size, and add a solid or gradient border.
* Fixed: with Fixed left, some colors from the settings were hard to read.
* Fixed: reading time per section was always 1 minute in classic editor posts.
* Everything new is off until you turn it on. Your saved look does not change.

= 1.7.0 =
* Security: auto-inserted outlines no longer show the headings, previews, or schema of a password-protected post before the password is entered.
* Requires WordPress 6.6 or newer. The block never loaded in the editor on older versions.
* Tested with WordPress 7.2.
* Links go to the right heading with synced patterns, repeated headings, custom anchors, and on blog and archive pages.
* Block settings for theme styles, smooth scroll, minimum headings, and scroll offset are kept when you save.
* Highlighting, progress, Resume, Focus, and author notes work with non-Latin headings.
* Read time counts Chinese, Japanese, Thai, and Cyrillic text.
* Works beside the WordPress Table of Contents block. Auto-insert skips posts that already have it.
* Accessibility: better keyboard focus, dark theme contrast, larger targets, and clearer screen reader labels. Sticky outlines no longer cover headings, and they stay in place on phones.
* Speed: styles and scripts load only on pages that show an outline.
* New logo and a clearer settings screen.

= 1.6.15 =
* Fixed left stays in the post on blog and archive pages. It still sits in a left column of the main content when you open a single post or page on a wide screen.

Older versions are in the [full changelog](https://github.com/matthummel-pa/tocguide/blob/main/CHANGELOG.md).

== Upgrade Notice ==

= 1.8.0 =
Adds a style editor with a live preview, more marker and border options, and reading time per section. Your saved look does not change.

= 1.7.0 =
Security fix: auto-inserted outlines could show headings from password-protected posts. Update soon. Requires WordPress 6.6 or newer.
