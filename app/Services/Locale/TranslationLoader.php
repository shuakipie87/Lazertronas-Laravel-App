<?php

namespace App\Services\Locale;

use App\SettingHelper;
use Cache;
use Illuminate\Translation\FileLoader;

class TranslationLoader extends FileLoader
{
    /**
     * Load the messages for the given locale.
     *
     * @param string $locale
     * @param string $group
     * @param string $namespace
     *
     * @return array
     */
    public function load($locale, $group, $namespace = null)
    {
        if ($group == '*' && $namespace == '*') {
            return $this->loadJsonPath($this->path, $locale);
        }

        if ((is_null($namespace) || $namespace == '*') && $group != 'db') {
            return $this->loadPath($this->path, $locale, $group);
        }

        if ($namespace !== null && $namespace !== '*') {
            return $this->loadNamespaced($locale, $group, $namespace);
        }
        $settingHelper = new SettingHelper();
        return $settingHelper->getGroup($group, $locale);
    }
}