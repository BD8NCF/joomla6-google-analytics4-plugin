<?php
declare(strict_types=1);

/**
 * Simple GA4 - minimal Google Analytics 4 system plugin for Joomla 6.
 *
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Xlz\Plugin\System\SimpleGa4\Extension;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Event\Application\BeforeCompileHeadEvent;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Injects the Google Analytics 4 (GA4) tracking snippet into the <head> of frontend HTML pages.
 */
final class SimpleGa4 extends CMSPlugin implements SubscriberInterface
{
    /**
     * @return  array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onBeforeCompileHead' => 'onBeforeCompileHead',
        ];
    }

    public function onBeforeCompileHead(BeforeCompileHeadEvent $event): void
    {
        $app = $event->getApplication();
        $doc = $event->getDocument();

        // Only frontend HTML pages (skip administrator, feeds, JSON, etc.).
        if (!$app->isClient('site') || !$doc instanceof HtmlDocument) {
            return;
        }

        $id = strtoupper(trim((string) $this->params->get('measurement_id', '')));

        // Empty or malformed ID: output nothing.
        if ($id === '' || !preg_match('/^G-[A-Z0-9]+$/', $id)) {
            return;
        }

        $doc->addCustomTag(
            '<script async src="https://www.googletagmanager.com/gtag/js?id=' . $id . '"></script>' . "\n"
            . '<script>' . "\n"
            . '  window.dataLayer = window.dataLayer || [];' . "\n"
            . '  function gtag(){dataLayer.push(arguments);}' . "\n"
            . "  gtag('js', new Date());" . "\n"
            . "  gtag('config', '" . $id . "');" . "\n"
            . '</script>'
        );
    }
}
