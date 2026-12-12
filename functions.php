<?php
if ( ! defined( '_S_VERSION' ) ) {
    define( '_S_VERSION', '3.7' );
}

function gamer_central_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus(
        array(
            'menu-1' => esc_html__( 'Primary', 'gamer-central' ),
        )
    );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'      => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
}

add_action( 'after_setup_theme', 'gamer_central_setup' );

/* ===== Community Discussion System ===== */

if ( ! function_exists( 'gc_register_discussion_post_type' ) ) :
    function gc_register_discussion_post_type() {
        register_post_type( 'community_discussion', array(
            'labels' => array(
                'name'               => 'Discussions',
                'singular_name'      => 'Discussion',
                'add_new'            => 'Start Discussion',
                'add_new_item'       => 'Start New Discussion',
                'edit_item'          => 'Edit Discussion',
                'new_item'           => 'New Discussion',
                'view_item'          => 'View Discussion',
                'search_items'       => 'Search Discussions',
                'not_found'          => 'No discussions found.',
                'not_found_in_trash' => 'No discussions found in trash.',
            ),
            'public'         => true,
            'publicly_queryable' => true,
            'show_ui'        => true,
            'show_in_menu'   => true,
            'show_in_nav_menus' => true,
            'show_in_admin_bar' => true,
            'menu_position'  => 25,
            'menu_icon'      => 'dashicons-groups',
            'capability_type'=> 'post',
            'map_meta_cap'   => true,
            'hierarchical'   => false,
            'supports'       => array( 'title', 'editor', 'author', 'comments', 'revisions' ),
            'has_archive'    => true,
            'rewrite'        => array( 'slug' => 'discussions' ),
            'query_var'      => true,
        ) );
    }
    add_action( 'init', 'gc_register_discussion_post_type' );
endif;

if ( ! function_exists( 'gc_flush_discussion_rewrite' ) ) :
    function gc_flush_discussion_rewrite() {
        gc_register_discussion_post_type();
        flush_rewrite_rules();
    }
    register_activation_hook( __FILE__, 'gc_flush_discussion_rewrite' );
endif;

add_action( 'init', function() {
    $theme_version = '3.12';
    $flushed_version = get_option( 'gc_permalinkss_flushed_version', '' );
    if ( $flushed_version !== $theme_version ) {
        update_option( 'gc_permalinkss_flushed_version', $theme_version );
    }
}, 15 );

/**
 * Frontend form to start a new discussion
 */
if ( ! function_exists( 'gc_start_discussion_form' ) ) :
    function gc_start_discussion_form() {
        if ( ! is_user_logged_in() ) {
            return '<div style="background:#ff0000;color:#ffffff;padding:24px;margin:24px 0;border:4px solid #ffffff;border-radius:8px;font-size:24px;font-weight:bold;text-align:center;">NOT LOGGED IN - LOG IN TO START DISCUSSION</div><p><a href="' . esc_url( wp_login_url( get_permalink() ) ) . '" class="btn btn-primary">Log in</a></p>';
        }

        $message = '';
        if ( isset( $_POST['gc_start_discussion'] ) && check_admin_referer( 'gc_start_discussion_nonce' ) ) {
            $title   = sanitize_text_field( $_POST['gc_discussion_title'] ?? '' );
            $content = sanitize_textarea_field( $_POST['gc_discussion_content'] ?? '' );

            if ( empty( $title ) || empty( $content ) ) {
                $message = '<div class="notice notice-error"><p>Please fill in both title and content.</p></div>';
            } else {
                $post_id = wp_insert_post( array(
                    'post_title'   => $title,
                    'post_content' => $content,
                    'post_status'  => 'publish',
                    'post_type'    => 'community_discussion',
                    'post_author'  => get_current_user_id(),
                ) );

                if ( ! is_wp_error( $post_id ) ) {
                    $message = '<div class="notice notice-success"><p>Discussion started! <a href="' . esc_url( get_permalink( $post_id ) ) . '">View it</a></p></div>';
                } else {
                    $message = '<div class="notice notice-error"><p>Failed to create discussion.</p></div>';
                }
            }
        }

        $html = '';
        $html .= $message;
        $html .= '<div class="discussion-form-wrap">';
        $html .= '<h2 class="discussion-form-title">Start a New Discussion</h2>';
        $html .= '<form method="post" action="">';
        $html .= wp_nonce_field( 'gc_start_discussion_nonce', true );
        $html .= '<div class="discussion-form-field">';
        $html .= '<label for="gc_discussion_title">Title</label>';
        $html .= '<input type="text" name="gc_discussion_title" id="gc_discussion_title" required placeholder="What is on your mind?" />';
        $html .= '</div>';
        $html .= '<div class="discussion-form-field">';
        $html .= '<label for="gc_discussion_content">Content</label>';
        $html .= '<textarea name="gc_discussion_content" id="gc_discussion_content" required rows="6" placeholder="Share your thoughts with the community..."></textarea>';
        $html .= '</div>';
        $html .= '<input type="hidden" name="gc_start_discussion" value="1" />';
        $html .= '<button type="submit" class="btn btn-primary">Start Discussion</button>';
        $html .= '</form>';
        $html .= '</div>';

        return $html;
    }
    add_shortcode( 'gc_start_discussion', 'gc_start_discussion_form' );
endif;

/**
 * Shortcode to list recent discussions
 */
if ( ! function_exists( 'gc_discussions_list_shortcode' ) ) :
    function gc_discussions_list_shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'posts_per_page' => 10,
        ), $atts, 'gc_discussions_list' );

        $discussions = get_posts( array(
            'post_type'      => 'community_discussion',
            'posts_per_page' => intval( $atts['posts_per_page'] ),
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );

        if ( empty( $discussions ) ) {
            return '<p>No discussions yet. Be the first to start one!</p>';
        }

        $html = '<div class="discussions-list">';
        foreach ( $discussions as $discussion ) {
            $html .= '<article class="discussion-item">';
            $html .= '<h3 class="discussion-item-title"><a href="' . esc_url( get_permalink( $discussion->ID ) ) . '">' . esc_html( $discussion->post_title ) . '</a></h3>';
            $html .= '<div class="discussion-item-meta">';
            $html .= '<span class="discussion-item-author">' . esc_html( get_the_author_meta( 'display_name', $discussion->post_author ) ) . '</span>';
            $html .= '<span class="discussion-item-date">' . esc_html( get_the_date( '', $discussion->ID ) ) . '</span>';
            $html .= '<span class="discussion-item-comments">' . esc_html( get_comments_number( $discussion->ID ) ) . ' comments</span>';
            $html .= '</div>';
            $html .= '<div class="discussion-item-excerpt">' . esc_html( wp_trim_words( $discussion->post_content, 25 ) ) . '</div>';
            $html .= '</article>';
        }
        $html .= '</div>';

        return $html;
    }
    add_shortcode( 'gc_discussions_list', 'gc_discussions_list_shortcode' );
endif;

/**
 * Extend nonce life to 7 days so links don't expire quickly
 */
add_filter( 'nonce_life', function() {
    return 7 * DAY_IN_SECONDS;
} );

/**
 * Enable comments on community_discussion post type (replies)
 */
add_action( 'init', function() {
    $post_type_object = get_post_type_object( 'community_discussion' );
    if ( $post_type_object ) {
        $post_type_object->supports[] = 'comments';
    }
} );

/**
 * Frontend form to edit a discussion
 */
if ( ! function_exists( 'gc_edit_discussion_form' ) ) :
    function gc_edit_discussion_form( $atts ) {
        $atts = shortcode_atts( array(
            'id' => 0,
        ), $atts, 'gc_edit_discussion' );

        if ( ! is_user_logged_in() ) {
            return '<p><a href="' . esc_url( wp_login_url( get_permalink() ) ) . '" class="btn btn-primary">Log in</a></p>';
        }

        $discussion = get_post( $atts['id'] );
        if ( ! $discussion || $discussion->post_type !== 'community_discussion' ) {
            return '<p>Discussion not found.</p>';
        }

        if ( $discussion->post_author !== get_current_user_id() && ! current_user_can( 'manage_options' ) ) {
            return '<p>You do not have permission to edit this discussion.</p>';
        }

        $message = '';
        if ( isset( $_POST['gc_edit_discussion'] ) && check_admin_referer( 'gc_edit_discussion_nonce' ) ) {
            $title   = sanitize_text_field( $_POST['gc_discussion_title'] ?? '' );
            $content = sanitize_textarea_field( $_POST['gc_discussion_content'] ?? '' );

            if ( empty( $title ) || empty( $content ) ) {
                $message = '<div class="notice notice-error"><p>Please fill in both title and content.</p></div>';
            } else {
                $updated = wp_update_post( array(
                    'ID'           => $atts['id'],
                    'post_title'   => $title,
                    'post_content' => $content,
                ) );

                if ( ! is_wp_error( $updated ) ) {
                    $message = '<div class="notice notice-success"><p>Discussion updated!</p></div>';
                } else {
                    $message = '<div class="notice notice-error"><p>Failed to update discussion.</p></div>';
                }
            }
        }

        $html = '';
        $html .= $message;
        $html .= '<div class="discussion-form-wrap">';
        $html .= '<h2 class="discussion-form-title">Edit Discussion</h2>';
        $html .= '<form method="post" action="">';
        $html .= wp_nonce_field( 'gc_edit_discussion_nonce', true );
        $html .= '<input type="hidden" name="gc_edit_discussion" value="1" />';
        $html .= '<div class="discussion-form-field">';
        $html .= '<label for="gc_discussion_title">Title</label>';
        $html .= '<input type="text" name="gc_discussion_title" id="gc_discussion_title" required value="' . esc_attr( $discussion->post_title ) . '" />';
        $html .= '</div>';
        $html .= '<div class="discussion-form-field">';
        $html .= '<label for="gc_discussion_content">Content</label>';
        $html .= '<textarea name="gc_discussion_content" id="gc_discussion_content" required rows="6">' . esc_textarea( $discussion->post_content ) . '</textarea>';
        $html .= '</div>';
        $html .= '<button type="submit" class="btn btn-primary">Save Changes</button>';
        $html .= '</form>';
        $html .= '</div>';

        return $html;
    }
    add_shortcode( 'gc_edit_discussion', 'gc_edit_discussion_form' );
endif;

/**
 * Delete a discussion
 */
add_action( 'template_redirect', function() {
    if ( ! is_user_logged_in() || ! isset( $_POST['gc_delete_discussion'] ) ) {
        return;
    }

    check_admin_referer( 'gc_delete_discussion_nonce' );

    $discussion_id = intval( $_POST['discussion_id'] ?? 0 );
    $discussion    = get_post( $discussion_id );

    if ( $discussion && $discussion->post_type === 'community_discussion' ) {
        if ( $discussion->post_author === get_current_user_id() || current_user_can( 'manage_options' ) ) {
            wp_delete_post( $discussion_id, true );
            wp_safe_redirect( home_url( '/' ) );
            exit;
        }
    }
} );

/**
 * React to a discussion (like/unlike via post meta)
 */
add_action( 'template_redirect', function() {
    if ( ! is_user_logged_in() || ! isset( $_POST['gc_react_discussion'] ) ) {
        return;
    }

    check_admin_referer( 'gc_react_discussion_nonce' );

    $discussion_id = intval( $_POST['discussion_id'] ?? 0 );
    $user_id       = get_current_user_id();
    $reaction_meta = 'gc_discussion_reactions_' . $discussion_id;

    $reactions = get_post_meta( $discussion_id, $reaction_meta, true );
    if ( ! is_array( $reactions ) ) {
        $reactions = array();
    }

    if ( isset( $reactions[ $user_id ] ) ) {
        unset( $reactions[ $user_id ] );
    } else {
        $reactions[ $user_id ] = time();
    }

    update_post_meta( $discussion_id, $reaction_meta, $reactions );

    wp_safe_redirect( wp_get_referer() ?: home_url( '/' ) );
    exit;
} );

/**
 * Get reaction count for a discussion
 */
if ( ! function_exists( 'gc_get_discussion_reaction_count' ) ) :
    function gc_get_discussion_reaction_count( $discussion_id ) {
        $reaction_meta = 'gc_discussion_reactions_' . $discussion_id;
        $reactions     = get_post_meta( $discussion_id, $reaction_meta, true );
        return is_array( $reactions ) ? count( $reactions ) : 0;
    }
endif;

/**
 * Check if current user has reacted to a discussion
 */
if ( ! function_exists( 'gc_user_reacted_to_discussion' ) ) :
    function gc_user_reacted_to_discussion( $discussion_id ) {
        if ( ! is_user_logged_in() ) {
            return false;
        }
        $reaction_meta = 'gc_discussion_reactions_' . $discussion_id;
        $reactions     = get_post_meta( $discussion_id, $reaction_meta, true );
        return is_array( $reactions ) && isset( $reactions[ get_current_user_id() ] );
    }
endif;

/**
 * Add discussion custom post type CSS body class
 */
add_filter( 'body_class', function( $classes ) {
    if ( is_singular( 'community_discussion' ) || is_post_type_archive( 'community_discussion' ) ) {
        $classes[] = 'community-discussion-page';
    }
    return $classes;
} );

function gamer_central_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidebar', 'gamer-central' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'gamer-central' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title" style="font-size:18px; margin-top:0; margin-bottom:15px; color:#ffffff;">',
            'after_title'   => '</h2>',
        )
    );
}
add_action( 'widgets_init', 'gamer_central_widgets_init' );

function gamer_central_scripts() {
    wp_enqueue_style( 'gamer-central-style', get_stylesheet_uri(), array(), _S_VERSION );
}
add_action( 'wp_enqueue_scripts', 'gamer_central_scripts' );

function gamer_central_seo() {
    global $post;
    $site_name = get_bloginfo( 'name' );
    $description = get_bloginfo( 'description' );
    $sharing_image = get_theme_file_uri( '/assets/logo.png' );
    $fallback_image = get_theme_file_uri( '/screenshot.png' );

    $is_home = is_front_page() && is_home();

    $title = $site_name;
    $desc = $is_home ? $site_name : $description;
    $type = 'website';
    $url = home_url( '/' );
    $img = $fallback_image;
    $img_width = 1200;
    $img_height = 630;

    if ( $is_home ) {
        $desc = esc_html( $description );
    } elseif ( is_singular() && $post ) {
        $title = get_the_title( $post );
        $desc = get_the_excerpt( $post ) ?: $description;
        $type = 'article';
        $url = get_permalink( $post );
        if ( has_post_thumbnail( $post ) ) {
            $img = get_the_post_thumbnail_url( $post, 'large' );
        } else {
            $img = $sharing_image;
        }
        $published = get_the_time( 'c', $post );
        $modified = get_the_modified_time( 'c', $post );
        $author = get_the_author_meta( 'display_name', $post->post_author );
        $categories = wp_get_post_categories( $post->ID );
        $category = $categories ? get_cat_name( $categories[0] ) : '';
        $tags = wp_get_post_tags( $post->ID );
        $tag_list = array();
        foreach ( $tags as $tag ) {
            $tag_list[] = $tag->name;
        }
    }
    ?>
    <meta name="description" content="<?php echo esc_attr( $desc ); ?>">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#090d16">
    <meta http-equiv="Cache-Control" content="public, max-age=300">
    <meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
    <meta property="og:type" content="<?php echo esc_attr( $type ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $url ); ?>">
    <?php if ( ! $is_home ) : ?>
    <meta property="og:image" content="<?php echo esc_url( $img ); ?>">
    <meta property="og:image:width" content="<?php echo esc_attr( $img_width ); ?>">
    <meta property="og:image:height" content="<?php echo esc_attr( $img_height ); ?>">
    <meta property="og:image:alt" content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="<?php echo esc_url( $img ); ?>">
    <meta name="twitter:image:alt" content="<?php echo esc_attr( $title ); ?>">
    <?php else : ?>
    <meta property="og:image" content="<?php echo esc_url( $sharing_image ); ?>">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta property="og:image:alt" content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:image" content="<?php echo esc_url( $sharing_image ); ?>">
    <meta name="twitter:image:alt" content="<?php echo esc_attr( $title ); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
    <meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
    <link rel="canonical" href="<?php echo esc_url( $url ); ?>">
    <?php if ( ! empty( $author ) ) : ?>
    <meta property="article:author" content="<?php echo esc_attr( $author ); ?>">
    <?php endif; ?>
    <?php if ( ! empty( $category ) ) : ?>
    <meta property="article:section" content="<?php echo esc_attr( $category ); ?>">
    <?php endif; ?>
    <?php if ( ! empty( $tag_list ) ) : ?>
    <?php foreach ( $tag_list as $tag ) : ?>
    <meta property="article:tag" content="<?php echo esc_attr( $tag ); ?>">
    <?php endforeach; ?>
    <?php endif; ?>
    <?php if ( ! empty( $published ) ) : ?>
    <meta property="article:published_time" content="<?php echo esc_attr( $published ); ?>">
    <?php endif; ?>
    <?php if ( ! empty( $modified ) ) : ?>
    <meta property="article:modified_time" content="<?php echo esc_attr( $modified ); ?>">
    <?php endif; ?>
    <?php
}
add_action( 'wp_head', 'gamer_central_seo' );

function gamer_central_schema() {
    ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
        "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
        "description": "<?php echo esc_js( get_bloginfo( 'description' ) ); ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "<?php echo esc_url( home_url( '/?s={search_term_string}' ) ); ?>",
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
        "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
        "logo": "<?php echo esc_url( get_theme_file_uri( '/assets/logo.png' ) ); ?>",
        "sameAs": []
    }
    </script>
    <?php
}
add_action( 'wp_head', 'gamer_central_schema' );

function gamer_central_breadcrumbs() {
    $home   = 'Home';
    $before = '<span class="breadcrumb-current" aria-current="page">';
    $after  = '</span>';
    $delimiter = ' &raquo; ';

    if ( ( ! is_home() && ! is_front_page() ) || is_paged() ) {
        echo '<div class="breadcrumb-trail" aria-label="Breadcrumbs"><ul class="breadcrumbs">';

        global $post;
        $homeLink = home_url( '/' );
        echo '<li><a href="' . esc_url( $homeLink ) . '">' . esc_html( $home ) . '</a></li>';

        if ( is_archive() ) {
            echo '<li>' . $before . post_type_archive_title( '', false ) . $after . '</li>';
        } elseif ( is_singular() && ! is_attachment() ) {
            if ( get_post_type() != 'post' ) {
                $post_type = get_post_type_object( get_post_type() );
                if ( $post_type && ! empty( $post_type->rewrite['slug'] ) ) {
                    printf( '<li><a href="%1$s">%2$s</a></li> ' . $delimiter . ' ', $homeLink . '/' . $post_type->rewrite['slug'] . '/', $post_type->labels->singular_name );
                }
            }
            if ( get_post_type() == 'post' ) {
                printf( '<li><a href="%1$s">%2$s</a></li> ' . $delimiter . ' ', get_post_type_archive_link( 'post' ), 'Blog' );
            }
            printf( '<li> ' . $before . '%3$s' . $after . ' </li>', get_permalink(), get_the_title(), get_the_title() );
        } elseif ( is_attachment() ) {
            $parent = get_post( $post->post_parent );
            if ( $parent ) {
                echo '<li><a href="' . esc_url( get_permalink( $parent ) ) . '">' . esc_html( get_the_title( $parent ) ) . '</a></li> ' . $delimiter . ' ';
            }
            printf( '<li> ' . $before . '%s' . $after . ' </li>', get_the_title() );
        } elseif ( is_page() && !$post->post_parent ) {
            printf( '<li> ' . $before . '%s' . $after . ' </li>', get_the_title() );
        } elseif ( is_page() && $post->post_parent ) {
            $parent_id  = $post->post_parent;
            $breadcrumbs = array();
            while ( $parent_id ) {
                $page = get_page( $parent_id );
                if ( ! $page ) {
                    break;
                }
                $breadcrumbs[] = get_the_permalink( $page ) . '||' . get_the_title( $page );
                $parent_id = $page->post_parent;
            }
            $breadcrumbs = array_reverse( $breadcrumbs );
            foreach ( $breadcrumbs as $crumb ) {
                list( $url, $title ) = explode( '||', $crumb, 2 );
                printf( '<li><a href="%s">%s</a></li> ' . $delimiter . ' ', esc_url( $url ), esc_html( $title ) );
            }
            printf( '<li> ' . $before . '%s' . $after . ' </li>', get_the_title() );
        }

        echo '</ul></div>';
    }
}

function gamer_central_cache_control() {
    header( 'Cache-Control: public, max-age=300' );
    header( 'Expires: ' . gmdate( 'D, d M Y H:i:s \G\M\T', time() + 300 ) );
}
add_action( 'wp', 'gamer_central_cache_control' );

/* ============================================================================
   My YouTube Videos (combined into theme)
   Fetches channel videos via YouTube Data API v3, provides [my_youtube_videos]
   shortcode and a dedicated watch page.
   ============================================================================ */

if ( ! function_exists( 'my_yt_format_count' ) ) :
    /**
     * Helper to format large numbers cleanly (e.g. 1250 -> 1.3K)
     */
    function my_yt_format_count( $num ) {
        $num = intval( $num );
        if ( $num >= 1000000 ) {
            return round( $num / 1000000, 1 ) . 'M';
        }
        if ( $num >= 1000 ) {
            return round( $num / 1000, 1 ) . 'K';
        }
    return number_format_i18n( $num );
}

endif;

if ( ! function_exists( 'gc_temp_download_yt_video' ) ) :
    /**
     * Attempt to temp-download a YouTube video via yt-dlp for local playback.
     * Returns the local file path on success, false on failure.
     * Files are cleaned up after 1 hour.
     */
    function gc_temp_download_yt_video( $video_id ) {
        $cache_dir = WP_CONTENT_DIR . '/cache/gamer-central-yt/';
        if ( ! is_dir( $cache_dir ) ) {
            @mkdir( $cache_dir, 0755, true );
            @file_put_contents( $cache_dir . 'index.php', '<?php // Silence is golden.' );
        }

        $cache_file = $cache_dir . $video_id . '.mp4';
        $meta_file  = $cache_dir . $video_id . '.json';

        // Use cached copy if still fresh (under 1 hour)
        if ( file_exists( $cache_file ) && file_exists( $meta_file ) ) {
            $meta = json_decode( file_get_contents( $meta_file ), true );
            if ( $meta && isset( $meta['fetched_at'] ) && ( time() - $meta['fetched_at'] < 3600 ) ) {
                return $cache_file;
            }
        }

        // yt-dlp must be installed on the server; most shared/FTP hosts won't have it.
        $yt_dlp = trim( get_option( 'gc_yt_dlp_path', 'yt-dlp' ) );
        if ( ! function_exists( 'exec' ) || ! @file_exists( $yt_dlp ) && ! @shell_exec( 'which ' . escapeshellcmd( $yt_dlp ) ) ) {
            return false;
        }

        $url = 'https://www.youtube.com/watch?v=' . $video_id;
        $tmp_file = $cache_dir . $video_id . '.%(ext)s';

        $cmd = sprintf(
            '%s -f "bestvideo[ext=mp4]+bestaudio[ext=m4a]/best[ext=mp4]/best" --merge-output-format mp4 -o %s --no-playlist --quiet --no-warnings %s',
            escapeshellcmd( $yt_dlp ),
            escapeshellarg( $tmp_file ),
            escapeshellarg( $url )
        );

        $output = null;
        $return_var = null;
        exec( $cmd . ' 2>&1', $output, $return_var );

        if ( $return_var !== 0 ) {
            return false;
        }

        // Find the downloaded file
        $downloaded = glob( $cache_dir . $video_id . '.*' );
        $mp4 = null;
        foreach ( $downloaded as $f ) {
            if ( pathinfo( $f, PATHINFO_EXTENSION ) === 'mp4' ) {
                $mp4 = $f;
                break;
            }
        }

        if ( ! $mp4 || ! file_exists( $mp4 ) ) {
            return false;
        }

        // Rename to predictable name
        @rename( $mp4, $cache_file );

        // Remove any leftover temp parts
        foreach ( $downloaded as $f ) {
            if ( $f !== $cache_file ) {
                @unlink( $f );
            }
        }

        @file_put_contents( $meta_file, json_encode( array( 'fetched_at' => time(), 'video_id' => $video_id ) ) );

        return $cache_file;
    }
endif;

if ( ! function_exists( 'gc_cleanup_temp_downloads' ) ) :
    /**
     * Delete temp downloads older than 1 hour.
     */
    function gc_cleanup_temp_downloads() {
        $cache_dir = WP_CONTENT_DIR . '/cache/gamer-central-yt/';
        if ( ! is_dir( $cache_dir ) ) {
            return;
        }
        $files = glob( $cache_dir . '*' );
        foreach ( $files as $file ) {
            if ( is_file( $file ) && ( time() - filemtime( $file ) > 3600 ) ) {
                @unlink( $file );
            }
        }
    }
endif;

add_action( 'shutdown', 'gc_cleanup_temp_downloads' );

if ( ! function_exists( 'my_yt_fetch_all_videos_api' ) ) :
    /**
     * Fetch all videos + statistics (views, likes, comments) via YouTube Data API v3
     */
    function my_yt_fetch_all_videos_api( $channel_id ) {
        $api_key = trim( get_option( 'my_yt_api_key', '' ) );
        if ( empty( $api_key ) ) {
            return new WP_Error( 'missing_key', 'Please enter and save your YouTube Data API v3 Key first.' );
        }

        $exclude_live = get_option( 'my_yt_exclude_live', '1' );
        $prefix       = ( '1' === $exclude_live ) ? 'UULF' : 'UU';
        $playlist_id  = $prefix . substr( $channel_id, 2 );

        $videos     = array();
        $page_token = '';

        do {
            $url = add_query_arg( array(
                'part'       => 'snippet',
                'playlistId' => $playlist_id,
                'maxResults' => 50,
                'pageToken'  => $page_token,
                'key'        => $api_key,
            ), 'https://www.googleapis.com/youtube/v3/playlistItems' );

            $response = wp_remote_get( $url, array( 'timeout' => 15 ) );
            if ( is_wp_error( $response ) ) {
                return $response;
            }

            $body = json_decode( wp_remote_retrieve_body( $response ), true );
            if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
                $err_msg = isset( $body['error']['message'] ) ? $body['error']['message'] : 'YouTube API error.';
                return new WP_Error( 'api_error', $err_msg );
            }

            if ( ! empty( $body['items'] ) ) {
                foreach ( $body['items'] as $item ) {
                    $snippet  = $item['snippet'];
                    $video_id = isset( $snippet['resourceId']['videoId'] ) ? $snippet['resourceId']['videoId'] : '';

                    if ( empty( $video_id ) || 'Private video' === $snippet['title'] || 'Deleted video' === $snippet['title'] ) {
                        continue;
                    }

                    $videos[ $video_id ] = array(
                        'id'        => $video_id,
                        'title'     => $snippet['title'],
                        'published' => date_i18n( get_option( 'date_format' ), strtotime( $snippet['publishedAt'] ) ),
                        'views'     => 0,
                        'likes'     => 0,
                        'comments'  => 0,
                    );
                }
            }

            $page_token = isset( $body['nextPageToken'] ) ? $body['nextPageToken'] : '';
        } while ( ! empty( $page_token ) );

        $video_ids = array_keys( $videos );
        $chunks    = array_chunk( $video_ids, 50 );

        foreach ( $chunks as $chunk ) {
            $stats_url = add_query_arg( array(
                'part' => 'statistics',
                'id'   => implode( ',', $chunk ),
                'key'  => $api_key,
            ), 'https://www.googleapis.com/youtube/v3/videos' );

            $stats_response = wp_remote_get( $stats_url, array( 'timeout' => 15 ) );
            if ( ! is_wp_error( $stats_response ) && 200 === wp_remote_retrieve_response_code( $stats_response ) ) {
                $stats_body = json_decode( wp_remote_retrieve_body( $stats_response ), true );
                if ( ! empty( $stats_body['items'] ) ) {
                    foreach ( $stats_body['items'] as $stat_item ) {
                        $vid_id = $stat_item['id'];
                        $stats  = isset( $stat_item['statistics'] ) ? $stat_item['statistics'] : array();
                        if ( isset( $videos[ $vid_id ] ) ) {
                            $videos[ $vid_id ]['views']    = isset( $stats['viewCount'] ) ? intval( $stats['viewCount'] ) : 0;
                            $videos[ $vid_id ]['likes']    = isset( $stats['likeCount'] ) ? intval( $stats['likeCount'] ) : 0;
                            $videos[ $vid_id ]['comments'] = isset( $stats['commentCount'] ) ? intval( $stats['commentCount'] ) : 0;
                        }
                    }
                }
            }
        }

        $videos     = array_values( $videos );
        $option_key = 'my_yt_saved_videos_' . md5( $channel_id );
        update_option( $option_key, $videos, false );

        return $videos;
    }
endif;

if ( ! function_exists( 'my_yt_channel_videos_shortcode' ) ):
    /**
     * Shortcode output: [my_youtube_videos]
     */
    function my_yt_channel_videos_shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'channel_id' => 'UCdg6l1t3cU2-DAjmxTitw8A',
            'count'      => 4,
            'columns'    => 3,
        ), $atts, 'my_youtube_videos' );

        $channel_id = sanitize_text_field( $atts['channel_id'] );
        $count      = intval( $atts['count'] );
        $columns    = max( 1, min( 4, intval( $atts['columns'] ) ) );

        $option_key = 'my_yt_saved_videos_' . md5( $channel_id );
        $videos     = get_option( $option_key, array() );

        if ( empty( $videos ) ) {
            return '<p>No videos synced yet. Go to Settings &rarr; My YouTube Videos in WordPress to fetch your videos.</p>';
        }

        if ( $count > 0 ) {
            $videos = array_slice( $videos, 0, $count );
        }

        ob_start();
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
        return ob_get_clean();
    }
    add_shortcode( 'my_youtube_videos', 'my_yt_channel_videos_shortcode' );
endif;

/**
 * Background Auto-Sync Schedule (Every 6 Hours)
 */
add_filter( 'cron_schedules', function( $schedules ) {
    $schedules['my_yt_six_hours'] = array(
        'interval' => 6 * HOUR_IN_SECONDS,
        'display'  => 'Every 6 Hours',
    );
    return $schedules;
} );

add_action( 'my_yt_auto_sync_event', function() {
    if ( '1' === get_option( 'my_yt_auto_sync', '1' ) ) {
        my_yt_fetch_all_videos_api( 'UCdg6l1t3cU2-DAjmxTitw8A' );
    }
} );

function my_yt_manage_cron_schedule() {
    $enabled   = ( '1' === get_option( 'my_yt_auto_sync', '1' ) );
    $timestamp = wp_next_scheduled( 'my_yt_auto_sync_event' );

    if ( $enabled && ! $timestamp ) {
        wp_schedule_event( time(), 'my_yt_six_hours', 'my_yt_auto_sync_event' );
    } elseif ( ! $enabled && $timestamp ) {
        wp_unschedule_event( $timestamp, 'my_yt_auto_sync_event' );
    }
}
add_action( 'init', 'my_yt_manage_cron_schedule' );

register_deactivation_hook( __FILE__, function() {
    $timestamp = wp_next_scheduled( 'my_yt_auto_sync_event' );
    if ( $timestamp ) {
        wp_unschedule_event( $timestamp, 'my_yt_auto_sync_event' );
    }
} );

/**
 * Dedicated video watch page: /my-youtube-videos/watch/{video-id}/
 */
add_action( 'init', 'my_yt_add_rewrite_rules' );
function my_yt_add_rewrite_rules() {
    add_rewrite_rule( '^watch/([^/]+)/?$', 'index.php?my_yt_watch=$matches[1]', 'top' );
    add_rewrite_rule( '^account/?$', 'index.php?pagename=account', 'top' );
    add_rewrite_rule( '^login/?$', 'index.php?pagename=login', 'top' );
    add_rewrite_tag( '%my_yt_watch%', '([^&]+)' );
}

register_activation_hook( __FILE__, 'my_yt_flush_rewrite_rules' );
function my_yt_flush_rewrite_rules() {
    my_yt_add_rewrite_rules();
    flush_rewrite_rules();
}

add_filter( 'template_include', 'my_yt_watch_template' );
add_filter( 'template_include', 'gamer_central_account_template' );
function gamer_central_account_template( $template ) {
    $is_account_page = is_page_template( 'account.php' )
        || ( is_page( 'account' ) && ! get_query_var( 'my_yt_watch' ) )
        || ( get_query_var( 'pagename' ) === 'account' && ! get_query_var( 'my_yt_watch' ) );
    if ( $is_account_page ) {
        $account = locate_template( 'account.php' );
        if ( $account ) {
            return $account;
        }
    }
    return $template;
}
add_filter( 'template_include', 'gamer_central_login_template' );
function gamer_central_login_template( $template ) {
    $is_login_page = is_page_template( 'login.php' )
        || ( is_page( 'login' ) && ! get_query_var( 'my_yt_watch' ) )
        || ( get_query_var( 'pagename' ) === 'login' && ! get_query_var( 'my_yt_watch' ) );
    if ( $is_login_page ) {
        $login = locate_template( 'login.php' );
        if ( $login ) {
            return $login;
        }
    }
    return $template;
}
function my_yt_watch_template( $template ) {
    $video_id = get_query_var( 'my_yt_watch' );
    if ( empty( $video_id ) ) {
        return $template;
    }

    $api_key   = trim( get_option( 'my_yt_api_key', '' ) );
    $option_key = 'my_yt_saved_videos_' . md5( 'UCdg6l1t3cU2-DAjmxTitw8A' );
    $videos     = get_option( $option_key, array() );
    $video      = null;
    foreach ( $videos as $v ) {
        if ( isset( $v['id'] ) && $v['id'] === $video_id ) {
            $video = $v;
            break;
        }
    }

    if ( ! $video ) {
        return $template;
    }

    $comments   = array();
    $comment_err = '';
    if ( ! empty( $api_key ) ) {
        $c_url = add_query_arg( array(
            'part'      => 'snippet,replies',
            'videoId'   => $video_id,
            'maxResults'=> 100,
            'order'     => 'time',
            'key'       => $api_key,
        ), 'https://www.googleapis.com/youtube/v3/commentThreads' );

        $c_response = wp_remote_get( $c_url, array( 'timeout' => 15 ) );
        if ( ! is_wp_error( $c_response ) && 200 === wp_remote_retrieve_response_code( $c_response ) ) {
            $c_body = json_decode( wp_remote_retrieve_body( $c_response ), true );
            if ( ! empty( $c_body['items'] ) ) {
                foreach ( $c_body['items'] as $item ) {
                    $top    = $item['snippet']['topLevelComment']['snippet'];
                    $replies = array();
                    if ( ! empty( $item['replies']['comments'] ) ) {
                        foreach ( $item['replies']['comments'] as $r ) {
                            $rs = $r['snippet'];
                            $replies[] = array(
                                'author'      => $rs['authorDisplayName'] ?? '',
                                'author_image'=> $rs['authorProfileImageUrl'] ?? '',
                                'text'        => $rs['textDisplay'] ?? '',
                                'likes'       => isset( $rs['likeCount'] ) ? intval( $rs['likeCount'] ) : 0,
                                'date'        => $rs['publishedAt'] ?? '',
                            );
                        }
                    }
                    $comments[] = array(
                        'author'     => $top['authorDisplayName'] ?? '',
                        'author_image'=> $top['authorProfileImageUrl'] ?? '',
                        'text'       => $top['textDisplay'] ?? '',
                        'likes'      => isset( $top['likeCount'] ) ? intval( $top['likeCount'] ) : 0,
                        'date'       => $top['publishedAt'] ?? '',
                        'replies'    => $replies,
                    );
                }
            }
        } else {
            $comment_err = 'Unable to load YouTube comments.';
        }
    } else {
        $comment_err = 'YouTube API key not configured. Comments unavailable.';
    }

    wp_enqueue_style( 'gamer-central-style', get_stylesheet_uri(), array(), _S_VERSION );

    ob_start();
    ?>
    <!doctype html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
        <title><?php echo esc_html( $video['title'] ); ?> — Gamer Central</title>
    </head>
    <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="video-watch-page">
        <a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="video-back">&larr; Back to Videos</a>
        <article class="video-watch-card">
            <div class="video-player-wrap">
                <?php
                $local_video = gc_temp_download_yt_video( $video['id'] );
                if ( $local_video ) :
                    ?>
                    <video
                        class="video-local"
                        src="<?php echo esc_url( content_url( 'cache/gamer-central-yt/' . $video['id'] . '.mp4' ) ); ?>"
                        controls
                        playsinline
                        preload="metadata"
                        poster="https://i.ytimg.com/vi/<?php echo esc_attr( $video['id'] ); ?>/hqdefault.jpg"
                        style="width:100%;height:100%;border:0;border-radius:0;display:block;background:#000;">
                    </video>
                <?php else : ?>
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $video['id'] ); ?>?rel=0&amp;modestbranding=1&amp;showinfo=0&amp;autoplay=1&amp;muted=1"
                        title="<?php echo esc_attr( $video['title'] ); ?>"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"
                        style="width:100%;height:100%;border:0;border-radius:0;display:block;">
                    </iframe>
                <?php endif; ?>
            </div>
            <h1 class="video-watch-title"><?php echo esc_html( $video['title'] ); ?></h1>
            <div class="video-watch-stats">
                <span class="video-stat" title="Views"><svg class="stat-icon stat-views" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="1" stroke="currentColor" stroke-width="2.5"/><path d="M2 12c0 4 4 8 8 8s8-4 8-8-4-8-8-8-8 4-8 8Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php echo esc_html( my_yt_format_count( $video['views'] ?? 0 ) ); ?></span>
                <span class="video-stat" title="Likes"><svg class="stat-icon stat-likes" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3.05.99-3.59 2.36a1 1 0 0 1-1.62 0C11.55 3.99 10.26 3 8.5 3a5.5 5.5 0 0 0-5.5 5.5c0 2.29 1.51 4.04 3 5.5l3 3v1.5h4l3-3Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php echo esc_html( my_yt_format_count( $video['likes'] ?? 0 ) ); ?></span>
                <span class="video-stat" title="Comments"><svg class="stat-icon stat-comments" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="1" cy="1" r="1" fill="currentColor"/></svg> <?php echo esc_html( my_yt_format_count( count( $comments ) ) ); ?></span>
            </div>
            <div class="video-watch-date"><?php echo esc_html( $video['published'] ); ?></div>
            <div class="video-watch-actions">
                <a href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video['id'] ); ?>" target="_blank" rel="noopener noreferrer" class="video-btn video-btn-primary">Watch on YouTube</a>
                <a href="<?php echo esc_url( home_url( '/videos/' ) ); ?>" class="video-btn video-btn-secondary">Back to Videos</a>
            </div>

            <?php if ( $comment_err ): ?>
                <div class="video-comment-error"><?php echo esc_html( $comment_err ); ?></div>
            <?php endif; ?>

            <div class="video-comments" id="video-comments">
                <h3 class="video-comments-title">Comments <span class="video-comments-count">(<?php echo esc_html( count( $comments ) ); ?>)</span></h3>
                <?php if ( empty( $comments ) ): ?>
                    <p class="video-no-comments">No comments yet.</p>
                <?php else: ?>
                    <?php foreach ( $comments as $c ): ?>
                        <div class="video-comment">
                            <img src="<?php echo esc_url( $c['author_image'] ?: 'https://secure.gravatar.com/avatar/?d=mp' ); ?>" alt="" class="video-comment-avatar" />
                            <div class="video-comment-body">
                                <div class="video-comment-header">
                                    <span class="video-comment-author"><?php echo esc_html( $c['author'] ); ?></span>
                                    <span class="video-comment-date"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $c['date'] ) ) ); ?></span>
                                    <?php if ( ! empty( $c['replies'] ) ): ?>
                                        <span class="video-comment-replies"><?php echo esc_html( count( $c['replies'] ) ); ?> replies</span>
                                    <?php endif; ?>
                                </div>
                                <div class="video-comment-text"><?php echo esc_html( $c['text'] ); ?></div>
                                <div class="video-comment-likes"><svg class="stat-icon stat-likes" width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3.05.99-3.59 2.36a1 1 0 0 1-1.62 0C11.55 3.99 10.26 3 8.5 3a5.5 5.5 0 0 0-5.5 5.5c0 2.29 1.51 4.04 3 5.5l3 3v1.5h4l3-3Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php echo esc_html( my_yt_format_count( $c['likes'] ?? 0 ) ); ?></div>
                            </div>
                        </div>
                        <?php if ( ! empty( $c['replies'] ) ): ?>
                            <div class="video-comment-replies-wrap">
                                <?php foreach ( $c['replies'] as $r ): ?>
                                    <div class="video-comment video-comment-reply" style="margin-top:8px;padding:10px 0 0 58px;border-left:1px solid var(--gamer-border);background:rgba(255,255,255,0.03);border-radius:var(--gamer-radius);">
                                        <img src="<?php echo esc_url( $r['author_image'] ?: 'https://secure.gravatar.com/avatar/?d=mp' ); ?>" alt="" class="video-comment-avatar" style="width:36px;height:36px;" />
                                        <div class="video-comment-body" style="margin-left:8px;">
                                            <div class="video-comment-header" style="margin-bottom:4px;">
                                                <span class="video-comment-author" style="font-size:13px;"><?php echo esc_html( $r['author'] ); ?></span>
                                                <span class="video-comment-date" style="font-size:11px;"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r['date'] ) ) ); ?></span>
                                            </div>
                                            <div class="video-comment-text" style="font-size:13px;"><?php echo esc_html( $r['text'] ); ?></div>
                                            <div class="video-comment-likes" style="font-size:11px;"><svg class="stat-icon stat-likes" width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3.05.99-3.59 2.36a1 1 0 0 1-1.62 0C11.55 3.99 10.26 3 8.5 3a5.5 5.5 0 0 0-5.5 5.5c0 2.29 1.51 4.04 3 5.5l3 3v1.5h4l3-3Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php echo esc_html( my_yt_format_count( $r['likes'] ?? 0 ) ); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </article>
    </div>
    <?php wp_footer(); ?>
    </body>
    </html>
    <?php
    echo ob_get_clean();
    exit;
}

/**
 * Add Settings Page under Settings -> My YouTube Videos
 */
add_action( 'admin_menu', function() {
    add_options_page(
        'My YouTube Videos Settings',
        'My YouTube Videos',
        'manage_options',
        'my-yt-videos-settings',
        'my_yt_render_settings_page'
    );
} );

add_action( 'admin_init', function() {
    register_setting( 'my_yt_settings_group', 'my_yt_api_key', 'sanitize_text_field' );
    register_setting( 'my_yt_settings_group', 'my_yt_exclude_live', 'sanitize_text_field' );
    register_setting( 'my_yt_settings_group', 'my_yt_auto_sync', 'sanitize_text_field' );
    register_setting( 'my_yt_settings_group', 'gc_videos_page', 'absint' );
    register_setting( 'my_yt_settings_group', 'gc_home_videos_count', 'absint' );
    register_setting( 'my_yt_settings_group', 'gc_home_videos_columns', 'absint' );
    register_setting( 'my_yt_settings_group', 'gc_yt_dlp_path', 'sanitize_text_field' );
} );

function my_yt_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $channel_id = 'UCdg6l1t3cU2-DAjmxTitw8A';
    $message    = '';

    if ( isset( $_POST['my_yt_sync_now'] ) && check_admin_referer( 'my_yt_sync_action' ) ) {
        $result = my_yt_fetch_all_videos_api( $channel_id );
        if ( is_wp_error( $result ) ) {
            $message = '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
        } else {
            $message = '<div class="notice notice-success"><p>Success! Saved ' . count( $result ) . ' videos with updated views, likes, and comments.</p></div>';
        }
    }

    $saved_videos = get_option( 'my_yt_saved_videos_' . md5( $channel_id ), array() );
    $exclude_live = get_option( 'my_yt_exclude_live', '1' );
    $auto_sync    = get_option( 'my_yt_auto_sync', '1' );
    ?>
    <div class="wrap">
        <h1>My YouTube Channel Videos</h1>
        <?php echo $message; ?>

        <form method="post" action="options.php">
            <?php settings_fields( 'my_yt_settings_group' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="my_yt_api_key">YouTube Data API v3 Key</label></th>
                    <td>
                        <input type="text" id="my_yt_api_key" name="my_yt_api_key" value="<?php echo esc_attr( get_option( 'my_yt_api_key', '' ) ); ?>" class="regular-text" placeholder="AIzaSy..." />
                    </td>
                </tr>
                <tr>
                    <th scope="row">Exclude Live Streams</th>
                    <td>
                        <label>
                            <input type="checkbox" name="my_yt_exclude_live" value="1" <?php checked( '1', $exclude_live ); ?> />
                            Only show regular uploaded videos (hide past and upcoming live streams)
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Auto-Fetch New Videos</th>
                    <td>
                        <label>
                            <input type="checkbox" name="my_yt_auto_sync" value="1" <?php checked( '1', $auto_sync ); ?> />
                            Automatically check for new videos and update view/like/comment counts every 6 hours
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gc_videos_page">Videos Page</label></th>
                    <td>
                        <select name="gc_videos_page" id="gc_videos_page" class="regular-text">
                            <option value="0"><?php esc_html_e( 'None (use /videos/)', 'gamer-central' ); ?></option>
                            <?php
                            $pages = get_pages( array( 'sort_column' => 'post_title', 'sort_order' => 'ASC' ) );
                            $selected_page = (int) get_option( 'gc_videos_page', 0 );
                            foreach ( $pages as $page ) :
                                ?>
                                <option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( $selected_page, $page->ID ); ?>>
                                    <?php echo esc_html( $page->post_title ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Choose which page displays your video archive.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gc_home_videos_count">Home Page Videos</label></th>
                    <td>
                        <input type="number" name="gc_home_videos_count" id="gc_home_videos_count" value="<?php echo esc_attr( (int) get_option( 'gc_home_videos_count', 0 ) ); ?>" min="0" size="5" />
                        <p class="description">Number of videos to show on the home page (0 to hide).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gc_home_videos_columns">Home Page Columns</label></th>
                    <td>
                        <select name="gc_home_videos_columns" id="gc_home_videos_columns">
                            <option value="2" <?php selected( (int) get_option( 'gc_home_videos_columns', 3 ), 2 ); ?>>2 columns</option>
                            <option value="3" <?php selected( (int) get_option( 'gc_home_videos_columns', 3 ), 3 ); ?>>3 columns</option>
                            <option value="4" <?php selected( (int) get_option( 'gc_home_videos_columns', 3 ), 4 ); ?>>4 columns</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gc_home_videos_page">Show Videos On Page</label></th>
                    <td>
                        <select name="gc_home_videos_page" id="gc_home_videos_page" class="regular-text">
                            <option value="0" <?php selected( (int) get_option( 'gc_home_videos_page', 0 ), 0 ); ?>>Front page / Home</option>
                            <?php
                            $pages = get_pages( array( 'sort_column' => 'post_title', 'sort_order' => 'ASC' ) );
                            foreach ( $pages as $page ) :
                                ?>
                                <option value="<?php echo esc_attr( $page->ID ); ?>" <?php selected( (int) get_option( 'gc_home_videos_page', 0 ), $page->ID ); ?>>
                                    <?php echo esc_html( $page->post_title ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">Choose which page displays the videos section. Select Front page to show on home.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="gc_yt_dlp_path">yt-dlp Path</label></th>
                    <td>
                        <input type="text" name="gc_yt_dlp_path" id="gc_yt_dlp_path" value="<?php echo esc_attr( get_option( 'gc_yt_dlp_path', 'yt-dlp' ) ); ?>" class="regular-text" placeholder="yt-dlp" />
                        <p class="description">Full path to the yt-dlp binary on your server (e.g. /usr/local/bin/yt-dlp). Leave as 'yt-dlp' if it is in your system PATH. Required for temp video downloads.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Save Settings' ); ?>
        </form>

        <hr />
        <h2>Sync Videos (Currently Stored: <?php echo count( $saved_videos ); ?>)</h2>
        <p>Click below to immediately pull new videos and refresh stats.</p>
        <form method="post">
            <?php wp_nonce_field( 'my_yt_sync_action' ); ?>
            <input type="submit" name="my_yt_sync_now" class="button button-primary" value="Fetch All Videos Now" />
        </form>
    </div>
    <?php
}
