<?php

declare(strict_types=1);

namespace GAYA\Orejime\UserFunc;

use GAYA\Orejime\Event\OrejimeConfigEvent;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

final class OrejimeUserFunc
{
    private ContentObjectRenderer $cObj;

    public function __construct(
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {}

    public function setContentObjectRenderer(ContentObjectRenderer $cObj): void
    {
        $this->cObj = $cObj;
    }

    public function generateConfiguration(string $content, array $conf, ServerRequestInterface $request): string
    {
        $privacyPolicyUrl = $this->cObj->typoLink_URL([ 'parameter' => $conf['privacyPolicy'] ]);
        $lang = $this->getCurrentSiteLanguage($conf['fallbackLanguage'], $request);

        $orejimeConfig = [
            'appElement' => 'body',
            'default' => false,
            'privacyPolicy' => $privacyPolicyUrl,
            'lang' => $lang,
            'mustConsent' => false,
            'mustNotice' => true,
            'cookieExpiresAfterDays' => 180,
            'apps' => [
                [
                    'name' => 'site',
                    'title' => $this->getLabel('app.site.title', $lang),
                    'description' => $this->getLabel('app.site.description', $lang),
                    'cookies' => [],
                    'required' => true,
                    'purposes' => [
                        'site',
                    ],
                ],
            ],
            'translations' => [],
        ];

        if ($conf['withGoogleAnalytics'] ?? false) {
            $orejimeConfig['apps'][] = [
                'name' => 'googleanalytics',
                'title' => $this->getLabel('app.googleanalytics.title', $lang),
                'description' => $this->getLabel('app.googleanalytics.description', $lang),
                'cookies' => [
                    '/^_ga(_.+|)$/',
                ],
                'purposes' => [
                    'analytics',
                ],
            ];
        }

        $orejimeConfig['translations'][$lang] = [
            'consentModal' => [
                'title' => $this->getLabel('consentModal.title', $lang),
                'description' => $this->getLabel('consentModal.description', $lang),
                'privacyPolicy' => [
                    'name' => $this->getLabel('consentModal.privacyPolicy.name', $lang),
                    'text' => $this->getLabel('consentModal.privacyPolicy.text', $lang),
                ],
            ],
            'consentNotice' => [
                'title' => $this->getLabel('consentNotice.title', $lang),
                'changeDescription' => $this->getLabel('consentNotice.changeDescription', $lang),
                'description' => $this->getLabel('consentNotice.description', $lang),
                'learnMore' => $this->getLabel('consentNotice.learnMore', $lang),
            ],
            'accept' => $this->getLabel('accept', $lang),
            'acceptAll' => $this->getLabel('acceptAll', $lang),
            'save' => $this->getLabel('save', $lang),
            'saveData' => $this->getLabel('saveData', $lang),
            'decline' => $this->getLabel('decline', $lang),
            'declineAll' => $this->getLabel('decline', $lang),
            'close' => $this->getLabel('close', $lang),
            'enabled' => $this->getLabel('enabled', $lang),
            'disabled' => $this->getLabel('disabled', $lang),
            'app' => [
                'purposes' => $this->getLabel('app.purposes', $lang),
                'purpose' => $this->getLabel('app.purpose', $lang),
            ],
            'poweredBy' => $this->getLabel('poweredBy', $lang),
            'newWindow' => $this->getLabel('newWindow', $lang),
            'purposes' => [
                'site' => $this->getLabel('purposes.site', $lang),
                'analytics' => $this->getLabel('purposes.analytics', $lang),
            ],
        ];

        /** @var OrejimeConfigEvent $event */
        $event = $this->eventDispatcher->dispatch(
            new OrejimeConfigEvent($orejimeConfig),
        );
        $orejimeConfig = $event->getOrejimeConfig();

        return 'window.orejimeConfig = ' . json_encode($orejimeConfig, JSON_THROW_ON_ERROR) . ';';
    }

    private function getCurrentSiteLanguage(string $fallbackLanguage, ServerRequestInterface $request): string
    {
        if ($request->getAttribute('language')) {
            return $request->getAttribute('site')->getDefaultLanguage()->getLocale()->getLanguageCode();
        }

        return $fallbackLanguage;
    }

    private function getLabel(string $key, string $lang, array $arguments = []): string
    {
        return LocalizationUtility::translate($key, 'Orejime', $arguments, $lang) ?: '';
    }
}
