# OREJIME for TYPO3

## Installation

Install the extension with composer:

```bash
composer require gaya/typo3-orejime
```

Then include the TypoScript template of this extension into the root template of your site.

## Configuration

### Privacy policy page

You must have a page where you describe your policy regarding privacy and cookies.
This page ID (or any url) must be declared in the TypoScript constant `plugin.tx_orejime.privacyPolicy`.

### Google Analytics

This extension comes with a default integration for GA4. You can enable it with the TypoScript constant `plugin.tx_orejime.withGoogleAnalytics`.


### Google Consent Mode

If you use any Google product, you may want to benefit Google Consent Mode, by turning on the TypoScript constant `plugin.tx_orejime.withGoogleConsentMode`.

Consent for GA4 is already handled for you, but you can update another app's consent by listening to the `orejimeAppCallback` DOM event:

```js
document.addEventListener('orejimeAppCallback', (e) => {
  if (e.detail.app === 'googleanalytics') {
    gtag('consent', 'update', {
      'analytics_storage': e.detail.consent ? 'granted' : 'denied',
    });
  }
});
```

## Styling

The extension comes with a CSS overrides that make the Orejime UI suitable for any user (good color contrast, font-size) and that does not enforce a particular color for the Accept button.

## Open Orejime modal from a DOM element

A click on any DOM element with `class="show-orejime"` will open Orejime.

## Orejime configuration

You can customize Orejime's configuration by listening to the `orejimeConfigEvent` PSR-14 event.

## TODO

- Make consent mode update more automatic
- Use sass for the styling
- Add support for Youtube and Vimeo iframes
