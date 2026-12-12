<?php
/**
 * The template for displaying the community discussions archive
 */

get_header();
?>

<?php if ( function_exists( 'gamer_central_breadcrumbs' ) ) : gamer_central_breadcrumbs(); endif; ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <div class="discussion-archive-wrap">
            <h1 class="archive-title">Community Discussions</h1>
            <p class="archive-desc">Start a conversation or join an existing one.</p>

            <!-- Debug info -->
            <?php
            $post_type_obj = get_post_type_object( 'community_discussion' );
            $has_shortcode_start = function_exists( 'gc_start_discussion_form' );
            $has_shortcode_list = function_exists( 'gc_discussions_list_shortcode' );
            $post_type_exists = post_type_exists( 'community_discussion' );
            $discussions = get_posts( array(
                'post_type'      => 'community_discussion',
                'posts_per_page' => 12,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ) );
            ?>
            <div class="debug-info" style="background:#ef4444;color:#fff;padding:12px;margin:24px 0;border-radius:8px;font-size:13px;line-height:1.4;">
                <strong>Debug:</strong><br>
                post_type_exists: <?php echo $post_type_exists ? 'yes' : 'no'; ?><br>
                post_type_obj: <?php echo $post_type_obj ? 'loaded' : 'null'; ?><br>
                shortcode_start_exists: <?php echo $has_shortcode_start ? 'yes' : 'no'; ?><br>
                shortcode_list_exists: <?php echo $has_shortcode_list ? 'yes' : 'no'; ?><br>
                published_discussions: <?php echo count( $discussions ); ?><br>
                current_user_id: <?php echo get_current_user_id(); ?><br>
                is_user_logged_in: <?php echo is_user_logged_in() ? 'yes' : 'no'; ?>
            </div>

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
