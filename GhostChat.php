<?php

/**
 * GhostChat for Matomo Tag Manager.
 *
 * @link https://ghostchat.dev
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\GhostChat;

/**
 * Plugin entry point. The only feature is the Tag Manager tag in
 * Template/Tag/GhostChatTag.php, which Tag Manager discovers on its own.
 * Matomo itself makes no requests to GhostChat and stores nothing extra.
 */
class GhostChat extends \Piwik\Plugin
{
    public function isTrackerPlugin()
    {
        return false;
    }
}
