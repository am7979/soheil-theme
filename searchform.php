<?php
$uid          = wp_unique_id( 'search-' );
$input_id     = $uid . '-input';
$suggestions  = $uid . '-suggestions';
?>
<form role="search" method="get" class="search-form relative" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <span class="screen-reader-text"><?php echo _x( 'Search for:', 'label', 'soheil' ); ?></span>
        <input type="search" id="<?php echo esc_attr( $input_id ); ?>" class="search-field form-input" placeholder="<?php echo esc_attr_x( 'Try searching for something else...', 'placeholder', 'soheil' ); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" aria-controls="<?php echo esc_attr( $suggestions ); ?>" />
    </label>
    <div id="<?php echo esc_attr( $suggestions ); ?>" class="search-hero-suggestions" role="listbox" aria-live="polite">
        <p class="text-xs font-bold uppercase tracking-wider p-2" style="color: var(--text-muted);">
            <?php esc_html_e( 'Top Searches', 'soheil' ); ?>
        </p>
        <?php
        $top_posts = get_posts( array( 'posts_per_page' => 3 ) );
        foreach ( $top_posts as $p ) {
            echo '<a href="' . esc_url( get_permalink( $p ) ) . '" class="block p-2 text-sm rounded-md">' . esc_html( get_the_title( $p ) ) . '</a>';
        }
        ?>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.initLiveSearch){
                window.initLiveSearch('<?php echo esc_js( $input_id ); ?>','<?php echo esc_js( $suggestions ); ?>');
            }
        });
    </script>
</form>
