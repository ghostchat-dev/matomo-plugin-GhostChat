(function () {
    return function (parameters, TagManager) {
        // Adds the GhostChat widget, https://api.ghostchat.dev/widget.js with
        // the site's Site ID: the same script tag the GhostChat dashboard gives.
        this.fire = function () {
            var siteId = parameters.get('ghostchatSiteId');
            if (typeof siteId !== 'string' || !/^cl[a-z0-9]{22,26}$/i.test(siteId)) {
                return;
            }
            var doc = parameters.document || document;

            var addWidget = function () {
                // Skip if this tag already added the widget, or if the page
                // carries its own GhostChat snippet (the dashboard code, or the
                // WordPress plugin's widget.js?ver=...). Two copies on one page
                // could draw two chat bubbles.
                if (doc.getElementById('ghostchat-matomo') ||
                    doc.querySelector('script[data-site][src*="ghostchat.dev/widget.js"]')) {
                    return;
                }
                var script = doc.createElement('script');
                script.id = 'ghostchat-matomo';
                script.src = 'https://api.ghostchat.dev/widget.js';
                script.async = true;
                script.setAttribute('data-site', siteId);
                (doc.head || doc.documentElement).appendChild(script);
            };

            // Tag Manager usually runs in <head>, while the GhostChat snippet
            // sits at the end of <body>. Wait until the whole page is parsed so
            // the check above can see a snippet further down.
            if (doc.readyState === 'loading') {
                doc.addEventListener('DOMContentLoaded', addWidget);
            } else {
                addWidget();
            }
        };
    };
})();
