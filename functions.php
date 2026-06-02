<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AMIN_SHOP_BLOCK_VERSION', '1.0.0' );
define( 'AMIN_SHOP_BLOCK_PATH', get_template_directory() );
define( 'AMIN_SHOP_BLOCK_URI', get_template_directory_uri() );

require_once AMIN_SHOP_BLOCK_PATH . '/inc/setup.php';
require_once AMIN_SHOP_BLOCK_PATH . '/inc/enqueue.php';
require_once AMIN_SHOP_BLOCK_PATH . '/inc/menus.php';
require_once AMIN_SHOP_BLOCK_PATH . '/inc/woocommerce.php';
require_once AMIN_SHOP_BLOCK_PATH . '/inc/helpers.php';
