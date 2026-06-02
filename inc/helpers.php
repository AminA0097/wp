<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amin_shop_block_get_theme_option( $key, $default = '' ) {
	if ( function_exists( 'amin_theme_tools_get_option' ) ) {
		return amin_theme_tools_get_option( $key, $default );
	}

	return $default;
}
