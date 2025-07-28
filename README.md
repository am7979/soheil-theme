# Soheil WordPress Theme

This repository contains a minimal placeholder for the **Soheil** WordPress theme.
It is developed by [EsteemDev](https://esteemdev.ir/). The theme is bilingual and
allows switching between English and Persian from the WordPress Customizer. The
YouTube channel for updates is [Esteem](https://youtube.com/@esteem_fa).

## Version

0.0.1

## Language support

The theme ships with `.po` and `.pot` files in the `languages` directory.
**Do not generate `.mo` files** – they are intentionally omitted. WordPress
loads the translations directly from the `.po` files.

Whenever you add new functionality that introduces new translatable strings,
update the `.pot` file and the `.po` files accordingly. Also remember to update
`AGENTS.md` with any new instructions.

## Structure

```
404.php          Template for 404 pages
archive.php      Archive layout
assets/          Placeholder assets directory
functions.php    Theme setup and Customizer options
languages/       Translation files (.po and .pot only)
...
```

This theme is a placeholder and does not contain production ready styles or
scripts. Feel free to expand it to meet your needs.

## CSS build

Utility classes are generated with [Tailwind CSS](https://tailwindcss.com/).
After modifying any PHP templates or files under `template-parts/html/`, run:

```bash
npm run build:css
```

This compiles `style.src.css` to `style.css` using the rules defined in
`tailwind.config.js`.

### Previewing static HTML

After building the CSS you can open any file under `template-parts/html/`
directly in your browser. These prototypes load `../../style.css` so they
display exactly like the WordPress templates.

## Page development

All new pages should be created as PHP templates using the markup found under
`template-parts/html/`. Place any associated styles into `style.css` rather than
separate files. Elementor may be used only as a fallback when a design cannot be
implemented with PHP templates alone. See `AGENTS.md` for detailed workflow
guidelines.

## Search API

See [docs/search-api.md](docs/search-api.md) for details on integrating the live
search endpoint, generating the static index and clearing search logs.

## Documentation

Every new capability must include a dedicated Markdown file under `docs/`
describing how to develop and use it. Update `AGENTS.md` and this README when
the documentation structure changes so contributors know where to find the
latest instructions.
