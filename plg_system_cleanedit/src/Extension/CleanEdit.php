<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.cleanedit
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 3; see LICENSE
 */

namespace Joomla\Plugin\System\CleanEdit\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Input\Input;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

/**
 * Clean Edit system plugin.
 */
final class CleanEdit extends CMSPlugin implements SubscriberInterface
{
    /**
     * Constructor.
     */
    public function __construct(array $config, CMSApplicationInterface $app)
    {
        parent::__construct($config);

        $this->setApplication($app);
    }

    /**
     * Subscribe to the routing event.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onAfterRoute' => 'onAfterRoute',
        ];
    }

    /**
     * Apply the configured editing experience after Joomla has routed the request.
     */
    public function onAfterRoute(): void
    {
        $app = $this->getApplication();

        // This plugin only changes frontend editing requests.
        if (!$app->isClient('site')) {
            return;
        }

        $input  = $app->getInput();
        $option = $input->getCmd('option');

        // Article editing.
        if ($option === 'com_content' && $input->getCmd('layout') === 'edit' && $input->getInt('a_id') > 0) {
            $this->applyEditingSettings($input);
        }

        // Frontend module editing.
        if ($option === 'com_config' && $input->getCmd('view') === 'modules') {
            $this->applyEditingSettings($input);
        }
    }

    /**
     * Apply the selected template and optional component layout.
     */
    private function applyEditingSettings(Input $input): void
    {
        $input->set('templateStyle', (int) $this->params->get('edittemplateid', 0));

        if ((bool) $this->params->get('editmode', false)) {
            $input->set('tmpl', 'component');
        }
    }
}
