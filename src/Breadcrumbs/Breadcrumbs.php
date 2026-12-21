<?php

namespace Mandrew\HardyakkaComponents\Breadcrumbs;

use SilverStripe\View\ViewableData;
use SilverStripe\CMS\Model\SiteTree;

class Breadcrumbs extends ViewableData
{
    private ?int $page_id = null;

    public function __construct(?int $page_id = null)
    {
        parent::__construct();
        $this->page_id = $page_id;
    }

    public static function make(?int $page_id = null)
    {
        return new self($page_id);
    }

    public function getPages()
    {
        if ($this->page_id) {
            $page = SiteTree::get_by_id('SilverStripe\CMS\Model\SiteTree', $this->page_id);
            if (!$page) {
                return [];
            }

            $breadcrumbs = [];
            $current = $page;

            while ($current && $current->ParentID !== 0) {
                $breadcrumbs[] = $current;
                $current = $current->Parent();
            }

            return array_reverse($breadcrumbs);
        }

        // Demo mode: return empty (no breadcrumbs for root page)
        return [];
    }

    public function getParent()
    {
        if (!$this->page_id) {
            return true; // For demo, always show something
        }

        $page = SiteTree::get_by_id('SilverStripe\CMS\Model\SiteTree', $this->page_id);
        return $page ? $page->Parent() : null;
    }

    public function forTemplate()
    {
        return $this->renderWith(__DIR__ . '/Breadcrumbs.ss');
    }
}



