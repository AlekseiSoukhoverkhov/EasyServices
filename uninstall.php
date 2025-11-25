<?php
/**
 * EasyServices Uninstall
 *
 * This script is executed only when the user chooses to completely remove the plugin
 * from the WordPress site. It deletes all associated data, including custom post types
 * and plugin options, as per the client's request.
 *
 * @package EasyServices
 * @since 1.0.0
 */

// CRITICAL SECURITY FIX:
// 1. Exit if WP_UNINSTALL_PLUGIN constant is not defined.
// This prevents unauthorized access and fixes the 'uninstall_missing_constant_check' error.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// 2. CAPABILITY CHECK: Ensure only users with plugin management rights can run this.
if ( ! current_user_can( 'activate_plugins' ) ) {
    return;
}

// --- CLEANUP ACTIONS: DELETE ALL DATA ---

// 3. Delete Custom Post Types data (Service and Expert posts).
// FIX: Use unique CPT slugs established in class-easyservices-cpt.php ('easyl_services', 'easyl_experts')
// FIX: Rename variable with prefix to comply with coding standards
$easyl_post_types_to_delete = array( 'easyl_services', 'easyl_experts' );

foreach ( $easyl_post_types_to_delete as $easyl_post_type ) {
    // Retrieve all post IDs for the current post type.
    // FIX: Rename variable with prefix
    $easyl_posts_to_delete = get_posts( array(
        'post_type'      => $easyl_post_type,
        'posts_per_page' => -1, // Retrieve all posts
        'fields'         => 'ids', // Optimization: retrieve only IDs
        'post_status'    => 'any', // Include posts in any status (draft, trash, published)
        'no_found_rows'  => true, // Further query optimization
    ) );

    // Permanently delete each post.
    if ( $easyl_posts_to_delete ) {
        foreach ( $easyl_posts_to_delete as $easyl_post_id ) {
            wp_delete_post( $easyl_post_id, true ); // true = force delete, bypass trash.
        }
    }
}

// 4. Delete plugin options (if they were created during activation).
delete_option( 'easyservices_version' );
delete_option( 'easyservices_activated' );

// 5. Flush rewrite rules to remove CPT rules from the system.
flush_rewrite_rules();