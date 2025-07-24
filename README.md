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
