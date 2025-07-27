# Live Search API

The theme exposes a REST endpoint at `/wp-json/soheil/v1/search` for real-time results.

## Parameters
- `q` (string, required): Search term.
- `type` (string, optional): Comma separated post types (e.g. `post,page`).
- `ids` (string, optional): Comma separated list of post IDs to limit the search.
- `category` (string, optional): Comma separated category slugs to filter results.
- `post_type` (string, optional): Alias of `type`.
- `fuzzy` (int, optional): Set to `1` to sort results by similarity to the search term.
- `page` (int, optional): Page of results to return.
- `per_page` (int, optional): Number of items per page (max `20`).

Example requests:
```sh
# Basic search scoped to posts
/wp-json/soheil/v1/search?q=seo&type=post

# Fuzzy match filtered by category with pagination

/wp-json/soheil/v1/search?q=design&category=portfolio&fuzzy=1&page=2&per_page=10
```

## Fuzzy search

When `fuzzy=1` is supplied the endpoint sorts matches by similarity using
Levenshtein distance. The JavaScript helper highlights results and limits the
returned items to the five closest titles.

## Filters

Pass `category` or `post_type` parameters (or use a form with
`id="search-filter-form"`) to narrow results. Multiple values may be supplied as
comma separated lists.

## Pagination

`page` and `per_page` control pagination. Responses include a `total_pages`
field so interfaces can implement "load more" behaviour.

## JavaScript helper
`assets/js/search.js` exports a global `initLiveSearch(inputId, suggestionsId, opts)` function. Widgets can call it to attach live search behavior:
```javascript
initLiveSearch('my-input','my-results',{type:'product'});
```
The header search field is initialized automatically. Results replace the default suggestions once a minimum number of characters are typed.

The optional `opts` parameter supports:

- `type` – comma separated post types
- `ids` – array of post IDs
- `debounce` – delay in milliseconds before a request is triggered (default `300`)
- `minLength` – minimum characters required to run a search (default `3`)
- `fuzzy` – boolean to enable similarity ranking

You can modify the default `debounce` and `minLength` globally via the `soheil_search_debounce` and `soheil_search_min_length` filters in PHP.

## Performance notes

Results are cached server-side for ten minutes and the JavaScript helper caches
queries within the session. Repeated requests for the same term will be served
instantly without a new network call.

Every network request is wrapped with `performance.now()` in `assets/js/search.js`
to measure its latency. After each fetch completes a message like
`Live search request latency: 45.3ms` is logged to the browser console. The
script also records `live-search-start` and `live-search-end` marks which can be
viewed in the Performance tab or retrieved with
`performance.getEntriesByName('live-search-fetch')`.

## Search index generator

The theme ships with a PHP script that can export a static search index. Run it
from the WordPress root using WP‑CLI:

```sh
wp eval-file wp-content/themes/soheil-theme/bin/generate-search-index.php
```

This command writes `assets/search-index.json` in the theme directory. The
generated file lists all published posts and pages along with their titles,
permalinks, tags, categories and stored headings.

## Search logs

Every request is logged in the `soheil_search_logs` option with the searched
term and result count. View them with:

```sh
wp option get soheil_search_logs --format=json
```

Clear all stored entries when no longer needed:

```sh
wp option delete soheil_search_logs
```

