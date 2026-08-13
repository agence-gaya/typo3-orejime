/* global Orejime:false */

(function(config) {
  const orejimeAppCallback = (consent, app) => {
    document.dispatchEvent(new CustomEvent('orejimeAppCallback', { detail: { consent, app: app.name } }));
  }

  config.apps.forEach((app) => {
    // Add callback to each defined app, in order to react on any consent change
    app.callback = orejimeAppCallback;

    // Transform cookie string to regex
    app.cookies = app.cookies.map((cookie) => {
      if (cookie.startsWith('/')) {
        return new RegExp(cookie.substring(1, cookie.length - 1));
      }
      return cookie;
    });
  })

  window.orejime = Orejime.init(config);
})(window.orejimeConfig);

// Open the modal with a click to any DOM element with class="show-orejime"
document.querySelector('body').addEventListener(
  'click',
  (e) => {
    if (e.target.classList.contains('show-orejime')) {
      e.preventDefault();
      window.orejime.show();
    }
  },
  false
);
