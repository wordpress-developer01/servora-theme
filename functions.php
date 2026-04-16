<?php
/**
 * Servora Classic Theme — Functions
 *
 * Bootstraps all theme functionality by loading files from /inc/.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

define( 'SERVORA_VERSION', '1.0.0' );
define( 'SERVORA_DIR',     get_template_directory() );
define( 'SERVORA_URI',     get_template_directory_uri() );

require_once SERVORA_DIR . '/inc/setup.php';
require_once SERVORA_DIR . '/inc/enqueue.php';
require_once SERVORA_DIR . '/inc/customizer.php';
require_once SERVORA_DIR . '/inc/template-functions.php';
require_once SERVORA_DIR . '/inc/template-tags.php';
