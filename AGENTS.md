# Repository Guidelines

This repository hosts a placeholder WordPress theme. When adding new features or
modifying existing ones, follow these rules:

1. Maintain compatibility with both English and Persian. Update the `.po` files
   and regenerate the `soheil.pot` template when you introduce new strings.
2. **Do not create or commit `.mo` files**. The theme intentionally loads
   translations directly from `.po` sources.
3. Keep this `AGENTS.md` up to date whenever the development workflow or theme
   structure changes. The README references this file.
4. Prefer simple, readable PHP without heavy dependencies.
5. Use `pages-checklist.md` to track the status of converting HTML layouts under
   `template-parts/html/` into WordPress templates. Update it as pages are
   implemented and remember to refresh translations when new strings are
   introduced.
