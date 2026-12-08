# GhostChat

## Description

Adds a **GhostChat** tag to Matomo Tag Manager, so live chat can go on your website without touching its code.

GhostChat is lightweight, privacy-first live chat for small businesses and small teams. The widget sets no cookies, stores nothing in the visitor's browser until they open the chat, and stays small enough not to slow your pages down. You answer from the GhostChat dashboard, the Android app or your email, and every site on your account shares one inbox.

Optional AI assistant add-on that answers visitors 24/7 and hands off to you when it can't answer.

**What you need**

- A GhostChat account. There are free and paid plans: [ghostchat.dev/pricing](https://ghostchat.dev/pricing).
- Matomo 5 or 6 On-Premise (or Matomo for WordPress), with Tag Manager.

### How to use it

1. Sign up at [ghostchat.dev](https://ghostchat.dev) and add your website.
2. In the GhostChat dashboard, open **Sites**, choose your site and copy its **Site ID**.
3. In Matomo, open **Tag Manager**, choose your container, then **Tags › Create new tag**, and pick **GhostChat**.
4. Paste the Site ID (or the whole installation code; only the Site ID is kept), choose the **Pageview** trigger and save.
5. **Publish** the container. The chat appears on your site.

On Matomo for WordPress, also open **Matomo Analytics › Settings › Tracking**, set the tracking mode to **Tag Manager** and tick your container, so WordPress adds it to your pages.

### What the tag does

It adds `https://api.ghostchat.dev/widget.js` to the page with your Site ID, the same script tag the GhostChat dashboard gives you. It loads once per page, even if the container fires the tag again or the site already has the GhostChat code.

### Privacy

The widget loads from GhostChat's servers and talks to them to run the chat. What GhostChat collects, and why, is in its [privacy policy](https://ghostchat.dev/privacy). Mention GhostChat in your own privacy notice, as you would for any chat on your site.

This plugin adds no code to Matomo's tracker and no database table, and Matomo sends nothing to GhostChat.

### Support

- Plans and prices: <https://ghostchat.dev/pricing>
- Problems with this plugin: [open an issue](https://github.com/ghostchat-dev/matomo-plugin-GhostChat/issues)
- Anything else: <https://ghostchat.dev/contact>
