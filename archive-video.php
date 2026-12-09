<?php
/**
 * The template for displaying video archive
 */

get_header();

$option_key = 'my_yt_saved_videos_' . md5( 'UCdg6l1t3cU2-DAjmxTitw8A' );
$videos     = get_option( $option_key, array() );
$columns    = max( 1, min( 4, (int) get_option( 'gc_home_videos_columns', 3 ) ) );

$total_views = 0;
$total_likes = 0;
foreach ( $videos as $video ) {
    $total_views += intval( $video['views'] ?? 0 );
    $total_likes += intval( $video['likes'] ?? 0 );
}
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <header class="video-archive-header">
            <div class="video-archive-badge">
                <span class="badge-dot"></span>
                <span class="badge-text">Channel Videos</span>
            </div>
            <h1 class="video-archive-title">Videos</h1>
            <p class="video-archive-desc">Latest gaming videos, walkthroughs, and highlights from Minecraft Gamer Nation.</p>
            <div class="video-archive-stats">
                <div class="stat-item">
                    <span class="stat-value"><?php echo esc_html( count( $videos ) ); ?></span>
                    <span class="stat-label">Videos</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value"><?php echo esc_html( my_yt_format_count( $total_views ) ); ?></span>
                    <span class="stat-label">Total Views</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value"><?php echo esc_html( my_yt_format_count( $total_likes ) ); ?></span>
                    <span class="stat-label">Total Likes</span>
                </div>
            </div>
        </header>

        <?php if ( empty( $videos ) ) : ?>
            <div class="no-videos">
                <div class="empty-icon">&#128247;</div>
                <h3 class="empty-title">No videos yet</h3>
                <p class="empty-desc">Sync your YouTube channel to display videos here.</p>
                <a href="<?php echo esc_url( admin_url( 'options-general.php?page=my-yt-videos-settings' ) ); ?>" class="btn btn-primary">Fetch Videos Now</a>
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
                                <span class="video-stat" title="Views"><span class="stat-icon stat-views"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['views'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Likes"><span class="stat-icon stat-likes"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6.8 10.7c.3-.3.8-.3 1.1 0l1.9 1.9c.4.4 1 .4 1.4 0l1.9-1.9c.3-.3.8-.3 1.1 0 1.1 1.1 2.9 1.8 4.9 1.8 1.9 0 3.8-.8 4.9-1.8.3-.3.8-.3 1.1 0l1.9 1.9A1 1 0 0121 12c0 1.4-.4 2.8-1.2 3.8-.3.3-.8.3-1.1 0l-1.9-1.9c-.4-.4-1-.4-1.4 0l-1.9 1.9c-.3.3-.8.3-1.1 0-1-1-2.9-1.8-4.9-1.8s-3.8.8-4.9 1.8c-.4.4-1 .4-1.4 0l-1.9-1.9c-.3-.3-.3-.8 0-1.1s.3-.8 1.1-0l1.9 1.9c.4.4 1 .4 1.4 0l1.9-1.9c.4-.4 1-.4 1.4 0 1.9-1.9 3.2-3.2 3.2-3.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['likes'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Comments"><span class="stat-icon stat-comments"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 00-.9 3.8 8.5 8.5 0 01-7.6 8c-1.8 0-3.5-.7-4.8-1.9L8 17l5-5 1.9-1.9a8.3 8.3 0 00.9-3.8c0-1.6-.5-3.1-1.4-4.2M5 19c-.7 0-1.3-.3-1.7-.8l-1.7-1.7c-.5-.5-.5-1.4 0-1.9l1.7-1.7c.5-.5 1.4-.5 1.9 0l1.7 1.7c.5.5.5 1.4 0 1.9-.4.4-1 .8-1.7.8M16 3l1.7 1.7c.5.5 1.4.5 1.9 0l1.7-1.7c.5-.5.5-1.4 0-1.9-.4-.4-1-.8-1.7-.8l-1.7 1.7c-.5.5-.5 1.4 0 1.9-.4.4-1 .4-1.9 0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['comments'] ?? 0 ) ); ?></span>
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
