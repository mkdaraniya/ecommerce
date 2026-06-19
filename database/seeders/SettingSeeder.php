<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Multi-Vendor Marketplace', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'site_description', 'value' => 'Your Premier Multi-Vendor Ecommerce Marketplace. Shop from thousands of trusted vendors across hundreds of categories.', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'site_keywords', 'value' => 'marketplace, ecommerce, shop online, multi-vendor, buy online, vendors', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'site_email', 'value' => 'support@marketplace.com', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'site_phone', 'value' => '+1 (555) 123-4567', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'site_address', 'value' => '123 Commerce Street, Suite 100, San Francisco, CA 94102, United States', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'social_pinterest', 'value' => 'https://pinterest.com/marketplace', 'type' => 'string', 'group' => 'social', 'is_public' => true],
            ['key' => 'currency_default', 'value' => 'USD', 'type' => 'string', 'group' => 'currency', 'is_public' => true],
            ['key' => 'currency_exchange_rate', 'value' => '1.00', 'type' => 'float', 'group' => 'currency', 'is_public' => false],
            ['key' => 'tax_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'tax', 'is_public' => true],
            ['key' => 'tax_default_rate', 'value' => '8.25', 'type' => 'float', 'group' => 'tax', 'is_public' => false],
            ['key' => 'shipping_free_threshold', 'value' => '50', 'type' => 'float', 'group' => 'shipping', 'is_public' => true],
            ['key' => 'shipping_default_method', 'value' => 'flat_rate', 'type' => 'string', 'group' => 'shipping', 'is_public' => false],
            ['key' => 'order_auto_cancel_days', 'value' => '30', 'type' => 'integer', 'group' => 'order', 'is_public' => false],
            ['key' => 'order_return_period_days', 'value' => '15', 'type' => 'integer', 'group' => 'order', 'is_public' => true],
            ['key' => 'vendor_commission_rate', 'value' => '10', 'type' => 'float', 'group' => 'vendor', 'is_public' => false],
            ['key' => 'vendor_minimum_payout', 'value' => '50', 'type' => 'float', 'group' => 'vendor', 'is_public' => false],
            ['key' => 'vendor_require_approval', 'value' => 'true', 'type' => 'boolean', 'group' => 'vendor', 'is_public' => true],
            ['key' => 'product_low_stock_threshold', 'value' => '10', 'type' => 'integer', 'group' => 'product', 'is_public' => false],
            ['key' => 'product_max_images', 'value' => '20', 'type' => 'integer', 'group' => 'product', 'is_public' => false],
            ['key' => 'review_auto_approve', 'value' => 'false', 'type' => 'boolean', 'group' => 'review', 'is_public' => false],
            ['key' => 'review_require_purchase', 'value' => 'true', 'type' => 'boolean', 'group' => 'review', 'is_public' => true],
            ['key' => 'mail_order_confirmation', 'value' => 'true', 'type' => 'boolean', 'group' => 'mail', 'is_public' => false],
            ['key' => 'mail_payment_receipt', 'value' => 'true', 'type' => 'boolean', 'group' => 'mail', 'is_public' => false],
            ['key' => 'mail_welcome', 'value' => 'true', 'type' => 'boolean', 'group' => 'mail', 'is_public' => false],
            ['key' => 'mail_vendor_approval', 'value' => 'true', 'type' => 'boolean', 'group' => 'mail', 'is_public' => false],
            ['key' => 'mail_low_stock_alert', 'value' => 'true', 'type' => 'boolean', 'group' => 'mail', 'is_public' => false],
            ['key' => 'maintenance_mode', 'value' => 'false', 'type' => 'boolean', 'group' => 'system', 'is_public' => false],
            ['key' => 'registration_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'system', 'is_public' => true],
            ['key' => 'vendor_registration_enabled', 'value' => 'true', 'type' => 'boolean', 'group' => 'system', 'is_public' => true],
            ['key' => 'footer_copyright', 'value' => '© 2024 Multi-Vendor Marketplace. All rights reserved.', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'footer_description', 'value' => 'Your trusted destination for online shopping. We connect millions of buyers with thousands of trusted vendors worldwide.', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'string', 'group' => 'analytics', 'is_public' => false],
            ['key' => 'facebook_pixel_id', 'value' => '', 'type' => 'string', 'group' => 'analytics', 'is_public' => false],
            ['key' => 'recaptcha_site_key', 'value' => '', 'type' => 'string', 'group' => 'security', 'is_public' => false],
            ['key' => 'recaptcha_secret_key', 'value' => '', 'type' => 'string', 'group' => 'security', 'is_public' => false],
            ['key' => 'smtp_host', 'value' => '', 'type' => 'string', 'group' => 'mail', 'is_public' => false],
            ['key' => 'smtp_port', 'value' => '587', 'type' => 'string', 'group' => 'mail', 'is_public' => false],
            ['key' => 'smtp_encryption', 'value' => 'tls', 'type' => 'string', 'group' => 'mail', 'is_public' => false],
            ['key' => 'logo', 'value' => '', 'type' => 'string', 'group' => 'general', 'is_public' => true],
            ['key' => 'favicon', 'value' => '', 'type' => 'string', 'group' => 'general', 'is_public' => true],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
