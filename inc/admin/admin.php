<?php
defined( 'ABSPATH' ) || exit;

class Blogfy_Admin {
    public function __construct() {
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_styles' ) );
        add_action( 'admin_menu', array( $this, 'blogfy_admin_page' ) );
    }

    public function admin_styles( $hook ) {
        if ( 'toplevel_page_blogfy-admin' !== $hook ) {
            return;
        }

        $fonts = wptt_get_webfont_url( 'https://fonts.googleapis.com/css2?family=Geist:wght@600;700&family=Inter:wght@400;500;600&display=swap' );
        wp_enqueue_style( 'blogfy-admin-fonts', $fonts, array(), BLOGFY_VERSION );
        wp_enqueue_style( 'blogfy-admin', BLOGFY_URI . 'assets/css/admin.css', array( 'blogfy-admin-fonts', 'blogfy-admin-base' ), filemtime( BLOGFY_DIR . 'assets/css/admin.css' ) );
    }

    public function blogfy_admin_page() {
        add_menu_page(
            __( 'Blogfy by WPFlexify', 'blogfy' ),
            __( 'Blogfy', 'blogfy' ),
            'manage_options',
            'blogfy-admin',
            array( $this, 'blogfy_admin_page_content' ),
            'dashicons-layout',
            20
        );
    }

    private function feature_groups() {
        return array(
            __( 'Flexify Blocks Free', 'blogfy' ) => array(
                __( 'Build responsive columns with containers, headings, images, buttons, and icons.', 'blogfy' ),
                __( 'Display post titles, featured images, and author details dynamically.', 'blogfy' ),
                __( 'Filter posts by category or author with Advanced Query Loop and add Load More or infinite scrolling.', 'blogfy' ),
                __( 'Create sliders, carousels, and scrolling announcements directly in the editor.', 'blogfy' ),
            ),
            __( 'Flexify Blocks Pro', 'blogfy' ) => array(
                __( 'Image Hotspot adds clickable markers that reveal details, links, or WooCommerce product cards.', 'blogfy' ),
                __( 'Mega Menu turns blocks into dropdown panels with a separate mobile navigation overlay.', 'blogfy' ),
                __( 'Advanced Marquee lets you set speed, direction, and spacing for each track and add playback controls.', 'blogfy' ),
            ),
        );
    }

    public function blogfy_admin_page_content() {
        $tabs = array(
            'welcome'       => __( 'Welcome', 'blogfy' ),
            'starter-sites' => __( 'Templates', 'blogfy' ),
            'plugins'       => __( 'Plugins', 'blogfy' ),
        );
        $tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'welcome';
        if ( ! isset( $tabs[ $tab ] ) ) {
            $tab = 'welcome';
        }
        $page = admin_url( 'admin.php?page=blogfy-admin' );
        ?>
        <div class="blogfy-admin">
            <header class="blogfy-header">
                <strong>Blogfy</strong>
                <span class="blogfy-version"><?php esc_html_e( 'by WPFlexify', 'blogfy' ); ?></span>
                <nav aria-label="<?php esc_attr_e( 'Blogfy', 'blogfy' ); ?>">
                    <?php foreach ( $tabs as $key => $label ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'tab', $key, $page ) ); ?>" <?php echo $tab === $key ? 'aria-current="page"' : ''; ?>>
                            <?php echo esc_html( $label ); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <a class="blogfy-button" href="<?php echo esc_url( add_query_arg( 'tab', 'plugins', $page ) . '#flexify-features' ); ?>">
                    <?php esc_html_e( 'Compare Free & Pro blocks', 'blogfy' ); ?>
                    <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
                </a>
            </header>
            <?php if ( 'welcome' === $tab ) : ?>
                <section class="blogfy-hero">
                    <div>
                        <h1><?php esc_html_e( 'Welcome to Blogfy', 'blogfy' ); ?></h1>
                        <p><?php esc_html_e( 'Customize your homepage, navigation, and post templates in the Site Editor, or start a page with a Templora pattern.', 'blogfy' ); ?></p>
                        <div class="blogfy-actions">
                            <?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
                                <a class="blogfy-button" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>">
                                    <?php esc_html_e( 'Open Site Editor', 'blogfy' ); ?>
                                </a>
                            <?php endif; ?>
                            <a class="blogfy-button blogfy-outline" href="<?php echo esc_url( add_query_arg( 'tab', 'starter-sites', $page ) ); ?>">
                                <?php esc_html_e( 'Explore Templora', 'blogfy' ); ?>
                            </a>
                        </div>
                    </div>
                    <div class="blogfy-preview">
                        <img src="<?php echo esc_url( BLOGFY_URI . 'screenshot.jpg' ); ?>" alt="">
                    </div>
                </section>
                <?php $this->flexify_card(); ?>
                <div class="blogfy-grid">
                    <?php
                    $resources = array(
                        array( 'admin-plugins', __( 'Flexify Blocks on WordPress.org', 'blogfy' ), 'https://wordpress.org/plugins/flexify-blocks/' ),
                        array( 'format-chat', __( 'Blogfy support', 'blogfy' ), 'https://wordpress.org/support/theme/blogfy/' ),
                        array( 'star-empty', __( 'Review Blogfy', 'blogfy' ), 'https://wordpress.org/support/theme/blogfy/reviews/#new-post' ),
                    );
                    foreach ( $resources as list( $icon, $label, $url ) ) : ?>
                        <a class="blogfy-resource" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
                            <span class="dashicons dashicons-<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span>
                            <?php echo esc_html( $label ); ?>
                            <span class="dashicons dashicons-external" aria-hidden="true"></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php elseif ( 'plugins' === $tab ) : ?>
                <h1><?php esc_html_e( 'Plugins', 'blogfy' ); ?></h1>
                <?php $this->flexify_card(); ?>
                <div class="blogfy-features" id="flexify-features">
                    <?php foreach ( $this->feature_groups() as $title => $features ) : ?>
                        <section>
                            <h2><?php echo esc_html( $title ); ?></h2>
                            <ul>
                                <?php foreach ( $features as $feature ) : ?>
                                    <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php echo esc_html( $feature ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endforeach; ?>
                </div>
                <p><?php esc_html_e( 'Flexify Blocks Pro is a paid add-on. Keep Flexify Blocks Free active to use the Pro blocks.', 'blogfy' ); ?></p>
                <?php
                $pro_url = apply_filters( 'blogfy_flexify_blocks_pro_url', defined( 'FLBL_PRO_URL' ) ? FLBL_PRO_URL : '' );
                if ( wp_http_validate_url( $pro_url ) && ! is_plugin_active( 'flexify-blocks-pro/flexify-blocks-pro.php' ) ) : ?>
                    <a class="blogfy-button" href="<?php echo esc_url( $pro_url ); ?>"><?php esc_html_e( 'Get Flexify Blocks Pro', 'blogfy' ); ?></a>
                <?php endif; ?>
            <?php else : ?>
                <h1><?php esc_html_e( 'Templora', 'blogfy' ); ?></h1>
                <p><?php esc_html_e( 'Use WPFlexify’s Templora Template Library to insert ready-made pages and patterns in the WordPress block editor.', 'blogfy' ); ?></p>
                <div class="blogfy-actions">
                    <?php $this->plugin_action( 'templora' ); ?>
                    <a href="https://wordpress.org/plugins/templora/"><?php esc_html_e( 'View Templora on WordPress.org', 'blogfy' ); ?></a>
                </div>
                <?php if ( is_plugin_active( 'templora/templora.php' ) ) : ?>
                    <p><?php esc_html_e( 'Open a page, select Templora Template Library in the editor toolbar, and choose a layout to insert.', 'blogfy' ); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php
    }

    private function flexify_card() {
        ?>
        <section class="blogfy-highlight">
            <span class="dashicons dashicons-block-default" aria-hidden="true"></span>
            <div>
                <h2><?php esc_html_e( 'Flexify Blocks Free', 'blogfy' ); ?></h2>
                <p><?php esc_html_e( 'Add responsive layouts, dynamic post content, and carousels to Blogfy with WPFlexify’s free plugin from WordPress.org.', 'blogfy' ); ?></p>
            </div>
            <?php $this->plugin_action( 'flexify-blocks' ); ?>
        </section>
        <?php
    }

    private function plugin_action( $slug ) {
        $file = $slug . '/' . $slug . '.php';
        $flexify = 'flexify-blocks' === $slug;

        if ( is_plugin_active( $file ) ) {
            if ( ! $flexify && ! current_user_can( 'edit_pages' ) ) {
                esc_html_e( 'Templora is active', 'blogfy' );
                return;
            }
            $url = admin_url( $flexify ? 'admin.php?page=flexify-blocks&tab=blocks' : 'post-new.php?post_type=page' );
            $label = $flexify ? __( 'Manage Flexify Blocks', 'blogfy' ) : __( 'Create a page', 'blogfy' );
        } elseif ( isset( get_plugins()[ $file ] ) ) {
            if ( ! current_user_can( 'activate_plugin', $file ) ) {
                esc_html_e( 'Ask a site administrator to activate this plugin.', 'blogfy' );
                return;
            }
            $url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
            $label = $flexify ? __( 'Activate Flexify Blocks Free', 'blogfy' ) : __( 'Activate Templora', 'blogfy' );
        } elseif ( current_user_can( 'install_plugins' ) ) {
            $url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
            $label = $flexify ? __( 'Install Flexify Blocks Free', 'blogfy' ) : __( 'Install Templora', 'blogfy' );
        } else {
            esc_html_e( 'Ask a site administrator to install this plugin.', 'blogfy' );
            return;
        }
        ?>
        <a class="blogfy-button" href="<?php echo esc_url( $url ); ?>">
            <?php echo esc_html( $label ); ?>
            <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
        </a>
        <?php
    }
}

new Blogfy_Admin();
