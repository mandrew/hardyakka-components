<?php

namespace Mandrew\HardyakkaComponents\Navigation;

use SilverStripe\View\ViewableData;
use SilverStripe\CMS\Model\SiteTree;

class Navigation extends ViewableData
{
    private int $menu_level = 1;

    public function __construct(int $menu_level = 1)
    {
        parent::__construct();
        $this->menu_level = $menu_level;
    }

    public static function make(int $menu_level = 1)
    {
        return new self($menu_level);
    }

    public function getMenu()
    {
        if ($this->menu_level === 1) {
            return SiteTree::get()->filter(['ParentID' => 0, 'ShowInMenus' => 1]);
        } else {
            return SiteTree::get()->where('ShowInMenus = 1');
        }
    }

    public function forTemplate()
    {
        return $this->renderWith(__DIR__ . '/Navigation.ss');
    }
}
