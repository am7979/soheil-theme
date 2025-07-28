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

6. When converting static HTML layouts:
   - Translate each file to a PHP template located under `template-parts/html/`.
   - Move all styles into `style.css`, reusing existing rules where possible and merging duplicates.
   - Build the page using PHP templates by default. Only fall back to Elementor widgets if the design cannot be reproduced in PHP.
   - Confirm the PHP implementation matches the original design before creating or modifying any Elementor widgets.

7. When implementing page designs provided as raw HTML:
   - Use the HTML file as a guide and create a matching PHP template in the theme first.
   - Resort to a blank Elementor page only when necessary and rebuild the design using theme widgets.
   - Create any needed widgets first, using the theme's default colours and styling.
   - Reproduce the design entirely through these widgets instead of custom HTML snippets.
   - Provide light and dark mode styles for every page.
   - Load the `vazirmatn` font locally from `assets/fonts/vazirmatn.css` with all required weights, falling back to Google Fonts only if the local sheet fails.
   - Ensure SEO options (titles, descriptions, canonical tags) are configured on each page, ideally via Rank Math SEO.
   - Allow all page text to be customizable by the user.
   - Use placeholder for images (placehold.co).

8. Document every new capability and integration:
   - Create a Markdown file under `docs/` for each feature explaining how to
     develop, use and connect it with other parts of the project.
   - Update the README and cross-reference any relevant documentation.
 - Ensure these instructions cover setup steps, configuration options and
    example code so future contributors can reproduce the functionality.

9. CSS utilities are compiled with Tailwind. After changing any PHP template or
   files under `template-parts/html/`, run `npm run build:css` to regenerate
   `style.css`.
