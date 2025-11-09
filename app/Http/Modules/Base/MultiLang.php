<?php

namespace App;

use App;
use Request;

class MultiLang
{
    /**
     * Website languages
     */
    const SITE_LANGS = ['siteLang', 'lt'];

    /**
     * @var array
     */
    public $siteLangs = self::SITE_LANGS;

    /**
     * @var string|null
     */
    public $currentLang = null;

    /**
     * MultiLang constructor.
     *
     * @param array|null $siteLangs
     *
     * @param string|null $currentLang
     */
    public function __construct(array $siteLangs = null, $currentLang = null)
    {
        if (!empty($siteLangs)) {
            $this->siteLangs = $siteLangs;
        }
        $this->currentLang = $this->setCurrentLang($currentLang);
    }

    /**
     * Get all site langs
     *
     * @param Category|null $page
     * @param \Illuminate\Database\Eloquent\Model|null $pageItem
     *
     * @return array
     */
    public function getLangs($page = null, $pageItem = null)
    {
        $items = [];
        foreach ($this->siteLangs as $id => $lang) {
            if ($id > 0) {
                if ($page) {
                    $multiLang = new MultiLang(null, $lang);
                    $categoryHelper = new CategoryHelper($multiLang);
                    $pageLink = $categoryHelper->getUrlByLang($page->id);
                    //TODO: other plugins items translate
                    if ($pageItem) {
                        $pageLink .= '/' . Product::find($pageItem->id)->translate($lang)->slug;
                    }
                } else {
                    $pageLink = $lang;
                }
                $items[$id] = ['lang' => $lang, 'pageLink' => $pageLink];
            }
        }
        return $items;
    }

    /**
     * Set current location
     *
     * @param string|null $lang
     *
     * @return string
     */
    public function setCurrentLang($lang = null)
    {
        if ($lang) {
            $locale = $lang;
        } else {
            $locale = Request::segment(1);
            if ($locale == 'admin') {
                $locale = env('APP_LOCALE', 'en');
            } elseif (!in_array($locale, $this->siteLangs) || !$this->isMultiLang()) {
                $locale = $this->siteLangs[1];
            }
        }
        App::setLocale($locale);
        $this->currentLang = $locale;
        return $locale;
    }

    /**
     * Check if current Location is default one
     *
     * @return bool
     */
    public function isDefaultLang()
    {
        $defaultLang = $this->siteLangs[1];
        if ($defaultLang == $this->currentLang) {
            return TRUE;
        }
        return FALSE;
    }

    /**
     * Check is site multiLang
     *
     * @return bool
     */
    public function isMultiLang()
    {
        if (count($this->siteLangs) > 2) {
            return TRUE;
        }
        return FALSE;
    }
}
