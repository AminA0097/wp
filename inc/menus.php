<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amin_shop_block_register_menus() {
	register_nav_menus(
		array(
			'primary'  => __( 'Primary Menu', 'amin-shop-block' ),
			'topbar'   => __( 'Top Bar Menu', 'amin-shop-block' ),
			'category' => __( 'Category Menu', 'amin-shop-block' ),
			'footer_1' => __( 'Footer Menu 1', 'amin-shop-block' ),
			'footer_2' => __( 'Footer Menu 2', 'amin-shop-block' ),
			'legal'    => __( 'Legal Menu', 'amin-shop-block' ),
		)
	);
}
add_action( 'init', 'amin_shop_block_register_menus' );
