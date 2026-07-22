<?php

namespace App\Services;

use Illuminate\Support\Str;

class GenerateSlugService
{
    public function generate($title, $model, $ignoreId = null)
    {
        $originalSlug = Str::slug($title);
        $slug = $originalSlug;
        $count = 1;

        while ($model::where("slug", $slug)->where('id', "!=", $ignoreId)->exists()) {
            $slug = $originalSlug . "-" . $count;
            $count++;
        }

        return $slug;
    }
}
