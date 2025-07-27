# Live Search API

The theme exposes a REST endpoint at `/wp-json/soheil/v1/search` for real-time results.

## Parameters
- `q` (string, required): Search term.
- `type` (string, optional): Comma separated post types (e.g. `post,page`).
- `ids` (string, optional): Comma separated list of post IDs to limit the search.

Example request:
```sh
/wp-json/soheil/v1/search?q=seo&type=post
```

## JavaScript helper
`assets/js/search.js` exports a global `initLiveSearch(inputId, suggestionsId, opts)` function. Widgets can call it to attach live search behavior:
```javascript
initLiveSearch('my-input','my-results',{type:'product'});
```
The header search field is initialized automatically. Results replace the default suggestions once three or more characters are typed.

## Performance notes

Results are cached server-side for ten minutes and the JavaScript helper caches
queries within the session. Repeated requests for the same term will be served
instantly without a new network call.

## Search index generator

The theme ships with a PHP script that can export a static search index. Run it
from the WordPress root using WP‑CLI:

```sh
wp eval-file wp-content/themes/soheil-theme/bin/generate-search-index.php
```

This command writes `assets/search-index.json` in the theme directory. The
generated file lists all published posts and pages along with their titles,
permalinks, tags, categories and stored headings.

