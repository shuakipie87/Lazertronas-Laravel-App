<?php
namespace App;

use App;
use Config;
use Request;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Category
 * @package App
 */
class Category extends Model
{
    /**
     * Menu deep level
     */
    const MAX_LEVEL = 2;

    /**
     * @var array
     */
    protected $fillable = ['name', 'slug', 'body', 'parent_id', 'hide', 'meta_title', 'meta_des'];

    /**
     * @var CategoryHelper|null
     */
    protected $categoryHelper = null;

    /**
     * @var TranHelper|null
     */
    protected $tranHelper = null;

    /**
     * Category can has parent category
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo('App\Category');
    }

    /**
     * Get name by id attribute
     *
     * @param $categoryId
     *
     * @return string|null
     */
    protected function getNameById($categoryId)
    {
        $item = Category::find($categoryId);
        if ($item) {
            return $item->name;
        }
        return NULL;
    }

    /**
     * Get title attribute [$item->title]
     *
     * @return null|string
     */
    protected function getTitleAttribute()
    {
        $this->translate();
        return $this->name;
    }

    /**
     * Get link attribute [$item->link]
     *
     * @return null|string
     */
    protected function getLinkAttribute()
    {
        $this->categoryHelper = ($this->categoryHelper) ? $this->categoryHelper : new CategoryHelper();
        return $this->categoryHelper->getUrlByLang($this->id);
    }

    /**
     * Get submenu attribute [$item->submenu]
     *
     * @return null|array
     */
    protected function getSubmenuAttribute()
    {
        $this->categoryHelper = ($this->categoryHelper) ? $this->categoryHelper : new CategoryHelper();
        return $this->categoryHelper->getSubmenu($this->id);
    }

    /**
     * Prepare item translation
     *
     * @param TranHelper|null $tranHelper
     * @param CategoryHelper|null $categoryHelper
     *
     * @return Category
     */
    public function translate($tranHelper = null, $categoryHelper = null)
    {
        $tranHelper = ($tranHelper) ? $tranHelper : new TranHelper();
        $this->categoryHelper = $categoryHelper;
        return $tranHelper->getTranslatedItem($this, 'category');
    }
}

class CategoryHelper
{
    /**
     * @var MultiLang|null
     */
    public $multiLang = null;

    /**
     * @var TranHelper|null
     */
    public $tranHelper = null;

    /**
     * CategoryHelper constructor.
     *
     * @param MultiLang|null $multiLang
     */
    public function __construct(MultiLang $multiLang = null)
    {
        $this->multiLang = ($multiLang) ? $multiLang : new MultiLang();
        $this->tranHelper = new TranHelper($this->multiLang);
    }

    /**
     * Get category submenu
     *
     * @param int|null $parentId
     * @param bool $showHiddenToo
     * @param bool $showOnlyAdmin
     * @param bool $translated
     *
     * @return array
     */
    public function getSubmenu($parentId = NULL, $showHiddenToo = false, $showOnlyAdmin = false, $translated = false)
    {
        //only user categories
        $items = Category::where("parent_id", $parentId);
        //show hidden categories TOO
        if (!$showHiddenToo) {
            $items = $items->whereNull('hide');
        }
        //show ONLY admin categories
        if ($showOnlyAdmin) {
            $items = $items->whereNotNull("admin");
        } else {
            $items = $items->whereNull("admin");
        }
        $items = $items->orderby("priority", "asc")->get();
        if ($translated) {
            $ans = [];
            foreach ($items as $item) {
                if (!$this->multiLang->isDefaultLang()) {
                    $item->translate($this->tranHelper, $this);
                }
                $ans[] = $item;
            }
            return $ans;
        }
        return $items;
    }

    /**
     * Get category url by lang
     *
     * @param $id
     *
     * @return null|string
     */
    public function getUrlByLang($id)
    {
        try {
            $item = Category::find($id);
            if (!$item) {
                return NULL;
            }
            $url = '';
            if ($this->multiLang->isMultiLang()) {
                $url .= '/' . $this->multiLang->currentLang;
            }
            $parentId = $item->parent_id;
            //array from category url, its parent url, its parent parent url and so on
            $urls = array();
            //if category is child of other category
            while ($parentId > 0) {
                $parent = Category::find($parentId);
                if ($parent) {
                    //if current lang not default
                    if (!$this->multiLang->isDefaultLang()) {
                        $urls[] = $parent->translate($this->tranHelper, $this)->slug;
                    } else {
                        $urls[] = $parent->slug;
                    }
                    $parentId = $parent->parent_id;
                } else {
                    $parentId = 0;
                }
            }
            //reserve url array, cause url should be: parent parent url/parent url/category url
            if (count($urls) > 0) {
                $url .= "/" . implode("/", array_reverse($urls));
            }
            if ($this->multiLang->isMultiLang() && !$this->multiLang->isDefaultLang() && $item->id > 1) {
                $url .= "/" . $item->translate($this->tranHelper, $this)->slug;
            } elseif ($item->id > 1) {
                $url .= "/" . $item->slug;
            }
            if (empty($url)) {
                return '/';
            }
            return $url;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get current category by url and lang
     *
     * @param int|null $parent
     * @param $request
     *
     * @return Category|null
     */
    public function getCurrent($parent = null, $request = false)
    {
        $segments = ($request)?$request->segments():Request::segments();
        if ($parent && !empty($segments)) {
            $slugNo = count($segments) - 2;
            $slug = @$segments[$slugNo];
        } else {
            $slug = last($segments);
        }
        $slug = mb_strtolower($slug);
        if (count($segments) == 0 || $slug == $this->multiLang->currentLang) {
            return Category::find(1);
        }
        if ($this->multiLang->isMultiLang() && !$this->multiLang->isDefaultLang()) {
            $transItems = Tran::where('lang', $this->multiLang->currentLang)->where("item_module", "category")
                ->where("item_field", "slug")->where("body", $slug)->pluck('item_id')->toArray();
            $categories = Category::wherein('id', $transItems)->get();
        } else {
            $categories = Category::where('slug', $slug)->get();
        }
        foreach ($categories as $item) {
            $url = substr($this->getUrlByLang($item->id), 1);
            $requestIsUrl = ($request)?$request->is($url . '*'):Request::is($url . '*');
            $requestIsUrlUpper = ($request)?$request->is(mb_strtoupper($url) . '*'):Request::is(mb_strtoupper($url) . '*');
            if ($requestIsUrl || $requestIsUrlUpper) {
                return $item;
            }
        }
        if(!$parent) {
            return Category::find(4);
        }
        return NULL;
    }

    /**
     * Get all subcategories list
     *
     * @param int|null $categoryId
     *
     * @return array
     */
    public function getAllSubcategoriesList($categoryId = NULL)
    {
        $items = ['Kategorijos'];
        foreach (Category::where("parent_id", $categoryId)->get() as $item) {
            $items[$item->id] = $item->name;
            foreach (Category::where("parent_id", $item->id)->get() as $item2) {
                $items[$item2->id] = $item2->name;
            }
        }
        return $items;
    }

    /**
     *
     * Check is category (by id) in current url
     *
     * @param int $id
     *
     * @return bool
     */
    public function isCurrentCategoryInPath($id)
    {
        $item = Category::find($id);
        if ($item) {
            $url = substr($this->getUrlByLang($item->id), 1);
            if (Request::is($url . '*')) {
                return $item;
            }
        }
        return false;
    }
}