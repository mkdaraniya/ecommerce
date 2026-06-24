<?php

return [
    'name' => 'Marketplace',
    'version' => '1.0.0',

    'vendor' => [
        'default_commission_rate' => 10,
        'commission_type' => 'percentage',
        'require_approval' => true,
        'max_products' => 10,
        'auto_approve_products' => false,
    ],

    'order' => [
        'statuses' => [
            'pending', 'confirmed', 'processing', 'packed', 'shipped',
            'delivered', 'cancelled', 'returned', 'refunded', 'failed'
        ],
        'status_flow' => [
            'pending'    => ['confirmed', 'processing', 'cancelled', 'failed'],
            'confirmed'  => ['processing', 'cancelled'],
            'processing' => ['packed', 'cancelled'],
            'packed'     => ['shipped'],
            'shipped'    => ['delivered'],
            'delivered'  => ['returned', 'refunded'],
            'cancelled'  => ['refunded'],
            'returned'   => ['refunded'],
            'refunded'   => [],
            'failed'     => ['pending', 'cancelled'],
        ],
        'payment_statuses' => ['pending', 'paid', 'failed', 'refunded', 'partial_refund'],
        'shipping_statuses' => ['pending', 'processing', 'shipped', 'in_transit', 'delivered', 'failed'],
        'fulfillment_statuses' => ['unfulfilled', 'partial', 'fulfilled'],
        'auto_cancel_after_days' => 30,
        'allow_cancel_before' => 'shipped',
        'return_period_days' => 15,
    ],

    'product' => [
        'types' => ['simple', 'variable', 'bundle'],
        'visibility' => ['published', 'draft', 'pending_review'],
        'max_images' => 5,
        'max_file_size' => 2,
        'allowed_image_types' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
        'low_stock_threshold' => 10,
    ],

    'currency' => [
        'default' => 'USD',
        'symbol' => '$',
        'decimal_places' => 2,
        'decimal_separator' => '.',
        'thousand_separator' => ',',
    ],

    'image' => [
        'sizes' => [
            'thumbnail' => [150, 150],
            'small' => [350, 350],
            'medium' => [600, 600],
            'large' => [1200, 1200],
        ],
        'quality' => 85,
        'max_upload_size' => 5242880,
    ],

    'pagination' => [
        'per_page' => 20,
        'admin_per_page' => 50,
    ],

    'review' => [
        'require_purchase' => true,
        'auto_approve' => false,
        'max_per_product_per_user' => 1,
        'ratings' => [1, 2, 3, 4, 5],
    ],

    'notification' => [
        'database' => [
            'enabled' => true,
            'keep_for_days' => 90,
        ],
        'email' => [
            'enabled' => true,
        ],
    ],

    'cache' => [
        'settings_ttl' => 86400,
        'categories_ttl' => 3600,
        'products_ttl' => 3600,
    ],

    'shipping' => [
        'methods' => ['flat_rate', 'free_shipping', 'local'],
    ],

    'payment' => [
        'gateways' => ['stripe', 'paypal'],
        'currency' => 'USD',
    ],
];
