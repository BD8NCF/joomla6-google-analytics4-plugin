<?php
declare(strict_types=1);

/**
 * Simple GA4 - minimal Google Analytics 4 system plugin for Joomla 6.
 *
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Xlz\Plugin\System\SimpleGa4\Extension\SimpleGa4;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            $container->lazy(SimpleGa4::class, function (Container $container) {
                $plugin = new SimpleGa4(
                    (array) PluginHelper::getPlugin('system', 'simplega4')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            })
        );
    }
};
