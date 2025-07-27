<?php
/*
 * Template Name: Date Archive Page
 */

get_header();

$year      = absint( get_query_var( 'year' ) );
$monthnum  = absint( get_query_var( 'monthnum' ) );
$year      = $year ? $year : date( 'Y' );
$monthnum  = $monthnum ? $monthnum : date( 'n' );
$paged     = max( 1, get_query_var( 'paged' ) );

$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 10,
    'year'           => $year,
    'monthnum'       => $monthnum,
    'paged'          => $paged,
);
$query = new WP_Query( $args );
?>
<main id="primary" class="site-main">
    <section class="py-20 md:py-24 text-center" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold"><?php printf( esc_html__( 'Posts from %1$s %2$s', 'soheil' ), date_i18n( 'F', mktime( 0, 0, 0, $monthnum, 1, $year ) ), $year ); ?></h1>
            <p class="mt-4 text-lg" style="color: var(--text-muted);"><?php esc_html_e( 'An archive of all articles published this month.', 'soheil' ); ?></p>
        </div>
    </section>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-12">
            <aside class="lg:col-span-1">
                <div class="sidebar-sticky space-y-8">
                    <div class="calendar-widget">
                        <h3 class="text-xl font-bold mb-4"><?php esc_html_e( 'Browse by Date', 'soheil' ); ?></h3>
                        <div class="mb-6">
                            <label for="date-archive-year" class="font-semibold text-sm mb-2 block"><?php esc_html_e( 'Year', 'soheil' ); ?></label>
                            <select id="date-archive-year" class="w-full p-2 mt-1 rounded-md border" onchange="document.location.href='<?php echo esc_url( add_query_arg( array( 'year' => '' ), get_permalink() ) ); ?>'+this.value+'&month=<?php echo esc_attr( $monthnum ); ?>';" style="background-color: var(--background); border-color: var(--border);">
                                <?php
                                $years = range( date( 'Y' ), date( 'Y' ) - 5 );
                                foreach ( $years as $y ) {
                                    echo '<option value="' . esc_attr( $y ) . '"' . selected( $year, $y, false ) . '>' . esc_html( $y ) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mt-6">
                            <h4 class="font-semibold text-sm mb-2"><?php esc_html_e( 'Month', 'soheil' ); ?></h4>
                            <div class="month-grid grid grid-cols-3 gap-1 text-sm">
                                <?php
                                for ( $m = 1; $m <= 12; $m++ ) {
                                    $link  = add_query_arg( array( 'year' => $year, 'monthnum' => $m ), get_permalink() );
                                    $name  = date_i18n( 'M', mktime( 0, 0, 0, $m, 15, $year ) );
                                    $class = $m === $monthnum ? 'active' : '';
                                    echo '<a href="' . esc_url( $link ) . '" class="' . esc_attr( $class ) . '">' . esc_html( $name ) . '</a>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
            <div class="lg:col-span-3">
                <div class="space-y-8">
                    <?php if ( $query->have_posts() ) :
                        while ( $query->have_posts() ) : $query->the_post(); ?>
                            <a href="<?php the_permalink(); ?>" class="post-card group block">
                                <div class="flex flex-col sm:flex-row">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail( 'large', array( 'class' => 'w-full sm:w-1/3 h-auto object-cover' ) ); ?>
                                    <?php else : ?>
                                        <img src="https://placehold.co/600x338/FFB800/111111?text=Post" alt="<?php the_title_attribute(); ?>" class="w-full sm:w-1/3 h-auto object-cover" />
                                    <?php endif; ?>
                                    <div class="p-6 flex-1">
                                        <h2 class="post-card-title text-xl font-bold mb-2 group-hover:text-[color:var(--accent-1)] transition-colors"><?php the_title(); ?></h2>
                                        <p class="text-sm mb-4" style="color: var(--text-muted);">
                                            <?php echo get_the_date(); ?> <?php esc_html_e( 'by', 'soheil' ); ?> <?php the_author(); ?>.
                                        </p>
                                        <div class="text-xs" style="color: var(--text-muted);">
                                            <?php $cats = get_the_category(); if ( $cats ) : ?>
                                                <span><?php printf( esc_html__( 'In %s', 'soheil' ), esc_html( $cats[0]->name ) ); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endwhile; wp_reset_postdata(); else : ?>
                        <?php get_template_part( 'template-parts/content', 'none' ); ?>
                    <?php endif; ?>
                </div>
                <nav class="pagination flex justify-center gap-2 mt-12" aria-label="<?php esc_attr_e( 'Pagination', 'soheil' ); ?>">
                    <?php
                    echo paginate_links( array(
                        'total'   => $query->max_num_pages,
                        'current' => $paged,
                    ) );
                    ?>
                </nav>
            </div>
        </div>
    </div>
</main>
<?php
get_footer();

