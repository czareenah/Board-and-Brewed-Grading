/* * START: Grading Tracker Shortcode 
 * Usage: [card_tracker]
 */
function grading_tracker_shortcode() {
    // 1. Handle Form Submission
    $order_status = '';
    $order_found = false;
    $searched_id = '';
    $error_message = '';

    if ( isset($_POST['toast_id_search']) ) {
        $searched_id = sanitize_text_field($_POST['toast_id_search']);
        
        // Search the "Grading Orders" Custom Post Type
        $args = array(
            'post_type'  => 'grading_orders', // Make sure this matches your CPT name
            'meta_key'   => 'toast_order_id', // Make sure this matches your Meta Field key
            'meta_value' => $searched_id,
            'numberposts' => 1
        );
        $orders = get_posts($args);

        if ( $orders ) {
            $order_found = true;
            // Get the status from the custom field
            $order_status = get_post_meta($orders[0]->ID, 'current_status', true); 
        } else {
            $error_message = "Order #$searched_id not found. Please check your receipt.";
        }
    }

    // 2. Define the Progress Steps
    $steps = ['Received', 'Pre-Grading', 'In Grading', 'QA Check', 'Ready'];
    
    // logic to find which step index is active
    $active_index = -1;
    if($order_found && $order_status) {
        // Map your specific status text to the index
        // Note: Make sure these match the dropdown values you created in Phase 4 exactly
        foreach($steps as $index => $step) {
            if ( stripos($order_status, $step) !== false ) {
                $active_index = $index;
                break;
            }
        }
    }

    // 3. Start Output Buffering (Crucial for Shortcodes)
    ob_start(); 
    ?>

    <style>
        /* "Board and Brewed" Clean Style */
        .tracker-container {
            max_width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            text-align: center;
        }
        .tracker-form { display: flex; gap: 10px; justify-content: center; margin-bottom: 30px; }
        .tracker-input {
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 16px;
            width: 70%;
        }
        .tracker-btn {
            background: #2c3e50; /* Dark Charcoal */
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .tracker-btn:hover { background: #1a252f; }
        
        /* Stepper CSS */
        .stepper-wrapper { display: flex; justify-content: space-between; position: relative; margin-top: 40px; }
        .stepper-item { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
        .stepper-item::before {
            content: '';
            position: absolute;
            top: 15px;
            left: -50%;
            width: 100%;
            height: 3px;
            background: #e0e0e0;
            z-index: 1;
        }
        .stepper-item:first-child::before { content: none; }
        
        .step-counter {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s;
        }
        .step-name { margin-top: 10px; font-size: 12px; color: #999; font-weight: 500; }
        
        /* Active States */
        .stepper-item.completed .step-counter, 
        .stepper-item.active .step-counter {
            background: #27ae60; /* Green */
        }
        .stepper-item.completed::before,
        .stepper-item.active::before {
            background: #27ae60;
        }
        .stepper-item.active .step-name { color: #333; font-weight: bold; }
        
        .tracker-error { color: #e74c3c; margin-top: 10px; }
    </style>

    <div class="tracker-container">
        <h3>Track Your Grading Order</h3>
        <form method="post" class="tracker-form">
            <input type="text" name="toast_id_search" class="tracker-input" placeholder="Enter Order # (e.g. 552)" value="<?php echo esc_attr($searched_id); ?>" required>
            <button type="submit" class="tracker-btn">Track</button>
        </form>

        <?php if($error_message): ?>
            <p class="tracker-error"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <?php if($order_found): ?>
            <div class="stepper-wrapper">
                <?php foreach($steps as $index => $step): 
                    $class = '';
                    if ($index < $active_index) $class = 'completed';
                    if ($index == $active_index) $class = 'active';
                ?>
                <div class="stepper-item <?php echo $class; ?>">
                    <div class="step-counter"><?php echo ($index + 1); ?></div>
                    <div class="step-name"><?php echo $step; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:20px; color:#666;">Current Status: <strong><?php echo esc_html($order_status); ?></strong></p>
        <?php endif; ?>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('card_tracker', 'grading_tracker_shortcode');
/* END: Grading Tracker Shortcode */

/* * START: Grading Orders Backend Setup 
 * This creates the "Grading Orders" menu in the sidebar 
 */
function create_grading_cpt() {
    register_post_type('grading_orders',
        array(
            'labels'      => array(
                'name'          => 'Grading Orders',
                'singular_name' => 'Grading Order',
                'add_new_item'  => 'Add New Order',
                'edit_item'     => 'Edit Order',
                'all_items'     => 'All Orders'
            ),
            'public'      => false, // Not a public blog post
            'show_ui'     => true,  // Show in Admin Dashboard
            'menu_icon'   => 'dashicons-clipboard', // Clipboard icon
            'supports'    => array('title'), // Only title needed
        )
    );
}
add_action('init', 'create_grading_cpt');

// Add the Custom Fields (Toast ID & Status)
function grading_add_meta_boxes() {
    add_meta_box(
        'grading_order_details',
        'Order Details',
        'grading_meta_box_callback',
        'grading_orders',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'grading_add_meta_boxes');

// Display the fields in the Admin
function grading_meta_box_callback($post) {
    // Retrieve current values
    $toast_id = get_post_meta($post->ID, 'toast_order_id', true);
    $status = get_post_meta($post->ID, 'current_status', true);
    
    // Status Options
    $statuses = ['Received', 'Pre-Grading', 'Sent to Grader', 'In Grading', 'QA Check', 'Ready for Pickup'];
    ?>
    <p>
        <label for="toast_order_id"><strong>Toast Order ID:</strong></label><br>
        <input type="text" id="toast_order_id" name="toast_order_id" value="<?php echo esc_attr($toast_id); ?>" style="width:100%; margin-top:5px;">
    </p>
    <p>
        <label for="current_status"><strong>Current Status:</strong></label><br>
        <select id="current_status" name="current_status" style="width:100%; margin-top:5px;">
            <?php foreach($statuses as $option): ?>
                <option value="<?php echo $option; ?>" <?php selected($status, $option); ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <?php
}

// Save the data when you click "Update"
function save_grading_meta($post_id) {
    if (array_key_exists('toast_order_id', $_POST)) {
        update_post_meta(
            $post_id,
            'toast_order_id',
            sanitize_text_field($_POST['toast_order_id'])
        );
    }
    if (array_key_exists('current_status', $_POST)) {
        update_post_meta(
            $post_id,
            'current_status',
            sanitize_text_field($_POST['current_status'])
        );
    }
}
add_action('save_post', 'save_grading_meta');
/* END: Grading Orders Backend Setup */