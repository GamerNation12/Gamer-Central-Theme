<?php
/**
 * The template for displaying the community discussions archive
 */

get_header();
?><!-- community archive template loaded -->

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <div class="discussion-archive-wrap">
            <h1 class="archive-title">Community Discussions</h1>
            <p class="archive-desc">Start a conversation or join an existing one.</p>

            <?php
            echo do_shortcode( '[gc_start_discussion]' );
            echo do_shortcode( '[gc_discussions_list posts_per_page="12"]' );
            ?>
        </div>
    </main>
</div>

<?php
get_sidebar();
get_footer();
