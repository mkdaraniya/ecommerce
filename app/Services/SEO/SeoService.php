<?php

namespace App\Services\SEO;

use App\Models\Product;
use App\Models\Category;
use App\Models\CmsPage;

class SeoService
{
    public function getMetaTags($model): array
    {
        $title = '';
        $description = '';

        if ($model instanceof Product) {
            $title = $model->meta_title ?: $model->name;
            $description = $model->meta_description ?: $model->short_description;
        } elseif ($model instanceof Category) {
            $title = $model->meta_title ?: $model->name;
            $description = $model->meta_description ?: $model->description;
        } elseif ($model instanceof CmsPage) {
            $title = $model->meta_title ?: $model->title;
            $description = $model->meta_description;
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $model->meta_keywords ?? '',
            'canonical' => $model->canonical_url ?? url()->current(),
            'robots' => $this->getRobotsDirective($model),
        ];
    }

    public function getOpenGraphTags($model): array
    {
        $meta = $this->getMetaTags($model);
        $image = null;

        if ($model instanceof Product) {
            $image = $model->og_image ?: ($model->images->first()->url ?? null);
        } elseif ($model instanceof Category) {
            $image = $model->og_image ?: $model->image_url;
        }

        return [
            'og:title' => $model->og_title ?? $meta['title'],
            'og:description' => $model->og_description ?? $meta['description'],
            'og:image' => $image,
            'og:url' => url()->current(),
            'og:type' => $model instanceof Product ? 'product' : 'website',
            'og:site_name' => config('app.name'),
            'og:locale' => app()->getLocale(),
        ];
    }

    public function getSchemaMarkup($model): array
    {
        if ($model instanceof Product) {
            return $this->getProductSchema($model);
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $model->title ?? $model->name ?? '',
            'description' => $model->description ?? '',
            'url' => url()->current(),
        ];
    }

    public function getBreadcrumbSchema(array $items): array
    {
        $itemListElement = [];
        $position = 1;

        foreach ($items as $item) {
            $itemListElement[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $item['name'],
                'item' => $item['url'] ?? url()->current(),
            ];
            $position++;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemListElement,
        ];
    }

    public function getProductSchema(Product $product): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->short_description ?: $product->description,
            'sku' => $product->sku,
            'mpn' => $product->barcode ?: $product->sku,
            'brand' => $product->brand ? [
                '@type' => 'Brand',
                'name' => $product->brand->name,
            ] : null,
            'image' => $product->images->pluck('url')->toArray(),
            'offers' => [
                '@type' => 'Offer',
                'url' => url()->current(),
                'priceCurrency' => config('app.currency', 'USD'),
                'price' => $product->final_price ?? $product->price,
                'priceValidUntil' => now()->addYear()->toIso8601String(),
                'availability' => $product->stock_qty > 0
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];

        if ($product->rating > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $product->rating,
                'reviewCount' => $product->rating_count ?? 0,
                'bestRating' => 5,
                'worstRating' => 1,
            ];
        }

        return $schema;
    }

    public function getOrganizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name'),
            'url' => url('/'),
            'logo' => asset(config('settings.store_logo', '')),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => config('settings.store_phone', ''),
                'contactType' => 'customer service',
            ],
            'sameAs' => [
                config('settings.facebook_url', ''),
                config('settings.twitter_url', ''),
                config('settings.instagram_url', ''),
            ],
        ];
    }

    public function getWebsiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/search?q={search_term_string}'),
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    protected function getRobotsDirective($model): string
    {
        if ($model instanceof Product) {
            return $model->visibility === 'visible' ? 'index, follow' : 'noindex, nofollow';
        }

        return 'index, follow';
    }

    public function generateMetaString(array $tags): string
    {
        $output = '';
        foreach ($tags as $property => $content) {
            if ($content) {
                $attr = str_starts_with($property, 'og:') ? 'property' : 'name';
                $output .= "<meta {$attr}=\"{$property}\" content=\"" . e($content) . "\">\n";
            }
        }
        return $output;
    }
}
