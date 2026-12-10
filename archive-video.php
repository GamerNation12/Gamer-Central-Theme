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
                            <h3 class="video-card-title"><a href="<?php echo esc_url( home_url( user_trailingslashit( 'watch/' . $video['id'] ) ) ); ?>"><?php echo esc_html( $video['title'] ); ?></a></h3>
<div class="video-card-stats">
                                <span class="video-stat" title="Views"><span class="stat-icon stat-views"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="1" stroke="#f472b6" stroke-width="2.5"/><path d="M2 12c0 4 4 8 8 8s8-4 8-8-4-8-8-8-8 4-8 8Z" stroke="#f472b6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['views'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Likes"><span class="stat-icon stat-likes"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3.05.99-3.59 2.36a1 1 0 0 1-1.62 0C11.55 3.99 10.26 3 8.5 3a5.5 5.5 0 0 0-5.5 5.5c0 2.29 1.51 4.04 3 5.5l3 3v1.5h4l3-3Z" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['likes'] ?? 0 ) ); ?></span>
                                <span class="video-stat" title="Comments"><span class="stat-icon stat-comments"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="#a78bfa" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="1" cy="1" r="1" fill="#a78bfa"/></svg></span> <?php echo esc_html( my_yt_format_count( $video['comments'] ?? 0 ) ); ?></span>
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
