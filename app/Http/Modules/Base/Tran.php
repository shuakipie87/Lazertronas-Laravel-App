<?php

namespace App;

use App;
use Request;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tran
 * @package App
 */
class Tran extends Model
{

}

/**
 * Class TranHelper
 * @package App
 */
class TranHelper
{
    /**
     * @var MultiLang|null
     */
    public $multiLang = null;

    /**
     * TranHelper constructor.
     *
     * @param MultiLang|null $multiLang
     */
    public function __construct(App\MultiLang $multiLang = null)
    {
        $this->multiLang = ($multiLang) ? $multiLang : new MultiLang();
    }

    /**
     * Get one item translate admin
     *
     * @param array|null $data
     *
     * @return string|null
     */
    public function getTranslatedValue($data = null)
    {
        $query = Tran::where($data);
        $item = $query->first();
        if ($item) {
            return $item->body;
        }
        return NULL;
    }

    /**
     * Get translated item frontEnd
     *
     * @param Model $item
     * @param string $module
     *
     * @return mixed
     */
    public function getTranslatedItem($item, $module)
    {

        if (!$this->multiLang->isDefaultLang()) {
            $data = array("lang" => $this->multiLang->currentLang, "item_module" => $module, "item_id" => $item->id);
            $item = $this->getItemBody($data, $item);
        }
        return $item;
    }

    /**
     * Get all item translations
     *
     * @param array|null $data
     * @param Model $item
     *
     * @return mixed
     */
    private function getItemBody($data = null, $item)
    {
        $tran = Tran::where($data)->get();
        if ($tran) {
            foreach ($tran as $t) {
                $f = $t->item_field;
                if (!empty($t->body)) {
                    $item->$f = $t->body;
                }
            }
        }
        return $item;
    }

    /**
     * Set item translates
     *
     * @param int|null $id
     * @param string $module
     * @param Request|null $request
     *
     * @return bool
     */
    public function setItemTranslations($itemId = null, $module = "", $request = NULL)
    {
        $requestFields = ($request)?$request->all():Request::all();
        foreach ($requestFields as $f => $value) {
            //get all request and filter lang_ fields
            $field = explode("_", $f);
            if ($field[0] == "lang") {
                $data = [
                    'lang' => $field[2],
                    'item_module' => $module,
                    'item_id' => $itemId,
                    'item_field' => $field[1]
                ];
                //if item field is slug
                $inputValue = ($request)?$request->input($f):Request::input($f);
                $inputValueName = ($request)?$request->input("lang_name_" . $field[2]):Request::input("lang_name_" . $field[2]);
                if ($field[1] == "slug") {
                    $value = (!$inputValue)?Str::slug($inputValueName):Str::slug($inputValue);
                } else {
                    $value = $inputValue;
                }
                $query = Tran::where($data);
                //if tran exists - edit
                if ($query->count() > 0) {
                    $id = $query->first();
                    $item = Tran::find($id->id);
                    $item->body = $value;
                    $item->save();
                } elseif ($value != "") {
                    $item = new Tran;
                    $item->body = $value;
                    foreach ($data as $k => $d) {
                        $item->$k = $d;
                    }
                    $item->save();
                }
            }
        }
        return true;
    }

    /**
     * Remove all item translates
     *
     * @param int|null $itemId
     * @param string $module
     */
    public function removeItemTranslations($itemId = null, $module = "")
    {
        $data = array(
            'item_module' => $module,
            'item_id' => $itemId
        );
        Tran::where($data)->delete();
    }
}