<?php

namespace App\Support;

class Seo
{
    protected static ?self $instance = null;

    public ?string $title = null;
    public ?string $description = null;
    public ?string $keywords = null;
    public ?string $canonical = null;
    public ?string $image = null;
    public string $type = 'website';
    public string $robots = 'index, follow';

    public static function instance(): self
    {
        if (static::$instance === null) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    public static function set(array $data): self
    {
        $instance = static::instance();
        foreach ($data as $key => $value) {
            if (property_exists($instance, $key)) {
                $instance->$key = $value;
            }
        }
        return $instance;
    }
}
