<?php
get_header();
?>

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<?php
$home_video_count = (int) get_option( 'gc_home_videos_count', 0 );
if ( $home_video_count > 0 ) :
    ?>
    <section class="home-videos">
        <header class="home-videos-header">
            <h2 class="home-videos-title">Latest Videos</h2>
            <a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="home-videos-all">View All Videos &rarr;</a>
        </header>
        <div class="home-videos-grid">
            <?php echo do_shortcode( '[my_youtube_videos count=' . $home_video_count . ' columns=' . (int) get_option( 'gc_home_videos_columns', 3 ) . ']' ); ?>
        </div>
    </section>
    <?php
endif;
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php
        if ( is_front_page() && is_home() ) :
            ?>
            <section class="home-welcome">
                <h1 class="home-title">Welcome to Gamer Central</h1>
                <p class="home-lead">Your destination for gaming news, reviews, videos, and community discussion.</p>
            </section>
        <?php endif; ?>

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" style="text-decoration:none; color:inherit;">', '</a></h2>' ); ?>
                    </header>
                    <div class="entry-content">
                        <?php
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail('large', array('style' => 'width:100%; height:auto; border-radius:14px; margin-bottom:15px;'));
                        }
                        ?>
                    </div>
                </article>
                <?php
            endwhile;
            the_posts_navigation();
        else :
            ?>
            <p><?php esc_html_e( 'No posts found.', 'gamer-central' ); ?></p>
            <?php
        endif;
        ?>
    </main>
</div>
<?php
get_sidebar();
get_footer();
