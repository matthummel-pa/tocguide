=== TOCguide – Table of Contents Block & Reading Guide ===
Contributors: matthummel
Donate link: https://matthummel.com
Tags: table of contents, toc, gutenberg block, navigation, reading time
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.6.15
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a table of contents block that builds itself from your headings. Auto-insert, sticky, collapsible, with optional read times and section previews.

== Description ==

TOCguide adds a table of contents to your WordPress posts and pages. It reads your headings, builds a linked outline, and updates when you edit the post. Add the block by hand, use the `[tocguide]` shortcode, or turn on auto-insert and let every post get one.

Turn on **Reading Guide** and the same outline also shows what each section covers and how long it takes to read.

Everything is free. There is no account, no tracking, and no call to an outside service.

= Add a table of contents automatically =

* Place it at the top of the content, after the first heading, or in a fixed left column on wide screens
* Choose which post types get one
* Set a minimum number of headings so short posts stay clean
* Posts that already have the block or shortcode are left alone

= Control what it lists =

* Pick any heading levels from H1 to H6
* Use bullets, numbers, or nested 1.1.1 numbering
* Skip one heading with the CSS class `no-toc`
* Keep your own HTML anchors. TOCguide uses them when they exist and adds them when they don't

= Help readers find their place =

* Smooth scroll, with an offset for sticky headers
* Highlight for the section on screen
* Sticky and collapsible options
* Focus mode, which hides everything but the post until the reader leaves it

= Match your theme =

* Five block styles: Default, Minimal, Boxed, Underline, and Card
* Color, spacing, border, and type controls in the block sidebar
* Site-wide design settings with a live preview
* Two columns, compact spacing, and a maximum height with scroll

= Reading Guide (optional) =

Reading Guide is off until you turn it on for a block or for the whole site. You can switch each part on or off:

* **Section previews:** the first words of each section, under its link
* **Read time:** an estimate for each section and for the full post
* **Length bars:** a quick look at which sections are short and which are long
* **Progress:** sections fade in the outline as the reader passes them
* **Your notes:** a short teaser you write for any section
* **Citations:** copy a section citation in APA, MLA, Chicago, or Harvard format
* **Reactions, private notes, and a resume button:** saved in the reader's own browser
* **Export:** copy, download, or print the outline

It suits long guides, documentation, course notes, and research posts.

= Built to be accessible =

The outline is a labeled `<nav>` landmark made of real links and lists. Controls work from the keyboard, you can choose a stronger focus ring, and motion is reduced for visitors who ask for that.

= Shortcode =

`[tocguide]`

`[tocguide title="On this page" style="boxed" collapsible="1"]`

`[tocguide guide="1" previews="1" readtime="1"]`

The [documentation](https://matthummel-pa.github.io/tocguide/documentation.html) lists every shortcode option.

= Privacy =

TOCguide collects no personal data and contacts no outside service. Reactions, notes, and reading position use `localStorage` and stay on the visitor's device. It adds no credit link to your site.

= Source code =

The readable JavaScript and SCSS are in `src/`, and the compiled files are in `build/`. To build from [GitHub](https://github.com/matthummel-pa/tocguide), run `npm install && npm run build`.

== Installation ==

1. In your dashboard, go to **Plugins → Add New** and search for "TOCguide".
2. Install and activate it.
3. Edit a post that has headings and add the **Table of Contents** block.
4. To add one to every post, go to **Settings → TOCguide** and choose an auto-insert position.

== Frequently Asked Questions ==

= How do I add a table of contents to every post? =

Go to **Settings → TOCguide**, open the auto-insert section, choose a position, and tick the post types you want.

= Can I hide it on short posts? =

Yes. Set **Minimum headings** in **Settings → TOCguide**. Posts with fewer headings won't show an outline.

= How do I leave out one heading? =

Select the Heading block, open **Advanced**, and add `no-toc` under **Additional CSS class(es)**.

= Does it work with the classic editor? =

Yes. Add the `[tocguide]` shortcode, or turn on auto-insert.

= Does it work with Elementor? =

Yes. Add a Shortcode widget with `[tocguide]`. TOCguide reads Elementor's Heading and Text Editor widgets. Headings made by other widgets may not appear.

= Does it work with other page builders? =

It can list headings that are saved as normal HTML in the post content. Some builders store headings elsewhere, so try it on one page first.

= Why does a link stop behind my sticky header? =

Raise the scroll offset in **Settings → TOCguide** until the heading clears your header.

= Does it add schema markup? =

Only if you turn it on. TOCguide can print an ItemList in JSON-LD. Leave it off if your SEO plugin already adds table of contents schema.

= How is read time worked out? =

TOCguide counts the words in each section and divides by 200 words per minute, rounded up.

= What happens to my settings if I delete the plugin? =

They stay unless you ticked the option to delete data on uninstall.

= Where do I get help? =

Ask in the support forum here, or open an issue on [GitHub](https://github.com/matthummel-pa/tocguide/issues).

== Screenshots ==

1. A table of contents at the top of a post.
2. Reading Guide with section previews, read times, and length bars.
3. The block in the editor, with its settings in the sidebar.
4. Auto-insert settings: position, post types, and title.
5. Design settings with the live preview.

== Changelog ==

= 1.6.15 =
* Fixed left stays in the post on blog and archive pages. It still sits in a left column of the main content when you open a single post or page on a wide screen.

= 1.6.14 =
* Resume stays hidden until this visit has a saved place in the post.
* The left outline keeps its column on themes that center the content. Closing it leaves a readable Show outline control.

= 1.6.13 =
* Show page in focused reading is a floating control with an expand icon, a short restore hint, and an Esc keycap so it is obvious how to leave Focus.

Older versions are in the [full changelog](https://github.com/matthummel-pa/tocguide/blob/main/CHANGELOG.md).
