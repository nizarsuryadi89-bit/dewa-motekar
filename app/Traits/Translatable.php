<?php

namespace App\Traits;

trait Translatable
{
    /**
     * Get the translated value for a given attribute based on the active locale.
     *
     * @param string $attribute
     * @return mixed
     */
    public function getTranslation($attribute)
    {
        $locale = app()->getLocale();
        
        if ($locale === 'en') {
            $englishAttribute = $attribute . '_en';
            // Return english version if it exists and is not empty
            if (!empty($this->{$englishAttribute})) {
                return $this->{$englishAttribute};
            }
        }
        
        // Fallback to default (Indonesian)
        return $this->{$attribute};
    }
}
