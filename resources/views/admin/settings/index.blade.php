@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <div class="content-header">
        <h4 class="fw-bold mb-0">Settings</h4>
        <small class="text-muted">Configure your marketplace settings</small>
    </div>

    <ul class="nav nav-tabs mb-4" id="settingsTabs">
        <li class="nav-item"><button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general">General</button></li>
        <li class="nav-item"><button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email">Email</button></li>
        <li class="nav-item"><button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment">Payment</button></li>
        <li class="nav-item"><button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping">Shipping</button></li>
        <li class="nav-item"><button class="nav-link" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo">SEO</button></li>
        <li class="nav-item"><button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security">Security</button></li>
    </ul>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf

        <div class="tab-content">
            <div class="tab-pane fade show active" id="general">
                <div class="card card-dashboard">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">General Settings</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Site Name</label>
                                <input type="text" name="site_name" class="form-control" value="{{ old('site_name', config('settings.site_name', config('app.name'))) }}">
                                <small class="text-muted">Used in browser title, header, and emails</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Site Email</label>
                                <input type="email" name="site_email" class="form-control" value="{{ old('site_email', config('settings.email')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="site_phone" class="form-control" value="{{ old('site_phone', config('settings.phone')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Default Currency</label>
                                <select name="default_currency" class="form-select">
                                    @php $currencies = ['USD'=>'USD - US Dollar','EUR'=>'EUR - Euro','GBP'=>'GBP - British Pound','INR'=>'INR - Indian Rupee']; @endphp
                                    @foreach($currencies as $code => $label)
                                        <option value="{{ $code }}" {{ config('settings.currency') == $code ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', config('settings.address')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Footer Description</label>
                                <textarea name="footer_description" class="form-control" rows="2">{{ old('footer_description', config('settings.footer_description')) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Site Logo</label>
                                <input type="file" name="site_logo" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="email">
                <div class="card card-dashboard">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Email Settings</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Mail Driver</label>
                                <select name="mail_driver" class="form-select">
                                    <option value="smtp" {{ config('mail.default') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                    <option value="sendmail" {{ config('mail.default') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                    <option value="mailgun" {{ config('mail.default') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                    <option value="ses" {{ config('mail.default') == 'ses' ? 'selected' : '' }}>SES</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mail Host</label>
                                <input type="text" name="mail_host" class="form-control" value="{{ old('mail_host', config('mail.mailers.smtp.host')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mail Port</label>
                                <input type="number" name="mail_port" class="form-control" value="{{ old('mail_port', config('mail.mailers.smtp.port')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mail Username</label>
                                <input type="text" name="mail_username" class="form-control" value="{{ old('mail_username', config('mail.mailers.smtp.username')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mail Password</label>
                                <input type="password" name="mail_password" class="form-control" value="{{ old('mail_password') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mail Encryption</label>
                                <select name="mail_encryption" class="form-select">
                                    <option value="tls" {{ config('mail.mailers.smtp.encryption') == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ config('mail.mailers.smtp.encryption') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    <option value="">None</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">From Address</label>
                                <input type="email" name="mail_from_address" class="form-control" value="{{ old('mail_from_address', config('mail.from.address')) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="payment">
                <div class="card card-dashboard">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Payment Settings</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Stripe Key</label>
                                <input type="text" name="stripe_key" class="form-control" value="{{ old('stripe_key', config('services.stripe.key')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stripe Secret</label>
                                <input type="password" name="stripe_secret" class="form-control" value="{{ old('stripe_secret', config('services.stripe.secret')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">PayPal Client ID</label>
                                <input type="text" name="paypal_client_id" class="form-control" value="{{ old('paypal_client_id', config('services.paypal.client_id')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">PayPal Secret</label>
                                <input type="password" name="paypal_secret" class="form-control" value="{{ old('paypal_secret', config('services.paypal.secret')) }}">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="enable_cod" id="enableCod" value="1" checked>
                                    <label class="form-check-label" for="enableCod">Enable Cash on Delivery</label>
                                </div>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="enable_stripe" id="enableStripe" value="1" checked>
                                    <label class="form-check-label" for="enableStripe">Enable Stripe</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="enable_paypal" id="enablePaypal" value="1" checked>
                                    <label class="form-check-label" for="enablePaypal">Enable PayPal</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="shipping">
                <div class="card card-dashboard">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Shipping Settings</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Free Shipping Threshold</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="free_shipping_threshold" class="form-control" value="{{ old('free_shipping_threshold', config('shipping.free_threshold', 50)) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Standard Shipping Rate</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="standard_shipping_rate" class="form-control" value="{{ old('standard_shipping_rate', config('shipping.standard_rate', 5.99)) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Express Shipping Rate</label>
                                <div class="input-group">
                                    <span class="input-group-text">{{ config('settings.currency', '$') }}</span>
                                    <input type="number" step="0.01" name="express_shipping_rate" class="form-control" value="{{ old('express_shipping_rate', config('shipping.express_rate', 14.99)) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Default Origin Country</label>
                                <select name="origin_country" class="form-select">
                                    <option value="US" {{ config('shipping.origin_country') == 'US' ? 'selected' : '' }}>United States</option>
                                    <option value="CA" {{ config('shipping.origin_country') == 'CA' ? 'selected' : '' }}>Canada</option>
                                    <option value="UK" {{ config('shipping.origin_country') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                                    <option value="IN" {{ config('shipping.origin_country') == 'IN' ? 'selected' : '' }}>India</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="seo">
                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Meta Tags</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', config('seo.meta_title', 'ShopGrid – Multi-Vendor Ecommerce Marketplace Demo')) }}">
                                <small class="text-muted">Browser title tag (50-60 chars recommended)</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', config('seo.meta_description', 'ShopGrid is a feature-rich multi-vendor ecommerce marketplace built with Laravel. Browse products from multiple vendors, manage orders, and experience a full-fledged online shopping platform demo.')) }}</textarea>
                                <small class="text-muted">Search snippet description (150-160 chars recommended)</small>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', config('seo.meta_keywords', 'ecommerce, marketplace, multi-vendor, laravel, online shopping, demo, shopgrid')) }}">
                                <small class="text-muted">Comma-separated keywords</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Open Graph / Social</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">OG Title</label>
                                <input type="text" name="og_title" class="form-control" value="{{ old('og_title', config('seo.og_title', 'ShopGrid – Multi-Vendor Ecommerce Marketplace')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OG Image URL</label>
                                <input type="text" name="og_image" class="form-control" value="{{ old('og_image', config('seo.og_image')) }}" placeholder="https://example.com/og-image.jpg">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Footer Description</label>
                                <textarea name="footer_description" class="form-control" rows="2">{{ old('footer_description', config('settings.footer_description', 'ShopGrid is a demo multi-vendor ecommerce marketplace built with Laravel. Explore products, manage your store, and experience the full ecommerce workflow.')) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-dashboard mb-3">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Tracking Codes</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Google Analytics (gtag)</label>
                                <textarea name="google_analytics" class="form-control" rows="3" placeholder="&lt;script async src=&quot;https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX&quot;&gt;&lt;/script&gt;...">{{ old('google_analytics', config('seo.google_analytics')) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Facebook Pixel</label>
                                <textarea name="facebook_pixel" class="form-control" rows="3" placeholder="&lt;script&gt;!function(f,b,e,v,n,t,s)...&lt;/script&gt;">{{ old('facebook_pixel', config('seo.facebook_pixel')) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Header Scripts (&lt;/head&gt;)</label>
                                <textarea name="header_scripts" class="form-control" rows="3" placeholder="Scripts injected before closing &lt;/head&gt;">{{ old('header_scripts', config('seo.header_scripts')) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Footer Scripts (&lt;/body&gt;)</label>
                                <textarea name="footer_scripts" class="form-control" rows="3" placeholder="Scripts injected before closing &lt;/body&gt;">{{ old('footer_scripts', config('seo.footer_scripts')) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="security">
                <div class="card card-dashboard">
                    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Security Settings</h6></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="recaptcha_enabled" id="recaptchaEnabled" value="1" {{ config('security.recaptcha_enabled') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recaptchaEnabled">Enable reCAPTCHA</label>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="force_ssl" id="forceSsl" value="1" {{ config('security.force_ssl') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="forceSsl">Force HTTPS/SSL</label>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <label class="form-label">reCAPTCHA Site Key</label>
                                <input type="text" name="recaptcha_site_key" class="form-control" value="{{ old('recaptcha_site_key', config('services.recaptcha.site_key')) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">reCAPTCHA Secret Key</label>
                                <input type="password" name="recaptcha_secret_key" class="form-control" value="{{ old('recaptcha_secret_key', config('services.recaptcha.secret_key')) }}">
                            </div>
                            {{-- <div class="col-12">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenanceMode" value="1" {{ app()->isDownForMaintenance() ? 'checked' : '' }}>
                                    <label class="form-check-label" for="maintenanceMode">Maintenance Mode</label>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-save me-2"></i>Save Settings
            </button>
        </div>
    </form>
@endsection
