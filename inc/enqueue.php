<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function amin_shop_block_enqueue_assets() {
    wp_enqueue_style(
        'amin-shop-block-base',
        AMIN_SHOP_BLOCK_URI . '/assets/css/base.css',
        array(),
        AMIN_SHOP_BLOCK_VERSION
    );

    wp_enqueue_style(
        'amin-shop-block-layout',
        AMIN_SHOP_BLOCK_URI . '/assets/css/layout.css',
        array( 'amin-shop-block-base' ),
        AMIN_SHOP_BLOCK_VERSION
    );

    wp_enqueue_style(
        'amin-shop-block-components',
        AMIN_SHOP_BLOCK_URI . '/assets/css/components.css',
        array( 'amin-shop-block-layout' ),
        AMIN_SHOP_BLOCK_VERSION
    );

    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style(
            'amin-shop-block-woocommerce',
            AMIN_SHOP_BLOCK_URI . '/assets/css/woocommerce.css',
            array( 'amin-shop-block-components' ),
            AMIN_SHOP_BLOCK_VERSION
        );
    }

    wp_enqueue_style(
        'font-awesome-6',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
        array(),
        '6.5.2'
    );

    wp_enqueue_script(
        'amin-shop-block-theme',
        AMIN_SHOP_BLOCK_URI . '/assets/js/theme.js',
        array(),
        AMIN_SHOP_BLOCK_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'amin_shop_block_enqueue_assets' );
