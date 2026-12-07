<?php

if (!function_exists('seo')) {
    /**
     * Helper to get or set SEO metadata for the current request.
     *
     * @param array|null $data
     * @return \App\Support\Seo
     */
    function seo(?array $data = null)
    {
        if ($data === null) {
            return \App\Support\Seo::instance();
        }
        return \App\Support\Seo::set($data);
    }
}
