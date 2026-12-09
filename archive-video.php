<?php
/**
 * The template for displaying video archive
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="page-header">
            <h1 class="page-title">Videos</h1>
            <p class="page-description">Latest gaming videos, walkthroughs, and highlights from the channel.</p>
            <div class="video-filters">
                <a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="filter-chip active">All</a>
                <a href="#" class="filter-chip">Popular</a>
                <a href="#" class="filter-chip">Recent</a>
            </div>
        </header>

        <div class="video-archive">
            <?php echo do_shortcode( '[my_youtube_videos columns=' . (int) get_option( 'gc_home_videos_columns', 3 ) . ']' ); ?>
        </div>
    </main>
</div>

<?php
get_sidebar();
get_footer();
