<?php

/**
 * GhostChat for Matomo Tag Manager.
 *
 * @link https://ghostchat.dev
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\GhostChat\Template\Tag;

use Piwik\Piwik;
use Piwik\Plugins\TagManager\Template\Tag\BaseTag;
use Piwik\Settings\FieldConfig;
use Piwik\Validators\NotEmpty;

/**
 * The "GhostChat" tag. Its one setting is the Site ID, which is already
 * visible in the page source of any site running GhostChat, so storing it
 * here exposes nothing. The browser side is GhostChatTag.web.js.
 *
 * Name, description and help text: lang/en.json, keys GhostChat_GhostChatTag*.
 */
class GhostChatTag extends BaseTag
{
    /**
     * A Site ID: "cl" plus 22 to 26 letters or digits, the same rule the
     * GhostChat WordPress plugin uses.
     */
    public const SITE_ID_PATTERN = '/^cl[a-z0-9]{22,26}$/i';

    /**
     * Takes either the bare Site ID or the whole installation snippet
     * (<script ... data-site="cl..."></script>) and returns the Site ID,
     * or null when neither is found.
     *
     * @param mixed $input
     * @return string|null
     */
    public static function siteIdFromInput($input)
    {
        $value = trim(html_entity_decode((string) $input, ENT_QUOTES, 'UTF-8'));
        if (preg_match(self::SITE_ID_PATTERN, $value)) {
            return $value;
        }
        if (preg_match('/data-site\s*=\s*["\']?\s*(cl[a-z0-9]{22,26})\b/i', $value, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public function getCategory()
    {
        // Only BaseTag's own CATEGORY_* constants are valid here.
        return self::CATEGORY_SOCIAL;
    }

    public function getIcon()
    {
        // Inlined rather than a 'plugins/GhostChat/...' URL: in Matomo for WordPress
        // this plugin lives outside Matomo's plugins folder, so that URL breaks.
        $svg = @file_get_contents(__DIR__ . '/../../images/icon.svg');
        if ($svg === false) {
            return parent::getIcon();
        }
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function getParameters()
    {
        return array(
            $this->makeSetting('ghostchatSiteId', '', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
                $field->title = Piwik::translate('GhostChat_SiteIdTitle');
                $field->description = Piwik::translate('GhostChat_SiteIdDescription');
                $field->uiControl = FieldConfig::UI_CONTROL_TEXT;
                $field->uiControlAttributes = array('placeholder' => Piwik::translate('GhostChat_SiteIdPlaceholder'));
                $field->validators[] = new NotEmpty();
                $field->validate = function ($value) {
                    if (GhostChatTag::siteIdFromInput($value) === null) {
                        throw new \Exception(Piwik::translate('GhostChat_SiteIdInvalid'));
                    }
                };
                $field->transform = function ($value) {
                    $siteId = GhostChatTag::siteIdFromInput($value);
                    return $siteId === null ? trim((string) $value) : $siteId;
                };
            }),
        );
    }
}
