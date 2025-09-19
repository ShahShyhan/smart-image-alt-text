<?php
/**
 * Plugin Name: Smart Image Alt Text
 * Plugin URI: https://shyhanamit.com/smart-image-alt-text
 * Description: Automatically fills empty image alt text using title or filename for SEO and accessibility.
 * Version: 1.1.1
 * Author: Shyhan Amit
 * Author URI: https://shyhanamit.com
 * License: GPLv2 or later
 * Text Domain: smart-image-alt-text
 * Domain Path: /languages
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main plugin class
 */
class Smart_Image_Alt_Text {

    public function __construct() {
        // Hook into media upload
        add_filter( 'wp_generate_attachment_metadata', array( $this, 'generate_alt_text' ), 10, 2 );
    }

    /**
     * Generate alt text for uploaded images
     *
     * @param array $metadata
     * @param int   $attachment_id
     * @return array
     */
    public function generate_alt_text( $metadata, $attachment_id ) {

        $attachment = get_post( $attachment_id );
        $title = $attachment->post_title;

        // Only generate alt if it's empty
        if ( empty( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ) {
            update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
        }

        return $metadata;
    }
}

// Initialize plugin
new Smart_Image_Alt_Text();