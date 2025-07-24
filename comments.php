<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            if ( 1 === $comments_number ) {
                printf( esc_html__( 'One comment on "%1$s"', 'soheil' ), '<span>' . get_the_title() . '</span>' );
            } else {
                printf( esc_html( _nx( '%1$s comment on "%2$s"', '%1$s comments on "%2$s"', $comments_number, 'comments title', 'soheil' ) ), number_format_i18n( $comments_number ), '<span>' . get_the_title() . '</span>' );
            }
            ?>
        </h2>
        <ol class="comment-list">
            <?php wp_list_comments(); ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php if ( comments_open() ) : ?>
        <?php comment_form(); ?>
    <?php endif; ?>
</div>
