<p align="center">
  <img src="docs/assets/readme-hero.svg" alt="TOCguide: the table of contents that reads with your reader. One WordPress block that builds a linked outline from your headings." width="100%">
</p>

<p align="center">
  <a href="https://github.com/matthummel-pa/tocguide/releases/latest/download/tocguide.zip"><img src="docs/assets/button-download.svg" alt="Download free" height="48"></a>
  &nbsp;
  <a href="https://matthummel-pa.github.io/tocguide/documentation.html"><img src="docs/assets/button-docs.svg" alt="Read the docs" height="48"></a>
  &nbsp;
  <a href="https://matthummel-pa.github.io/tocguide/support.html"><img src="docs/assets/button-support.svg" alt="Get support" height="48"></a>
</p>

<p align="center">
  <a href="https://github.com/matthummel-pa/tocguide/actions/workflows/ci.yml"><img alt="CI status" src="https://github.com/matthummel-pa/tocguide/actions/workflows/ci.yml/badge.svg"></a>
  <img alt="Version 1.7.0" src="https://img.shields.io/badge/version-1.7.0-1650b8">
  <img alt="WordPress 6.6 or later" src="https://img.shields.io/badge/WordPress-6.6%2B-1650b8">
  <img alt="PHP 7.4 or later" src="https://img.shields.io/badge/PHP-7.4%2B-1650b8">
  <img alt="License: GPLv2 or later" src="https://img.shields.io/badge/license-GPLv2%2B-15803d">
</p>

TOCguide adds a table of contents to WordPress posts and pages. It reads your headings, builds a linked outline, and updates when you edit the post. Turn on **Reading Guide** and the same outline also shows what each section covers and how long it takes to read.

Everything is free. There is no account, no tracking, and no call to an outside service.

<p align="center">
  <img src="docs/assets/screens/reading-guide.webp" alt="A blog post about garden beds with a TOCguide outline. Each section link has a read time and a short preview under it." width="760">
</p>

## What you get

| | |
| --- | --- |
| **An outline in the HTML** | PHP prints the list and its anchors, so links work before any JavaScript runs. |
| **Your choice of placement** | Use the block, the `[tocguide]` shortcode, or auto-insert for every post. On wide screens, Fixed left keeps the outline beside the post. |
| **Reading Guide** | Optional section previews, read times, length bars, progress, author notes, and citations. |
| **Study tools** | Optional progress bar, Resume button, private notes, and an export bar. Saved data stays in the reader's browser. |
| **Focus mode** | Optional. Clears everything but the post until the reader selects **Show page** or presses Escape. |
| **Your look** | Five block styles, plus site-wide color, type, and spacing with a live preview. |
| **Accessible markup** | A labeled `<nav>` landmark, real links and lists, keyboard controls, and reduced motion. |

## Get started

1. In WordPress, open **Plugins → Add New** and search for TOCguide. You can also upload [tocguide.zip](https://github.com/matthummel-pa/tocguide/releases/latest/download/tocguide.zip).
2. Edit a post that has headings, and insert the **Table of Contents** block.
3. To add an outline to every post, open **Settings → TOCguide → Auto-insert**.

To leave a heading out, give it the CSS class `no-toc`.

<table>
  <tr>
    <td width="50%"><img src="docs/assets/screens/editor.webp" alt="The WordPress editor with a Table of Contents block selected and its heading level settings open in the sidebar."></td>
    <td width="50%"><img src="docs/assets/screens/design.webp" alt="The style editor in TOCguide settings, with presets and colors on the left and a live preview of a sample article on the right."></td>
  </tr>
  <tr>
    <td>Block settings in the editor</td>
    <td>Style editor with a live preview</td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/assets/screens/fixed-left.webp" alt="A blog post with a dark outline fixed on the left. The section being read is highlighted."></td>
    <td width="50%"><img src="docs/assets/screens/styled.webp" alt="An outline with Roman numerals, a read time for each section, and a blue gradient border."></td>
  </tr>
  <tr>
    <td>Fixed left keeps the outline beside the post</td>
    <td>Roman numerals, section read times, and a gradient border</td>
  </tr>
</table>

### Shortcode

```text
[tocguide]
[tocguide title="On this page" style="boxed" collapsible="1"]
[tocguide guide="1" previews="1" readtime="1"]
```

The docs list [every shortcode option](https://matthummel-pa.github.io/tocguide/documentation.html#shortcode).

### Upgrading from a version before 1.5.0

The block, shortcode, and settings were renamed in 1.5.0. Insert the block again, update any custom CSS to the `.tocguide` classes, and save **Settings → TOCguide** once. Old settings are not carried over.

## Develop

You need Node.js 20 or later. Clone the repo into `wp-content/plugins`, build it, and activate the plugin.

```bash
git clone https://github.com/matthummel-pa/tocguide.git
cd tocguide
npm install
npm run build        # or: npm run start, to rebuild as you work
```

Check your work before you open a pull request:

```bash
npm run lint:js
npm run lint:css
composer install && composer phpcs
```

`build/` is not in the repo, so the block does not register until you build.

| Path | What it holds |
| --- | --- |
| `tocguide.php` | Plugin headers, constants, and startup |
| `includes/` | Settings, heading parser, plugin hooks, and admin classes |
| `src/` | Block source: editor, front-end script, styles, and `render.php` |
| `admin/` | The settings and Docs & Support screens |
| `docs/` | The docs site, published with GitHub Pages |
| `.wordpress-org/` | Icon, banner, and screenshots for WordPress.org |

Use the `tocguide_headings` filter to change the heading list in PHP. There is an [example in the docs](https://matthummel-pa.github.io/tocguide/documentation.html#dev-filters).

The [developer guide](docs/DEVELOPER_SOP.md) covers architecture, testing, and releases. Read [CONTRIBUTING.md](CONTRIBUTING.md) before you send a change.

## Help and project docs

- **Something is not working:** try the [common fixes](https://matthummel-pa.github.io/tocguide/support.html#fixes), then [open an issue](https://github.com/matthummel-pa/tocguide/issues).
- **Security problem:** follow [SECURITY.md](SECURITY.md). Please do not open a public issue.
- **What the plugin stores:** see [PRIVACY.md](PRIVACY.md).
- **What changed:** see [CHANGELOG.md](CHANGELOG.md).
- **WordPress.org rules and naming:** see the [directory notes](docs/wordpress-org/PLUGIN_DIRECTORY.md) and [naming notes](docs/NAMING.md).

## License

[GPLv2 or later](LICENSE). The docs site fonts in `docs/assets/fonts` use the SIL Open Font License and are not part of the plugin zip.

Built by [Matt Hummel](https://matthummel.com). TOCguide is independent and not affiliated with any other company or plugin.
