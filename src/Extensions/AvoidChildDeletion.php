<?php

namespace Sunnysideup\AvoidChildDeletion\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\CMS\Controllers\RootURLController;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Security\Member;

/**
 * Class \Sunnysideup\AvoidChildDeletion\Extensions\AvoidChildDeletion
 *
 * @property SiteTree|AvoidChildDeletion $owner
 */
class AvoidChildDeletion extends Extension
{
    public function updateCMSActions(FieldList $fields)
    {
        if ($this->hasChildrenOrIsTooImportant()) {
            $phrase = _t(self::class . '.ReasonsThisPageCanNotBeDeleted', 'This page can not be archived because it has children or it is the home page.');
            $fields->addFieldsToTab(
                'ActionMenus.MoreOptions',
                [
                    LiteralField::create(
                        'ArchiveNote',
                        '
                        <div class=\'cms-sitetree-information\'>
                            <p class="meta-info" style="white-space: normal;">' . $phrase . '</p>
                        </div>'
                    ),
                ]
            );
        }
    }

    /**
     * @param Member $member - optional
     */
    public function canDelete($member = null)
    {
        return $this->canArchive($member);
    }

    /**
     * @param Member $member - optional
     */
    public function canArchive($member = null)
    {
        // return false to veto, null to defer to the normal permission checks
        return $this->hasChildrenOrIsTooImportant() ? false : null;
    }

    protected function hasChildrenOrIsTooImportant(): bool
    {
        $isHomePage = $this->getOwner()->URLSegment === RootURLController::get_homepage_link();
        $haschildren = SiteTree::get()->filter(['ParentID' => $this->getOwner()->ID])->exists();

        return $isHomePage || $haschildren;
    }
}
