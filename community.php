<?php
/**
 * Template Name: Community Discussion
 * The template for displaying the community discussion page
 */

get_header();
?>

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <section class="community-discussion">
            <h1 class="community-title"><?php the_title(); ?></h1>
            <p class="community-desc"><?php echo esc_html( get_the_content() ); ?></p>

            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            else :
                ?>
                <p class="no-comments">No discussions yet. Be the first to start one!</p>
                <?php
            endif;
            ?>
        </section>
    </main>
</div>

<?php
get_sidebar();
get_footer();
