<?php

namespace App;

/**
 * Class Priority
 * @package App
 */
class Priority
{
    /**
     * @var Illuminate\Database\Eloquent\Model | null
     */
    public $module = null;

    /**
     * @var Illuminate\Database\Eloquent\Model | null
     */
    public $currentItem = null;

    /**
     * @var Illuminate\Database\Eloquent\Model | null
     */
    public $otherItem = null;

    /**
     * Priority constructor
     *
     * @param $module
     * @param null $currentItem
     * @param null $otherItem
     */
    public function __construct($module, $currentItem = null, $otherItem = null)
    {
        $this->module = $module;
        $this->currentItem = $currentItem;
        $this->otherItem = $otherItem;
    }

    /**
     * Add priority to DB item
     */
    function addPriority()
    {
        $priority = $this->module->max('priority');
        $priority++;
        $this->currentItem->priority = $priority;
        $this->currentItem->save();
    }

    /**
     * Update priority up, down
     *
     * @param bool $setPriorityUp
     */
    function updatePriority($setPriorityUp = true)
    {
        $priority_o = $this->currentItem->priority;
        $priority_n = ($setPriorityUp) ? $priority_o + 1 : $priority_o - 1;
        $this->setOtherItem($priority_n);
        $this->otherItem->priority = $priority_o;
        $this->otherItem->save();
        $this->currentItem->priority = $priority_n;
        $this->currentItem->save();
    }

    /**
     * Set other priority item
     * @param int $priority_n
     */
    public function setOtherItem($priority_n)
    {
        if (!$this->otherItem) {
            $this->otherItem = $this->module->where("priority", $priority_n)->first();
        }
    }

    /**
     * Check is DB item has max priority
     * @return bool
     */
    function isMaxPriority()
    {
        $max = $this->module->max('priority');
        if ($max == $this->currentItem->priority) {
            return true;
        }
        return false;
    }

    /**
     * Fix DB module priorities
     */
    function fixPriorities()
    {
        $priority = 1;
        $items = $this->module->orderby("priority")->get();
        foreach ($items as $item) {
            $item->priority = $priority;
            $item->save();
            $priority++;
        }
    }
}