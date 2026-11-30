<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  System.cleanedit
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 3; see LICENSE
 */

\\defined('_JEXEC') or die;

use Joomla\\CMS\\Extension\\PluginInterface;
use Joomla\\CMS\\Factory;
use Joomla\\CMS\\Plugin\\PluginHelper;
use Joomla\\DI\\Container;
use Joomla\\DI\\ServiceProviderInterface;
use Joomla\\Plugin\\System\\CleanEdit\\Extension\\CleanEdit;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            $container->lazy(CleanEdit::class, static function (Container $container) {
                return new CleanEdit(
                    (array) PluginHelper::getPlugin('system', 'cleanedit'),
                    Factory::getApplication()
                );
            })
        );
    }
};
