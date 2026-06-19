<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CmsPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About Us',
                'content' => '<h2>Welcome to Our Marketplace</h2><p>We are a leading multi-vendor ecommerce marketplace connecting customers with the best vendors from around the world. Our platform offers a diverse range of products across multiple categories, ensuring that you find exactly what you are looking for.</p><h3>Our Mission</h3><p>Our mission is to provide a seamless and secure shopping experience while empowering vendors to grow their businesses. We believe in quality, trust, and customer satisfaction above all else.</p><h3>Our Story</h3><p>Founded in 2024, our marketplace started with a vision to create a platform where small and medium businesses could compete alongside established brands. Today, we host thousands of vendors and serve millions of customers globally.</p><h3>Why Choose Us?</h3><ul><li>Wide selection of products from verified vendors</li><li>Secure payments and buyer protection</li><li>Fast and reliable shipping</li><li>24/7 customer support</li><li>Easy returns and refunds</li><li>Best price guarantee</li></ul><p>Thank you for choosing us for your shopping needs!</p>',
                'meta_title' => 'About Us - Multi-Vendor Marketplace',
                'meta_description' => 'Learn about our marketplace mission, story, and values. We connect customers with the best vendors worldwide.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Terms & Conditions',
                'content' => '<h2>Terms and Conditions</h2><p>Welcome to our marketplace. By using our platform, you agree to comply with and be bound by the following terms and conditions.</p><h3>Account Registration</h3><p>You must be at least 18 years old to create an account. You are responsible for maintaining the confidentiality of your account credentials and for all activities under your account.</p><h3>Orders and Payments</h3><p>All orders are subject to acceptance and availability. We reserve the right to cancel any order at our discretion. Prices are subject to change without notice.</p><h3>Shipping and Delivery</h3><p>Shipping times are estimates and not guaranteed. We are not responsible for delays caused by carriers or customs.</p><h3>Returns and Refunds</h3><p>Our return policy allows returns within 15 days of delivery. Items must be unused and in original packaging. Refunds are processed within 5-7 business days.</p><h3>Intellectual Property</h3><p>All content on this platform, including logos, images, and text, is protected by copyright and other intellectual property laws.</p><h3>Limitation of Liability</h3><p>We shall not be liable for any indirect, incidental, or consequential damages arising from the use of our platform.</p>',
                'meta_title' => 'Terms & Conditions - Marketplace',
                'meta_description' => 'Read our terms and conditions governing the use of our marketplace platform.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Privacy Policy',
                'content' => '<h2>Privacy Policy</h2><p>We take your privacy seriously. This policy describes how we collect, use, and protect your personal information.</p><h3>Information We Collect</h3><p>We collect information you provide directly, including name, email address, shipping address, payment information, and phone number. We also automatically collect certain information about your device and browsing behavior.</p><h3>How We Use Your Information</h3><p>We use your information to process orders, provide customer support, send order updates, improve our services, and send marketing communications (with your consent).</p><h3>Data Protection</h3><p>We implement industry-standard security measures to protect your data. All payment information is encrypted using SSL technology.</p><h3>Cookies</h3><p>We use cookies to enhance your browsing experience, analyze site traffic, and personalize content. You can control cookie settings in your browser.</p><h3>Third-Party Sharing</h3><p>We do not sell your personal information. We may share data with trusted partners for order fulfillment and payment processing.</p><h3>Your Rights</h3><p>You have the right to access, correct, or delete your personal data. Contact us for any privacy-related requests.</p>',
                'meta_title' => 'Privacy Policy - Marketplace',
                'meta_description' => 'Our privacy policy explains how we collect, use, and protect your personal information.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Shipping Policy',
                'content' => '<h2>Shipping Policy</h2><p>We strive to deliver your orders as quickly and efficiently as possible. Please review our shipping policy below.</p><h3>Processing Time</h3><p>Orders are processed within 1-2 business days after payment confirmation. Orders placed on weekends or holidays are processed the next business day.</p><h3>Shipping Methods</h3><table><tr><th>Method</th><th>Estimated Time</th><th>Cost</th></tr><tr><td>Standard Shipping</td><td>3-7 Business Days</td><td>$5.99 or Free over $50</td></tr><tr><td>Express Shipping</td><td>1-2 Business Days</td><td>$12.99</td></tr><tr><td>Overnight Shipping</td><td>Next Business Day</td><td>$24.99</td></tr><tr><td>Local Pickup</td><td>Same Day</td><td>Free</td></tr></table><h3>Shipping Destinations</h3><p>We ship to all 50 US states and select international destinations. International orders may be subject to customs duties and taxes.</p><h3>Tracking</h3><p>You will receive a tracking number via email once your order is shipped. Track your order in real-time from your account dashboard.</p><h3>Delivery Issues</h3><p>If your package is lost or damaged during transit, please contact us within 48 hours of the estimated delivery date.</p>',
                'meta_title' => 'Shipping Policy - Marketplace',
                'meta_description' => 'Learn about our shipping methods, processing times, delivery estimates, and shipping costs.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Return Policy',
                'content' => '<h2>Return & Refund Policy</h2><p>Your satisfaction is our priority. If you are not completely satisfied with your purchase, we are here to help.</p><h3>Return Period</h3><p>You have 15 days from the date of delivery to initiate a return. Items must be unused, unworn, and in original packaging with all tags attached.</p><h3>Eligible Items</h3><ul><li>Defective or damaged products</li><li>Items not matching the description</li><li>Wrong item shipped</li><li>Unsatisfactory quality</li></ul><h3>Non-Returnable Items</h3><ul><li>Personal care and hygiene products</li><li>Digital downloads and software</li><li>Customized or personalized items</li><li>Gift cards</li><li>Clearance or final sale items</li></ul><h3>Return Process</h3><ol><li>Log in to your account and go to Orders</li><li>Select the order and click "Return Item"</li><li>Choose the reason for return</li><li>Print the return label</li><li>Pack the item securely and ship it back</li></ol><h3>Refund Processing</h3><p>Refunds are processed within 5-7 business days after we receive and inspect the returned item. Refunds are issued to the original payment method.</p>',
                'meta_title' => 'Return Policy - Marketplace',
                'meta_description' => 'Our return and refund policy explains how to return items and get your money back.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Frequently Asked Questions',
                'content' => '<h2>Frequently Asked Questions</h2><div class="faq-item"><h3>How do I create an account?</h3><p>Click on the "Sign Up" button at the top right corner. Fill in your details and verify your email address to get started.</p></div><div class="faq-item"><h3>How do I place an order?</h3><p>Browse products, add items to your cart, proceed to checkout, enter your shipping address, select a payment method, and confirm your order.</p></div><div class="faq-item"><h3>What payment methods do you accept?</h3><p>We accept credit/debit cards (Visa, Mastercard, Amex), PayPal, and bank transfers. All payments are processed securely.</p></div><div class="faq-item"><h3>Can I cancel my order?</h3><p>Yes, you can cancel your order within 24 hours of placing it or before it is shipped. Go to your orders page and click "Cancel Order".</p></div><div class="faq-item"><h3>How can I become a vendor?</h3><p>Click on "Become a Vendor" in the footer or navigation menu. Fill out the application form with your business details. Our team will review and approve your application.</p></div><div class="faq-item"><h3>How do I track my order?</h3><p>Log in to your account and visit the Orders section. You will see real-time tracking information for all your orders.</p></div><div class="faq-item"><h3>What if I receive a damaged item?</h3><p>Contact us within 48 hours of delivery with photos of the damage. We will arrange a replacement or refund immediately.</p></div><div class="faq-item"><h3>How do I contact support?</h3><p>You can reach us via the Contact Us page, email at support@example.com, or call us at +1 (555) 123-4567.</p></div>',
                'meta_title' => 'FAQ - Frequently Asked Questions - Marketplace',
                'meta_description' => 'Find answers to commonly asked questions about shopping, orders, returns, and vendor registration.',
                'is_active' => true,
                'is_visible_in_menu' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($pages as $page) {
            $page['slug'] = Str::slug($page['title']);
            CmsPage::firstOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
