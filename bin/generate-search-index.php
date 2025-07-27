#!/usr/bin/env php
<?php
/**
 * Generate a static search index of published posts and pages.
 */

// Attempt to load WordPress from the typical theme location
$root = dirname(__DIR__, 4);
$load = $root . '/wp-load.php';
if (!file_exists($load)) {
    fwrite(STDERR, "Could not locate wp-load.php\n");
    exit(1);
}
require_once $load;

$args = [
    'post_type'      => ['post', 'page'],
    'post_status'    => 'publish',
    'posts_per_page' => -1,
];

$query = new WP_Query($args);
$items = [];
foreach ($query->posts as $post) {
    $terms = wp_get_object_terms(
        $post->ID,
        ['category', 'post_tag'],
        ['fields' => 'names']
    );
    $headings_raw = get_post_meta($post->ID, 'soheil_headings', true);
    $headings = $headings_raw ? array_filter(array_map('trim', explode("\n", $headings_raw))) : [];
    $items[] = [
        'id'       => $post->ID,
        'title'    => get_the_title($post),
        'link'     => get_permalink($post),
        'terms'    => array_values($terms),
        'headings' => $headings,
    ];
}
wp_reset_postdata();

$file = dirname(__DIR__) . '/assets/search-index.json';
file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

printf("Wrote %d entries to %s\n", count($items), $file);

