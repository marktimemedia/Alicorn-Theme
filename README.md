# Alicorn

A WordPress block theme. Needs WordPress 7.2 and PHP 8.3.

Design settings live in `theme.json`. Sass in `assets/sass` covers what `theme.json` can't do yet.

## Working on it

You need Node 22.22 or newer, and Composer.

```bash
npm install
composer install
npm start
```

`build/` isn't in Git, so run `npm run build` after switching branches.

| Command | What it does |
|---|---|
| `npm run build` | Builds the CSS and JavaScript |
| `npm run check` | Everything GitHub checks: build, linting, theme names, color contrast |
| `npm run check:contrast` | Checks text contrast in light, dark and more contrast. Run it after changing colors |
| `npm run fix` | Fixes what the linters can fix themselves |
| `npm run zip` | Makes `alicorn.zip`, ready to upload to a site |

## Headers, footers and menus

Each header, footer and mobile menu is a pattern, with a template part that uses it. Swap them in the Site Editor from the part's Design panel. A mobile menu is chosen in the Navigation block's Overlay setting; leave it alone and WordPress's own is styled to match.

Menus switch to mobile at 960px. That number is in `theme.json` (`settings.viewport.tablet`) and `assets/sass/base/_breakpoints.scss`, and `npm run check` makes sure they match.

Gravity Forms and WooCommerce styles only load on sites that use them.

## Motion

Buttons, links, cards, menus, tabs and accordions respond the same way everywhere, using the timings in `settings.custom.motion`. In patterns, grids and lists come in one item at a time. Other sections stay still. Change, add or remove an entrance in the block's Animation panel. The editor stays still unless previews are on in its preview menu.

`settings.custom.motion.show` sets the limit for the whole site: `all`, `small` (no entrances or page transitions) or `none`. Visitors who ask for reduced motion always get the still version.

Link a button to `#copy-link` to make it copy the page's address.

## Patterns and templates

Patterns are in six groups in the inserter: heroes and page headers, layouts, sections, posts and news, stories, and whole pages. A whole page is made of the other patterns, so changing one changes both.

- Heroes and page headers hold the page's only level 1 heading. The default page template has no title for that reason; choose "Page with title" for plain pages.
- Posts have three layouts: the default has the title on the featured image and sticky details on the right. The other two have one column. The summary beside a post is its excerpt, and only shows if you write one.
- Buttons link to `#contact` and `#prices`. Those sections have matching anchors, or change the links.
- Topic tiles and case studies use Categories. Pick another taxonomy or post type in the block's settings.

## Releasing

Set the version in `style.css` and `package.json`, run `npm run check`, then `npm run zip`.

## Child themes

Set `Template: alicorn` in the child's `style.css`, and put only the values you want to change in its `theme.json`.

## Credit

Alicorn started from [Blockbase](https://github.com/Automattic/themes/tree/trunk/blockbase) by Automattic. Both are GPLv2 or later.
