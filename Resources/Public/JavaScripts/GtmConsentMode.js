/* global gtag:false */

// Update consent from Orejime saved consent status
(function (){
  const manager = window.orejime.internals.manager;
  if (manager.getApp('googleanalytics')) {
    gtag('consent', 'update', {
      'analytics_storage': manager.getConsent('googleanalytics') ? 'granted' : 'denied',
    });
  }
})();

// Update consent when Orejime change app status
document.addEventListener('orejimeAppCallback', (e) => {
  if (e.detail.app === 'googleanalytics') {
    gtag('consent', 'update', {
      'analytics_storage': e.detail.consent ? 'granted' : 'denied',
    });
  }
});
