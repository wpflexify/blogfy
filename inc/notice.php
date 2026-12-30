<?php
defined( 'ABSPATH' ) || exit;

function blogfy_setup_styles( $hook ) {
    if ( in_array( $hook, array( 'index.php', 'themes.php', 'toplevel_page_blogfy-admin' ), true ) ) {
        wp_enqueue_style( 'blogfy-admin-base', BLOGFY_URI . 'assets/css/notice.css', array(), filemtime( BLOGFY_DIR . 'assets/css/notice.css' ) );
    }
}
add_action( 'admin_enqueue_scripts', 'blogfy_setup_styles' );

function blogfy_setup_notice() {
    $screen = get_current_screen();
    if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) || ! current_user_can( 'manage_options' ) ) {
        return;
    }
    if ( get_option( 'dismissed-blogfy-notice-option' ) || is_plugin_active( 'templora/templora.php' ) ) {
        return;
    }
    ?>
    <div class="blogfy-notice">
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="blogfy_dismiss_notice">
            <?php wp_nonce_field( 'blogfy_dismiss_notice' ); ?>
            <button type="submit" class="notice-dismiss">
                <span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'blogfy' ); ?></span>
            </button>
        </form>
        <div class="blogfy-notice-inner">
            <div class="blogfy-content">
                <h2 class="blogfy-title"><?php esc_html_e( 'Welcome to Blogfy by WPFlexify', 'blogfy' ); ?></h2>
                <p><?php esc_html_e( 'Start with a page or pattern from Templora, then customize your layout with Flexify Blocks Free.', 'blogfy' ); ?></p>
                <div class="blogfy-notice-btn">
                    <a class="btn" href="<?php echo esc_url( admin_url( 'admin.php?page=blogfy-admin' ) ); ?>"><?php esc_html_e( 'Set up Blogfy', 'blogfy' ); ?></a>
                    <a class="btn" href="<?php echo esc_url( admin_url( 'admin.php?page=blogfy-admin&tab=starter-sites' ) ); ?>"><?php esc_html_e( 'Explore Templora', 'blogfy' ); ?></a>
                </div>
            </div>
            <div class="blogfy-preview">
                <img src="<?php echo esc_url( BLOGFY_URI . 'screenshot.jpg' ); ?>" alt="">
            </div>
        </div>
    </div>
    <?php
}
add_action( 'admin_notices', 'blogfy_setup_notice' );

function blogfy_dismiss_notice() {
    check_admin_referer( 'blogfy_dismiss_notice' );
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You cannot dismiss this notice.', 'blogfy' ) );
    }
    update_option( 'dismissed-blogfy-notice-option', true );
    wp_safe_redirect( wp_get_referer() ?: admin_url() );
    exit;
}
add_action( 'admin_post_blogfy_dismiss_notice', 'blogfy_dismiss_notice' );
