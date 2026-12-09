<?php
/**
 * The template for displaying video archive
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="page-header">
            <h1 class="page-title"><?php post_type_archive_title(); ?></h1>
            <p class="page-description">Explore the latest gaming videos, walkthroughs, and highlights.</p>
        </header>

        <div class="video-archive">
            <?php if ( have_posts() ) : ?>
                <div class="video-grid">
                    <?php
                    while ( have_posts() ) : the_post();
                        ?>
                        <article class="video-card" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <div class="video-thumbnail">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'large', array( 'class' => 'video-thumb', 'loading' => 'lazy' ) );
                                } else {
                                    echo '<div class="video-thumb-placeholder">▶</div>';
                                }
                                ?>
                                <span class="video-duration"><?php echo esc_html( get_post_meta( get_the_ID(), '_video_duration', true ) ?: '0:00' ); ?></span>
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="video-overlay"></a>
                            </div>
                            <div class="video-content">
                                <span class="video-category">Gaming</span>
                                <h2 class="video-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
                                <div class="video-meta">
                                    <span class="video-views"><?php echo esc_html( get_post_meta( get_the_ID(), '_video_views', true ) ?: '0' ); ?> views</span>
                                    <span class="video-date"><?php echo get_the_date(); ?></span>
                                </div>
                                <p class="video-excerpt"><?php the_excerpt(); ?></p>
                                <a href="<?php echo esc_url( get_permalink() ); ?>" class="btn btn-primary video-watch">Watch Video</a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    ?>
                </div>

                <div class="video-pagination">
                    <?php
                    the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => __( 'Previous', 'gamer-central' ),
                        'next_text' => __( 'Next', 'gamer-central' ),
                    ) );
                    ?>
                </div>
            <?php else : ?>
                <div class="no-videos">
                    <p><?php esc_html_e( 'No videos found. Check back soon!', 'gamer-central' ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Back to Home</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
get_sidebar();
get_footer();
