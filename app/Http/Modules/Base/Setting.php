<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 * @package App
 */
class Setting extends Model
{
    protected $fillable = ['key', 'name', 'body'];

    /**
     * Prepare item translation
     *
     * @param TranHelper|null $tranHelper
     * @return Category
     */
    public function translate($tranHelper = null)
    {
        $tranHelper = ($tranHelper) ? $tranHelper : new TranHelper();
        return $tranHelper->getTranslatedItem($this, 'setting');
    }
}

class SettingHelper
{
    /**
     * Prepare translation.
     *
     * @param string $key
     * @param bool $HTML
     *
     * @return null|string
     * @throws \Exception
     */
    public function getSettingValue($key, $HTML = false)
    {
        if (empty($key)) {
            throw new \Exception('Key is empty.');
        }
        $item = Setting::where('key', $key)->first();
        if ($item) {
            if ($HTML) {
                return $item->translate()->body;
            }
            return strip_tags($item->translate()->body);
        }
        return NULL;
    }

    /**
     * Translation for Laravel Localization module.
     *
     * @param array $group
     * @param string $locale
     *
     * @return array
     */
    public function getGroup($group, $locale)
    {
        $settings = Setting::query()->get()
            ->map(function (Setting $fragment) use ($locale, $group) {
                $key = preg_replace("/{$group}\\./", '', $fragment->key, 1);
                $keyHTML = $key . '.html';
                $bodyText = $fragment->translate()->body;
                $body = strip_tags($bodyText);
                $bodyHTML = $bodyText;
                return compact('key', 'body', 'keyHTML', 'bodyHTML');
            });
        $items = $settings->pluck('body', 'key')->toArray();
        $itemsHTML = $settings->pluck('bodyHTML', 'keyHTML')->toArray();
        return array_merge($items, $itemsHTML);
    }
}