# Alicorn: agent instructions

- Use the first option that works: `theme.json`, block or section style, pattern, a little CSS, a filter, a custom block.
- Never hard-code a color, size or time that has a `theme.json` value. Every value under `settings.custom` has to be used somewhere.
- Names describe palette roles (`primary`, `tertiary-light`), not hues or moods. Each client site has its own palette.
- WCAG 2.2 AA, in light, dark, more contrast and forced colors. Motion always has a still version, and it follows the same rule everywhere: in patterns, grids and lists come in one item at a time (`has-reveal-children-up`), heroes can have their own opening, and everything else stays still.
- The editor and the site look the same. The editor doesn't animate unless someone turns previews on.
- Run `npm run check` before committing. `build/` isn't committed.
- This repository is public. Keep client names and site notes out of it.
