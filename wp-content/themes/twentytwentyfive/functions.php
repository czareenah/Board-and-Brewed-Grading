<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

// Adds theme support for post formats.
if ( ! function_exists( 'twentytwentyfive_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'twentytwentyfive_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_editor_style' );

// Enqueues the theme stylesheet on the front.
if ( ! function_exists( 'twentytwentyfive_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'twentytwentyfive-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'twentytwentyfive-style',
			'path',
			get_parent_theme_file_path( $src )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'twentytwentyfive_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'twentytwentyfive' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_block_styles' );

// Registers pattern categories.
if ( ! function_exists( 'twentytwentyfive_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_pattern_categories() {

		register_block_pattern_category(
			'twentytwentyfive_page',
			array(
				'label'       => __( 'Pages', 'twentytwentyfive' ),
				'description' => __( 'A collection of full page layouts.', 'twentytwentyfive' ),
			)
		);

		register_block_pattern_category(
			'twentytwentyfive_post-format',
			array(
				'label'       => __( 'Post formats', 'twentytwentyfive' ),
				'description' => __( 'A collection of post format patterns.', 'twentytwentyfive' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'twentytwentyfive_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_register_block_bindings() {
		register_block_bindings_source(
			'twentytwentyfive/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'twentytwentyfive' ),
				'get_value_callback' => 'twentytwentyfive_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_bindings' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'twentytwentyfive_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function twentytwentyfive_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;

/* * =================================================================
 * START: CARD GRADING SYSTEM (Lovable + Windsurf)
 * =================================================================
 */

// 1. CREATE THE "GRADING ORDERS" MENU
function grading_register_cpt() {
    register_post_type('grading_orders',
        array(
            'labels'      => array(
                'name'          => 'Grading Orders',
                'singular_name' => 'Grading Order',
                'add_new_item'  => 'Add New Order',
                'edit_item'     => 'Edit Order',
                'all_items'     => 'All Orders',
                'search_items'  => 'Search Orders',
                'not_found'     => 'No orders found',
            ),
            'public'      => false,  // Not public blog posts
            'show_ui'     => true,   // Show in Admin Dashboard
            'menu_icon'   => 'dashicons-clipboard',
            'supports'    => array('title'),
            'rewrite'     => false,
        )
    );
}
add_action('init', 'grading_register_cpt');

// 2. ADD CUSTOM FIELDS (Toast ID & Status)
function grading_add_meta_boxes() {
    add_meta_box(
        'grading_order_details',
        'Order Details',
        'grading_render_meta_box',
        'grading_orders',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'grading_add_meta_boxes');

// 3. RENDER THE INPUTS IN ADMIN
function grading_render_meta_box($post) {
    // Securely retrieve current values
    $toast_id = get_post_meta($post->ID, 'toast_order_id', true);
    $status = get_post_meta($post->ID, 'current_status', true);
    
    // Define Status Options
    $statuses = ['Received', 'Pre-Grading', 'Sent to Grader', 'In Grading', 'QA Check', 'Ready'];
    
    // Security nonce
    wp_nonce_field('grading_save_meta_action', 'grading_save_meta_nonce');
    ?>
    <p>
        <label for="toast_order_id"><strong>Toast Order ID:</strong></label><br>
        <input type="text" id="toast_order_id" name="toast_order_id" value="<?php echo esc_attr($toast_id); ?>" style="width:100%; max-width:400px; padding:8px; margin-top:5px;">
        <br><small>Enter the ID from the customer's receipt (e.g. 552)</small>
    </p>
    <p>
        <label for="current_status"><strong>Current Status:</strong></label><br>
        <select id="current_status" name="current_status" style="width:100%; max-width:400px; padding:8px; margin-top:5px;">
            <?php foreach($statuses as $option): ?>
                <option value="<?php echo $option; ?>" <?php selected($status, $option); ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <?php
}

// 4. SAVE DATA
function grading_save_meta($post_id) {
    // Security check
    if (!isset($_POST['grading_save_meta_nonce']) || !wp_verify_nonce($_POST['grading_save_meta_nonce'], 'grading_save_meta_action')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Save Toast ID
    if (isset($_POST['toast_order_id'])) {
        update_post_meta($post_id, 'toast_order_id', sanitize_text_field($_POST['toast_order_id']));
    }
    // Save Status
    if (isset($_POST['current_status'])) {
        update_post_meta($post_id, 'current_status', sanitize_text_field($_POST['current_status']));
    }
}
add_action('save_post', 'grading_save_meta');

// 5. THE FRONT-END TRACKER SHORTCODE [card_tracker]
function grading_tracker_shortcode() {
    $order_status = '';
    $order_found = false;
    $searched_id = '';
    $error_message = '';

    // Handle Search
    if (isset($_POST['toast_id_search'])) {
        $searched_id = sanitize_text_field($_POST['toast_id_search']);
        $args = array(
            'post_type'  => 'grading_orders',
            'meta_key'   => 'toast_order_id',
            'meta_value' => $searched_id,
            'numberposts' => 1
        );
        $orders = get_posts($args);

        if ($orders) {
            $order_found = true;
            $order_status = get_post_meta($orders[0]->ID, 'current_status', true); 
        } else {
            $error_message = "Order #$searched_id not found.";
        }
    }

    // Status Logic
    $steps = ['Received', 'Pre-Grading', 'Sent to Grader', 'In Grading', 'QA Check', 'Ready'];
    $active_index = -1;
    if ($order_found && $order_status) {
        foreach($steps as $index => $step) {
            if (stripos($order_status, $step) !== false) {
                $active_index = $index;
                break;
            }
        }
    }

    ob_start(); 
    ?>
    <style>
        .tracker-box { max-width: 600px; margin: 40px auto; padding: 30px; background: #fff; border:1px solid #eee; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); font-family: sans-serif; text-align: center; }
        .tracker-form { display: flex; gap: 10px; justify-content: center; margin-bottom: 30px; }
        .tracker-input { padding: 12px; border: 2px solid #ddd; border-radius: 6px; width: 60%; }
        .tracker-btn { background: #333; color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; }
        .steps { display: flex; justify-content: space-between; margin-top: 40px; position: relative; }
        .step { flex: 1; position: relative; z-index: 2; }
        .step-circle { width: 30px; height: 30px; background: #ddd; color: #fff; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .step-label { font-size: 11px; margin-top: 8px; color: #999; text-transform: uppercase; letter-spacing: 0.5px; }
        /* Connecting Line */
        .steps::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 2px; background: #eee; z-index: 1; }
        /* Active States */
        .step.active .step-circle { background: #27ae60; } 
        .step.active .step-label { color: #333; font-weight: bold; }
    </style>

    <div class="tracker-box">
        <h3>Track Order Status</h3>
        <form method="post" class="tracker-form">
            <input type="text" name="toast_id_search" class="tracker-input" placeholder="Order ID (e.g. 552)" value="<?php echo esc_attr($searched_id); ?>" required>
            <button type="submit" class="tracker-btn">Track</button>
        </form>

        <?php if($error_message): ?><p style="color:red;"><?php echo $error_message; ?></p><?php endif; ?>

        <?php if($order_found): ?>
            <div class="steps">
                <?php foreach($steps as $index => $step): 
                    $class = ($index <= $active_index) ? 'active' : ''; 
                ?>
                <div class="step <?php echo $class; ?>">
                    <div class="step-circle"><?php echo ($index + 1); ?></div>
                    <div class="step-label"><?php echo $step; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:20px;">Status: <strong><?php echo esc_html($order_status); ?></strong></p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('card_tracker', 'grading_tracker_shortcode');