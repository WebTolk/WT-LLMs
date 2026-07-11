<?php
/**
 * @package       WT LLMs package
 * @subpackage    System.wtmdsitealternateversion
 * @version       __DEPLOY_VERSION__
 * @author        AI Content Tools
 * @copyright     Copyright (c) 2026. All rights reserved.
 * @license       GNU/GPL3 http://www.gnu.org/licenses/gpl-3.0.html
 * @link
 * @since         __DEPLOY_VERSION__
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    /**
     * Register.
     *
     * @param   Container  $container         The dependency injection container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function register(Container $container): void
    {
        $container->set(
            InstallerScriptInterface::class,
            new class ($container->get(DatabaseInterface::class)) implements InstallerScriptInterface {
                /**
                 * The database driver.
                 *
                 * @var    DatabaseInterface
                 * @since  1.0.0
                 */
                private DatabaseInterface $db;

                /**
                 * Initialise the object.
                 *
                 * @since   1.0.0
                 */
                public function __construct(DatabaseInterface $db)
                {
                    $this->db = $db;
                }

                /**
                 * Install.
                 *
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                public function install(InstallerAdapter $adapter): bool
                {
                    $this->enablePlugin($adapter);

                    return true;
                }

                /**
                 * Update.
                 *
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                public function update(InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Uninstall.
                 *
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                public function uninstall(InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Preflight.
                 *
                 * @param   string            $type              The type.
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                public function preflight(string $type, InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Postflight.
                 *
                 * @param   string            $type              The type.
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                public function postflight(string $type, InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Enable the installed plugin.
                 *
                 * @param   InstallerAdapter  $adapter           The adapter.
                 *
                 * @return  void
                 *
                 * @since   1.0.0
                 */
                private function enablePlugin(InstallerAdapter $adapter): void
                {
                    $plugin          = new stdClass();
                    $plugin->type    = 'plugin';
                    $plugin->element = $adapter->getElement();
                    $plugin->folder  = (string) $adapter->getParent()->manifest->attributes()['group'];
                    $plugin->enabled = 1;

                    $this->db->updateObject('#__extensions', $plugin, ['type', 'element', 'folder']);
                }
            }
        );
    }
};
