<?php

/**
 * Webfronten Site Codes
 *
 * Site-specific code changes for websites built by Webfronten.
 *
 * @package   Webfronten_Site_Codes
 * @since     1.0.0
 * @author    Webfronten <https://www.webfronten.dk/>
 * @license   GPL-2.0-or-later
 * @link      https://github.com/Webfronten/Site-Codes/
 *
 * @wordpress-plugin
 * Plugin Name: Webfronten Site Codes
 * Plugin URI:  https://github.com/Webfronten/Site-Codes/
 * Description: Site specific code changes for websites build by Webfronten.
 * Version:     1.3
 * Author:      Webfronten
 * Author URI:  https://www.webfronten.dk/
 * License:     GPL v2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: webfronten-site-codes
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// =============================================================================
// Functions
// =============================================================================

/**
 * Returns an HTML list of child pages for the current page.
 *
 * When viewing a child page the list is built relative to the parent. When
 * viewing a top-level page the list is built from that page itself. Returns
 * an empty string when no child pages exist.
 *
 * @since  1.0.0
 * @global WP_Post $post The current post object.
 * @return string HTML unordered list of child pages, or empty string.
 */
function wbf_list_child_pages() {
	global $post;

	if ( is_page() && $post->post_parent ) {
		$child_of = $post->post_parent;
	} else {
		$child_of = $post->ID;
	}

	$childpages = wp_list_pages(
		array(
			'sort_column' => 'menu_order',
			'title_li'    => '',
			'child_of'    => $child_of,
			'echo'        => 0,
		)
	);

	$output = '';

	if ( $childpages ) {
		$output = '<ul>' . $childpages . '</ul>';
	}

	return $output;
}

/**
 * Returns the site name.
 *
 * @since  1.0.0
 * @return string The site name as configured in WordPress settings.
 */
function wbf_show_sitename() {
	return get_bloginfo( 'name' );
}

/**
 * Returns a formatted copyright year string.
 *
 * Queries the oldest and newest published post dates to build a year range
 * (e.g. "© 2018-2024"). When only one year is present only that year is shown
 * (e.g. "© 2024").
 *
 * @since  1.0.0
 * @global wpdb $wpdb WordPress database abstraction object.
 * @return string HTML copyright string, or empty string if no posts exist.
 */
function wbf_copyright_output() {
	global $wpdb;

	$copyright_dates = $wpdb->get_results(
		"SELECT
			YEAR( MIN( post_date_gmt ) ) AS firstdate,
			YEAR( MAX( post_date_gmt ) ) AS lastdate
		FROM {$wpdb->posts}
		WHERE post_status = 'publish'"
	);

	if ( empty( $copyright_dates ) ) {
		return '';
	}

	$copyright = '&copy; ' . $copyright_dates[0]->firstdate;

	if ( $copyright_dates[0]->firstdate !== $copyright_dates[0]->lastdate ) {
		$copyright .= '-' . $copyright_dates[0]->lastdate;
	}

	return $copyright;
}

// =============================================================================
// Hooks
// =============================================================================

// Enable shortcodes inside text widgets.
add_filter( 'widget_text', 'do_shortcode' );

// Register shortcodes.
add_shortcode( 'wbf_childpages', 'wbf_list_child_pages' );
add_shortcode( 'wbf_sitename',   'wbf_show_sitename' );
add_shortcode( 'wbf_copyright',  'wbf_copyright_output' );
