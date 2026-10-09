<?php

namespace App\Traits;

trait Translatable
{
    public function getTranslation(string $attribute): ?string
    {
        $locale = app()->getLocale();

        if ($locale === 'en') {
            $englishAttribute = $attribute.'_en';
            if (is_string($this->{$englishAttribute}) && trim($this->{$englishAttribute}) !== '') {
                return $this->{$englishAttribute};
            }
        }

        return $this->{$attribute};
    }
}
