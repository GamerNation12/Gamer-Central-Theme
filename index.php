<?php
get_header();
?>

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<?php
$home_video_count = (int) get_option( 'gc_home_videos_count', 0 );
$home_video_page  = (int) get_option( 'gc_home_videos_page', 0 );
$is_video_page    = ( $home_video_page === 0 && ( is_front_page() && is_home() ) ) || ( $home_video_page > 0 && is_page( $home_video_page ) );
if ( $home_video_count > 0 && $is_video_page ) :
    $option_key = 'my_yt_saved_videos_' . md5( 'UCdg6l1t3cU2-DAjmxTitw8A' );
    $videos     = array_slice( get_option( $option_key, array() ), 0, $home_video_count );
    $columns    = max( 1, min( 4, (int) get_option( 'gc_home_videos_columns', 3 ) ) );
    ?>
    <section class="home-videos">
        <header class="home-videos-header">
            <h2 class="home-videos-title">Latest Videos</h2>
            <a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="home-videos-all">View All Videos &rarr;</a>
        </header>
        <div class="home-videos-grid">
            <?php foreach ( $videos as $video ) : ?>
                <article class="video-card home-video-card">
                    <div class="video-thumb-wrap">
                        <img src="https://i.ytimg.com/vi/<?php echo esc_attr( $video['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $video['title'] ); ?>" class="video-thumb" loading="lazy" />
                        <span class="video-play-btn">&#9654;</span>
                        <div class="video-gradient"></div>
                    </div>
                    <div class="video-card-body">
                        <span class="video-card-category">Gaming</span>
                        <h3 class="video-card-title"><a href="<?php echo esc_url( home_url( user_trailingslashit( 'my-youtube-videos/watch/' . $video['id'] ) ) ); ?>"><?php echo esc_html( $video['title'] ); ?></a></h3>
                        <div class="video-card-stats">
                            <span class="video-stat" title="Views"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="1" stroke="currentColor" stroke-width="2.5"/><path d="M2 12c0 4 4 8 8 8s8-4 8-8-4-8-8-8-8 4-8 8Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php echo esc_html( my_yt_format_count( $video['views'] ?? 0 ) ); ?></span>
                            <span class="video-stat" title="Likes">&#128077; <?php echo esc_html( my_yt_format_count( $video['likes'] ?? 0 ) ); ?></span>
                            <span class="video-stat" title="Comments">&#128172; <?php echo esc_html( my_yt_format_count( $video['comments'] ?? 0 ) ); ?></span>
                        </div>
                        <div class="video-card-date"><?php echo esc_html( $video['published'] ?? '' ); ?></div>
                    </div>
                </article>
            <?php endforeach; ?>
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
