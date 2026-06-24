<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InputSanitize
{
    protected $skipFields = [
        'description',
        'short_description',
        'content',
        'body',
        'meta_description',
        'og_description',
        'terms',
        'privacy_policy',
        'return_policy',
        'shipping_policy',
    ];

    protected $skipPatterns = [
        '/^description_/',
        '/^meta_/',
        '/_description$/',
    ];

    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('get')) {
            return $next($request);
        }

        $inputs = $request->all();

        array_walk_recursive($inputs, function (&$value, $key) {
            if (is_string($value)) {
                $value = trim($value);

                if ($this->shouldSkip($key)) {
                    $allowedTags = '<p><br><b><strong><i><em><u><ol><ul><li><a><img><table><tr><td><th><h1><h2><h3><h4><h5><h6><blockquote><pre><code><span><div><hr><sub><sup><figure><figcaption><picture>';
                    $value = strip_tags($value, $allowedTags);
                } else {
                    $value = strip_tags($value);
                }
            }
        });

        $request->merge($inputs);

        return $next($request);
    }

    protected function shouldSkip($key): bool
    {
        if (in_array($key, $this->skipFields)) {
            return true;
        }

        foreach ($this->skipPatterns as $pattern) {
            if (preg_match($pattern, $key)) {
                return true;
            }
        }

        return false;
    }
}
