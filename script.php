<?php
/**
 * @package       WT LLMs package
 * @version       __DEPLOY_VERSION__
 * @author        AI Content Tools
 * @copyright     Copyright (c) 2026. All rights reserved.
 * @license       GNU/GPL3 http://www.gnu.org/licenses/gpl-3.0.html
 * @link
 * @since         __DEPLOY_VERSION__
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Application\AdministratorApplication;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Version;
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
            new class ($container->get(AdministratorApplication::class)) implements InstallerScriptInterface {
                /**
                 * The app.
                 *
                 * @var    AdministratorApplication
                 * @since  1.0.0
                 */
                private AdministratorApplication $app;
                /**
                 * The minimum joomla.
                 *
                 * @var    string
                 * @since  1.0.0
                 */
                private string $minimumJoomla = '5.0.0';
                /**
                 * The minimum php.
                 *
                 * @var    string
                 * @since  1.0.0
                 */
                private string $minimumPhp = '8.1.0';

                /**
                 * Initialise the object.
                 *
                 * @param   AdministratorApplication  $app               The application instance.
                 *
                 * @since   1.0.0
                 */
                public function __construct(AdministratorApplication $app)
                {
                    $this->app = $app;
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
                    return $this->checkCompatible();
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
                    if ($type === 'uninstall') {
                        $this->cleanupInstalledArtifacts();
                    }

                    $smile = '';

                    if ($type !== 'uninstall') {
                        $smiles = ['&#9786;', '&#128512;', '&#128521;', '&#128525;', '&#128526;', '&#128522;', '&#128591;'];
                        $smile = $smiles[array_rand($smiles)];
                    }

                    $typeUpper = strtoupper($type);
                    $html = '
                    <div class="row m-0">
                        <div class="col-12 col-md-8 p-0 pe-2">
                            <h2>' . $smile . ' ' . Text::_("PKG_WTLLMS_AFTER_" . $typeUpper) . ' <br/>' . Text::_("PKG_WTLLMS") . '</h2>
                            ' . Text::_("PKG_WTLLMS_XML_DESCRIPTION") . '
                            ' . Text::_("PKG_WTLLMS_WHATS_NEW") . '
                        </div>
                        <div class="col-12 col-md-4 p-0 d-flex flex-column justify-content-start">
                            <img width="180" src="https://web-tolk.ru/web_tolk_logo_wide.png" alt="WebTolk">
                            <p>Joomla Extensions</p>
                            <p class="btn-group">
                                <a class="btn btn-sm btn-outline-primary" href="https://web-tolk.ru" target="_blank" rel="noopener noreferrer">https://web-tolk.ru</a>
                                <a class="btn btn-sm btn-outline-primary" href="mailto:info@web-tolk.ru"><i class="icon-envelope"></i> info@web-tolk.ru</a>
                            </p>
                            <div class="btn-group-vertical mb-3 web-tolk-btn-links" role="group" aria-label="WebTolk community links">
                                <a class="btn btn-danger text-white w-100" href="https://t.me/joomlaru" target="_blank" rel="noopener noreferrer">' . Text::_("PKG_WTLLMS_JOOMLARU_TELEGRAM_CHAT") . '</a>
                                <a class="btn btn-primary text-white w-100" href="https://t.me/webtolkru" target="_blank" rel="noopener noreferrer">' . Text::_("PKG_WTLLMS_WEBTOLK_TELEGRAM_CHANNEL") . '</a>
                                <a class="btn btn-success text-white w-100" href="https://max.ru/join/LChBfwGDmArJpK6--oS0qVAJA1WdRk0OPXciwryF4ZY" target="_blank" rel="noopener noreferrer">' . Text::_("PKG_WTLLMS_MAX_CHANNEL") . '</a>
                            </div>
                            ' . Text::_("PKG_WTLLMS_MAYBE_INTERESTING") . '
                        </div>
                    </div>';

                    $this->app->enqueueMessage($html, 'info');

                    return true;
                }

                /**
                 * Cleanup Installed Artifacts.
                 *
                 * @return  void
                 *
                 * @since   1.0.0
                 */
                private function cleanupInstalledArtifacts(): void
                {
                    $paths = [
                        JPATH_ADMINISTRATOR . '/components/com_wtllms',
                        JPATH_ROOT . '/components/com_wtllms',
                        JPATH_ROOT . '/api/components/com_wtllms',
                        JPATH_ROOT . '/plugins/system/wtmdsitealternateversion',
                        JPATH_ROOT . '/plugins/system/wtllmsadminmenu',
                        JPATH_ROOT . '/plugins/webservices/wtllms',
                    ];

                    foreach ($paths as $path) {
                        $this->deleteDirectory($path);
                    }
                }

                /**
                 * Delete the directory.
                 *
                 * @param   string  $path              The target path.
                 *
                 * @return  void
                 *
                 * @since   1.0.0
                 */
                private function deleteDirectory(string $path): void
                {
                    if (!is_dir($path)) {
                        return;
                    }

                    $realPath = realpath($path);

                    if ($realPath === false || !$this->isKnownInstallPath($realPath)) {
                        return;
                    }

                    $iterator = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($realPath, \FilesystemIterator::SKIP_DOTS),
                        \RecursiveIteratorIterator::CHILD_FIRST
                    );

                    foreach ($iterator as $item) {
                        $itemPath = $item->getPathname();

                        if ($item->isDir() && !$item->isLink()) {
                            @rmdir($itemPath);
                        } else {
                            @unlink($itemPath);
                        }
                    }

                    @rmdir($realPath);
                }

                /**
                 * Is Known Install Path.
                 *
                 * @param   string  $realPath          The real path.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                private function isKnownInstallPath(string $realPath): bool
                {
                    $roots = [
                        realpath(JPATH_ROOT),
                        realpath(JPATH_ADMINISTRATOR),
                    ];

                    foreach ($roots as $root) {
                        if (is_string($root) && str_starts_with($realPath, $root . DIRECTORY_SEPARATOR)) {
                            return true;
                        }
                    }

                    return false;
                }

                /**
                 * Check the compatible.
                 *
                 * @return  bool  True on success; false otherwise.
                 *
                 * @since   1.0.0
                 */
                private function checkCompatible(): bool
                {
                    if (!(new Version())->isCompatible($this->minimumJoomla)) {
                        $this->app->enqueueMessage(
                            Text::sprintf('PKG_WTLLMS_ERROR_COMPATIBLE_JOOMLA', $this->minimumJoomla),
                            'error'
                        );

                        return false;
                    }

                    if (!(version_compare(PHP_VERSION, $this->minimumPhp) >= 0)) {
                        $this->app->enqueueMessage(
                            Text::sprintf('PKG_WTLLMS_ERROR_COMPATIBLE_PHP', $this->minimumPhp),
                            'error'
                        );

                        return false;
                    }

                    return true;
                }
            }
        );
    }
};
