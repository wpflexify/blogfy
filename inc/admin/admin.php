<?php
defined( 'ABSPATH' ) || exit;

class Blogfy_Admin {
    public function __construct() {
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_styles' ) );
        add_action( 'admin_menu', array( $this, 'blogfy_admin_page' ) );
    }

    private function logo_url() {
        $path = 'assets/images/site-logo.png';
        return add_query_arg( 'ver', filemtime( BLOGFY_DIR . $path ), BLOGFY_URI . $path );
    }

    public function admin_styles( $hook ) {
        // Use the menu's current color for every WordPress admin color scheme.
        $logo = esc_url( $this->logo_url() );
        wp_add_inline_style(
            'admin-menu',
            "#adminmenu #toplevel_page_blogfy-admin .wp-menu-image::before {
                content: '';
                display: block;
                width: 100%;
                height: 100%;
                padding: 0;
                background: currentColor;
                -webkit-mask: url('$logo') center / 22px 22px no-repeat;
                mask: url('$logo') center / 22px 22px no-repeat;
            }"
        );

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
            'none',
            20
        );
    }

    private function flexify_comparison() {
        $rows = array(
            array(
                'icon'  => 'grid-view',
                'task'  => __( 'Page layouts', 'blogfy' ),
                'free'  => __( 'Container', 'blogfy' ),
                'base'  => array(
                    __( 'Start with a column preset or nest containers to arrange WordPress blocks in rows and columns.', 'blogfy' ),
                    __( 'Set widths, alignment, wrapping, padding and gaps for different screen sizes.', 'blogfy' ),
                    __( 'Separate sections with a wave, curve, triangle, arrow or tilted edge.', 'blogfy' ),
                ),
                'pro'   => __( 'Advanced Grid', 'blogfy' ),
                'extra' => array(
                    __( 'Place tiles manually or let the grid fit cards automatically using a minimum tile width.', 'blogfy' ),
                    __( 'Make a lead story span several rows or columns. Resize and reposition each tile for smaller screens.', 'blogfy' ),
                    __( 'Fine-tune column proportions, row heights and gaps. Lock tiles to protect the layout.', 'blogfy' ),
                ),
            ),
            array(
                'icon'  => 'admin-post',
                'task'  => __( 'Post collections', 'blogfy' ),
                'free'  => __( 'Advanced Query Loop', 'blogfy' ),
                'base'  => array(
                    __( 'Pick posts by hand, inherit the current archive or search, or build a custom query across post types.', 'blogfy' ),
                    __( 'Filter by category, tag, author, date, custom fields or related terms. Set the order and number of posts.', 'blogfy' ),
                    __( 'Design a list, grid, masonry or automatic layout and a message for empty results.', 'blogfy' ),
                    __( 'Add page numbers, previous and next links, Load More or infinite scrolling.', 'blogfy' ),
                ),
                'pro'   => __( 'Stacked Cards and Query Stacked Cards', 'blogfy' ),
                'extra' => array(
                    __( 'Build cards from blocks or repeat a card template for posts, pages, custom post types or WooCommerce products.', 'blogfy' ),
                    __( 'Choose a sticky stack, scroll scene, interactive deck, expandable fan, list or grid.', 'blogfy' ),
                    __( 'Control overlap, visible layers, scroll direction and when the final card leaves the screen.', 'blogfy' ),
                    __( 'Start from a ready-made pattern, then save your own card settings as a reusable preset.', 'blogfy' ),
                ),
            ),
            array(
                'icon'  => 'menu',
                'task'  => __( 'Navigation', 'blogfy' ),
                'free'  => __( 'Navigation and Offcanvas', 'blogfy' ),
                'base'  => array(
                    __( 'Arrange nested links horizontally or vertically. Open dropdowns on click, hover or keyboard focus.', 'blogfy' ),
                    __( 'Customize the mobile menu and its overlay.', 'blogfy' ),
                    __( 'Open a drawer from any edge with an icon or text. Adjust its offset, close button and page scrolling.', 'blogfy' ),
                ),
                'pro'   => __( 'Mega Menu', 'blogfy' ),
                'extra' => array(
                    __( 'Mix regular links and dropdowns with wide panels containing blocks, such as category lists, images and featured posts.', 'blogfy' ),
                    __( 'Reuse a pattern or template part across menus. Keep it in sync or edit an independent copy.', 'blogfy' ),
                    __( 'Build a separate mobile overlay with its own block layout, toggle and close button.', 'blogfy' ),
                ),
            ),
            array(
                'icon'  => 'format-image',
                'task'  => __( 'Images', 'blogfy' ),
                'free'  => __( 'Image', 'blogfy' ),
                'base'  => array(
                    __( 'Choose a media size, add a caption and link the image to a destination.', 'blogfy' ),
                    __( 'Automatically use each post’s featured image or author profile photo in a repeating layout.', 'blogfy' ),
                    __( 'Adjust responsive sizing, borders, shadows and hover styles.', 'blogfy' ),
                ),
                'pro'   => __( 'Image Hotspot', 'blogfy' ),
                'extra' => array(
                    __( 'Place markers or draw clickable regions on an image. Reveal a tooltip, open a panel or follow a link.', 'blogfy' ),
                    __( 'Turn a photo into a guided tour with steps, autoplay, zoom, pan and fullscreen viewing.', 'blogfy' ),
                    __( 'Choose different desktop and mobile layouts. With WooCommerce, show product prices, ratings and an add-to-cart button.', 'blogfy' ),
                ),
            ),
            array(
                'icon'  => 'leftright',
                'task'  => __( 'Scrolling content', 'blogfy' ),
                'free'  => __( 'Marquee', 'blogfy' ),
                'base'  => array(
                    __( 'Fill a single horizontal strip with blocks for headlines, logos or announcements.', 'blogfy' ),
                    __( 'Scroll left or right and set the speed, height, item spacing and alignment.', 'blogfy' ),
                    __( 'Pause on hover, position a play and pause button on either side and give the marquee an accessible label.', 'blogfy' ),
                ),
                'pro'   => __( 'Advanced Marquee', 'blogfy' ),
                'extra' => array(
                    __( 'Convert an existing Free marquee and keep its items. Add tracks with independent direction, speed, spacing and tilt.', 'blogfy' ),
                    __( 'Run tracks vertically or horizontally, loop continuously or move back and forth. Adjust motion for each screen size.', 'blogfy' ),
                    __( 'Add previous and next controls, delay playback and pause on focus or when the marquee moves off screen.', 'blogfy' ),
                ),
            ),
        );
        $free_tools = array(
            array(
                __( 'Text and Heading', 'blogfy' ),
                __( 'Choose HTML tags, typography and links. Pull in titles, excerpts, categories, tags, dates, times, author details or image metadata. Add a prefix, suffix or fallback text.', 'blogfy' ),
            ),
            array(
                __( 'Button, Icon and Icons', 'blogfy' ),
                __( 'Use dynamic button labels and link to a post, author archive or author website. Choose Font Awesome icons or supply an SVG. Arrange linked icons in rows or columns.', 'blogfy' ),
            ),
            array(
                __( 'Advanced Slider and Advanced Carousel', 'blogfy' ),
                __( 'Build slides with blocks and preview them in the editor. Choose horizontal or vertical movement, set slides per view and group, and adjust spacing for each screen size.', 'blogfy' ),
            ),
            array(
                __( 'Slide playback and navigation', 'blogfy' ),
                __( 'Choose transitions, autoplay timing, looping or rewind. Enable keyboard, swipe and drag controls. Add arrows, dots, a counter, progress bar or scrollbar.', 'blogfy' ),
            ),
            array(
                __( 'Contact Form 7 Styler and Fluent Forms Styler', 'blogfy' ),
                __( 'Select an existing form and style its labels, fields, choices, submit button and feedback messages. Each styler requires its corresponding form plugin.', 'blogfy' ),
            ),
            array(
                __( 'Responsive design and Breakpoints Manager', 'blogfy' ),
                __( 'Preview custom screen widths, adjust supported controls by device and hide blocks on desktop, tablet or mobile. Set default container widths, gaps and padding for new layouts.', 'blogfy' ),
            ),
            array(
                __( 'Typography and visual styling', 'blogfy' ),
                __( 'Use theme fonts and fonts from the WordPress Font Library. Depending on the block, adjust spacing, positioning, backgrounds, gradients, overlays, borders, shadows and hover effects.', 'blogfy' ),
            ),
            array(
                __( 'Block management and custom CSS', 'blogfy' ),
                __( 'Enable the blocks you use and open saved patterns from the dashboard. Add CSS IDs, classes or custom rules. Follow WordPress CSS permissions or limit CSS editing to administrators.', 'blogfy' ),
            ),
        );
        ?>
        <section class="blogfy-features" id="flexify-features" aria-labelledby="blogfy-compare-title">
            <h2 id="blogfy-compare-title"><?php esc_html_e( 'Flexify Blocks Free vs. Pro', 'blogfy' ); ?></h2>
            <p>
                <?php esc_html_e( 'Flexify Blocks Pro is a paid add-on. You keep all Free tools and get five additional block families.', 'blogfy' ); ?>
                <a href="#blogfy-free-tools"><?php esc_html_e( 'See more tools included in Free', 'blogfy' ); ?></a>
            </p>
            <table aria-labelledby="blogfy-compare-title">
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e( 'Use case', 'blogfy' ); ?></th>
                        <th scope="col"><?php esc_html_e( 'Included in Free', 'blogfy' ); ?></th>
                        <th scope="col"><?php esc_html_e( 'Added by Pro', 'blogfy' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $rows as $row ) : ?>
                        <tr>
                            <th scope="row">
                                <span class="dashicons dashicons-<?php echo esc_attr( $row['icon'] ); ?>" aria-hidden="true"></span>
                                <?php echo esc_html( $row['task'] ); ?>
                            </th>
                            <?php foreach ( array( 'free' => 'base', 'pro' => 'extra' ) as $tier => $features ) : ?>
                                <td>
                                    <span class="blogfy-tier" aria-hidden="true">
                                        <?php echo 'free' === $tier ? esc_html__( 'Free', 'blogfy' ) : esc_html__( 'Pro', 'blogfy' ); ?>
                                    </span>
                                    <strong><?php echo esc_html( $row[ $tier ] ); ?></strong>
                                    <ul>
                                        <?php foreach ( $row[ $features ] as $feature ) : ?>
                                            <li><?php echo esc_html( $feature ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="blogfy-actions">
                <p><?php esc_html_e( 'To use Pro blocks, keep Flexify Blocks Free 1.2.6 or later active alongside Flexify Blocks Pro.', 'blogfy' ); ?></p>
                <?php $this->pro_action(); ?>
            </div>
            <h3 id="blogfy-free-tools"><?php esc_html_e( 'Also included in Flexify Blocks Free', 'blogfy' ); ?></h3>
            <dl class="blogfy-free-tools">
                <?php foreach ( $free_tools as list( $title, $description ) ) : ?>
                    <div>
                        <dt><?php echo esc_html( $title ); ?></dt>
                        <dd><?php echo esc_html( $description ); ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
        <?php
    }

    private function pro_action() {
        $file = 'flexify-blocks-pro/flexify-blocks-pro.php';
        if ( is_plugin_active( $file ) ) {
            if ( ! defined( 'FLBL_PRO_ACTIVE' ) || ! FLBL_PRO_ACTIVE ) {
                echo '<p>' . esc_html__( 'Update and activate Flexify Blocks Free to enable the Pro blocks.', 'blogfy' ) . '</p>';
            }
            return;
        }

        if ( isset( get_plugins()[ $file ] ) ) {
            if ( ! defined( 'FLBL_VERSION' ) || version_compare( FLBL_VERSION, '1.2.6', '<' ) || ! current_user_can( 'activate_plugin', $file ) ) {
                return;
            }
            $url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
            $label = __( 'Activate Flexify Blocks Pro', 'blogfy' );
        } else {
            $url = apply_filters( 'blogfy_flexify_blocks_pro_url', defined( 'FLBL_PRO_URL' ) ? FLBL_PRO_URL : '' );
            if ( ! wp_http_validate_url( $url ) ) {
                return;
            }
            $label = __( 'Get Flexify Blocks Pro', 'blogfy' );
        }
        ?>
        <a class="blogfy-button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
        <?php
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
                <strong class="blogfy-brand">
                    <img src="<?php echo esc_url( $this->logo_url() ); ?>" width="40" height="40" alt="">
                    Blogfy
                </strong>
                <span class="blogfy-version"><?php esc_html_e( 'by WPFlexify', 'blogfy' ); ?></span>
                <nav aria-label="<?php esc_attr_e( 'Blogfy', 'blogfy' ); ?>">
                    <?php foreach ( $tabs as $key => $label ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'tab', $key, $page ) ); ?>" <?php echo $tab === $key ? 'aria-current="page"' : ''; ?>>
                            <?php echo esc_html( $label ); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                <a class="blogfy-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php esc_html_e( 'View site', 'blogfy' ); ?>
                    <span class="dashicons dashicons-external" aria-hidden="true"></span>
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
                <?php $this->flexify_card( true ); ?>
                <?php $this->flexify_comparison(); ?>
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

    private function flexify_card( $on_plugins_tab = false ) {
        $file = 'flexify-blocks/flexify-blocks.php';
        $active = is_plugin_active( $file );
        $status = '';
        if ( $active ) {
            $status = defined( 'FLBL_PRO_ACTIVE' ) && FLBL_PRO_ACTIVE
                ? __( 'Free + Pro active', 'blogfy' )
                : __( 'Free active', 'blogfy' );
        } elseif ( isset( get_plugins()[ $file ] ) ) {
            $status = __( 'Inactive', 'blogfy' );
        }
        ?>
        <section class="blogfy-highlight" aria-labelledby="blogfy-flexify-title">
            <div class="blogfy-highlight-content">
                <div class="blogfy-product">
                    <img src="<?php echo esc_url( BLOGFY_URI . 'assets/images/flexify-logo.svg' ); ?>" alt="" width="40" height="40">
                    <h2 id="blogfy-flexify-title"><?php esc_html_e( 'Flexify Blocks', 'blogfy' ); ?></h2>
                    <?php if ( $status ) : ?>
                        <span class="blogfy-status <?php echo $active ? 'is-active' : ''; ?>"><?php echo esc_html( $status ); ?></span>
                    <?php endif; ?>
                </div>
                <p><?php esc_html_e( 'Create responsive layouts, filter stories by category and showcase featured posts in a carousel with Flexify Blocks Free.', 'blogfy' ); ?></p>
            </div>
            <div class="blogfy-actions">
                <?php $this->plugin_action( 'flexify-blocks' ); ?>
                <?php if ( $on_plugins_tab ) : ?>
                    <a class="blogfy-compare" href="https://wordpress.org/plugins/flexify-blocks/" target="_blank" rel="noopener">
                        <?php esc_html_e( 'View on WordPress.org', 'blogfy' ); ?>
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                <?php else : ?>
                    <a class="blogfy-compare" href="<?php echo esc_url( admin_url( 'admin.php?page=blogfy-admin&tab=plugins#flexify-features' ) ); ?>">
                        <?php esc_html_e( 'Compare Free and Pro', 'blogfy' ); ?>
                        <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
                    </a>
                <?php endif; ?>
            </div>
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
            $label = $flexify ? __( 'Manage blocks', 'blogfy' ) : __( 'Create a page', 'blogfy' );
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
