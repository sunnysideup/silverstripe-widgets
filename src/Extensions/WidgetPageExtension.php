<?php

namespace SilverStripe\Widgets\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Widgets\Forms\WidgetAreaEditor;
use SilverStripe\Widgets\Model\WidgetArea;

/**
 * Adds a single {@link WidgetArea} called "SideBar" to {@link Page} classes.
 * Adjust your templates to render the resulting
 * {@link WidgetArea} as required, through the $SideBarView placeholder.
 *
 * This extension is just an example on how to use the widgets functionality,
 * feel free to create your own relationships, naming conventions, etc.
 * without using this class.
 */
class WidgetPageExtension extends Extension
{
    private static $db = [
        'InheritSideBar' => 'Boolean',
    ];

    private static $defaults = [
        'InheritSideBar' => true
    ];

    private static $has_one = [
        'SideBar' => WidgetArea::class,
    ];

    private static $owns = [
        'SideBar',
    ];

    private static $cascade_deletes = [
        'SideBar',
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldToTab(
            "Root.Widgets",
            CheckboxField::create("InheritSideBar", _t(self::class . '.INHERITSIDEBAR', 'Inherit Sidebar From Parent'))
        );
        $fields->addFieldToTab(
            "Root.Widgets",
            WidgetAreaEditor::create("SideBar")
        );
    }

    /**
     * @return WidgetArea
     */
    public function SideBarView()
    {
        if ($this->getOwner()->InheritSideBar
            && ($parent = $this->getOwner()->getParent())
            && $parent->hasMethod('SideBarView')) {
            return $parent->SideBarView();
        }
        if ($this->getOwner()->SideBar()->exists()) {
            return $this->getOwner()->SideBar();
        }
    }

    public function onBeforeDuplicate($duplicatePage)
    {
        if ($this->getOwner()->hasField('SideBarID')) {
            $sideBar = $this->getOwner()->getComponent('SideBar');
            $duplicateWidgetArea = $sideBar->duplicate();

            foreach ($sideBar->Items() as $originalWidget) {
                $widget = $originalWidget->duplicate(false);
                $widget->ParentID = $duplicateWidgetArea->ID;
                $widget->write();
            }

            $duplicatePage->SideBarID = $duplicateWidgetArea->ID;
        }

        return $duplicatePage;
    }
}
