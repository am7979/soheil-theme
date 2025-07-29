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

## CSS

All styles are provided in the precompiled `style.css` file. You can edit this stylesheet directly to add or adjust rules.

## Menus and Widgets

Assign menus and widgets after activating the theme to populate the header and footer:

1. Go to **Appearance → Menus** and set a menu for both the **Primary Menu** and **Footer Menu** locations.
2. Visit **Appearance → Widgets** and add widgets to the **Header Widget Area** and **Footer Widget Area**.

Without these menus and widgets the header and footer will appear minimal.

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
