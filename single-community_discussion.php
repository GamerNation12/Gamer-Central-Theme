<?php
/**
 * The template for displaying a single community discussion
 */

get_header();
?>

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php while ( have_posts() ) : the_post(); ?>
            <div class="discussion-header">
                <h1 class="discussion-title"><?php the_title(); ?></h1>
                <div class="discussion-meta">
                    <span class="discussion-author"><?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?></span>
                    <span class="discussion-date"><?php echo esc_html( get_the_date() ); ?></span>
                    <span class="discussion-comments"><?php echo esc_html( get_comments_number() ); ?> comments</span>
                </div>
                <div class="discussion-content"><?php the_content(); ?></div>
            </div>

            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;
            ?>
        <?php endwhile; ?>
    </main>
</div>

<?php
get_sidebar();
get_footer();
