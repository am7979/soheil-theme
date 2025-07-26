<?php
/**
 * Template for AMP version of a single post
 *
 * @package Soheil
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

while ( have_posts() ) :
    the_post();
?>
<!doctype html>
<html amp <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1">
    <link rel="canonical" href="<?php the_permalink(); ?>">
    <style amp-boilerplate>body{visibility:hidden}</style><noscript><style amp-boilerplate>body{visibility:visible}</style></noscript>
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <style amp-custom>
<?php
    // Output only AMP specific CSS from style.css
    $css = file_get_contents( get_template_directory() . '/style.css' );
    echo apply_filters( 'soheil_amp_css', $css );
?>
    </style>
</head>
<body>
    <article class="container">
        <nav class="breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'soheil' ); ?></a>
            &rsaquo;
            <?php the_category( ', ' ); ?>
        </nav>
        <header>
            <?php the_title( '<h1>', '</h1>' ); ?>
            <div class="meta-info">
                <span><?php printf( __( 'By %s', 'soheil' ), get_the_author() ); ?></span>
                &bull;
                <span><?php echo get_the_date(); ?></span>
            </div>
        </header>
        <?php if ( has_post_thumbnail() ) : ?>
            <figure>
                <?php
                    $img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                ?>
                <amp-img src="<?php echo esc_url( $img[0] ); ?>" width="<?php echo esc_attr( $img[1] ); ?>" height="<?php echo esc_attr( $img[2] ); ?>" layout="responsive" alt="">
                </amp-img>
            </figure>
        <?php endif; ?>
        <div class="content-body">
            <?php the_content(); ?>
        </div>
        <p><a href="<?php the_permalink(); ?>" rel="nofollow"><?php _e( 'View Full Version', 'soheil' ); ?></a></p>
    </article>
</body>
</html>
<?php
endwhile;
