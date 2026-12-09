<?php
/**
 * The template for displaying video archive
 */

get_header();

$option_key = 'my_yt_saved_videos_' . md5( 'UCdg6l1t3cU2-DAjmxTitw8A' );
$videos     = get_option( $option_key, array() );
$columns    = max( 1, min( 4, (int) get_option( 'gc_home_videos_columns', 3 ) ) );
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="video-archive-header">
            <h1 class="video-archive-title">Videos</h1>
            <p class="video-archive-desc">Latest gaming videos, walkthroughs, and highlights.</p>
        </header>

        <?php if ( empty( $videos ) ) : ?>
            <div class="no-videos">
                <p>No videos synced yet. Go to Settings &rarr; My YouTube Videos to fetch your videos.</p>
                <a href="<?php echo esc_url( admin_url( 'options-general.php?page=my-yt-videos-settings' ) ); ?>" class="btn btn-primary">Sync Videos Now</a>
            </div>
        <?php else : ?>
            <div class="video-grid archive-grid">
                <?php foreach ( $videos as $video ) : ?>
                    <article class="video-card">
                        <div class="video-thumb-wrap">
                            <img src="https://i.ytimg.com/vi/<?php echo esc_attr( $video['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $video['title'] ); ?>" class="video-thumb" loading="lazy" />
                            <span class="video-play-btn">&#9654;</span>
                            <div class="video-gradient"></div>
                        </div>
                        <div class="video-card-body">
                            <span class="video-card-category">Gaming</span>
                            <h3 class="video-card-title"><a href="<?php echo esc_url( home_url( user_trailingslashit( 'my-youtube-videos/watch/' . $video['id'] ) ) ); ?>"><?php echo esc_html( $video['title'] ); ?></a></h3>
                            <div class="video-card-stats">
                                <span class="video-stat" title="Views">&#128065; <?php echo esc_html( my_yt_format_count( $video['views'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Likes">&#128077; <?php echo esc_html( my_yt_format_count( $video['likes'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Comments">&#128172; <?php echo esc_html( my_yt_format_count( $video['comments'] ?? 0 ) ); ?></span>
                            </div>
                            <div class="video-card-date"><?php echo esc_html( $video['published'] ?? '' ); ?></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php
get_sidebar();
get_footer();
