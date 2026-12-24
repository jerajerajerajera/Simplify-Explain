# Changelog

## Unreleased

## 2.0.0-rc.6

- New: ask follow-up questions in the Explain window, up to five about one explanation. The question goes to the AI service you chose, together with the same log lines (passwords and addresses hidden), the explanation and your earlier questions. The panel keeps those encrypted for at most 30 minutes. A question counts as one explanation in the daily limit, and one person can now ask 12 times in 10 minutes instead of 6.
- Fixed: the Explain window had no close button at the top, and on a phone the bottom bar covered its Close button. It now has one at the top, and the window lies over the bar (EX-B4).

## 2.0.0-rc.5

- Changed: with the newest Simplify, its settings are one page in the Admin menu, Settings › Plugins › Explain.

## 2.0.0-rc.4

- New: Save also tests an API key you just typed and says so when it does not work, instead of the first person who asks for an explanation finding out.
- Changed: with the newest Simplify, its settings are under Admin › Connections › Explain (AI).
- Fixed: some passwords and keys in a log were sent to the AI service readable: `DB_PASSWORD=`, `RCON_PASSWORD:`, a password or token in JSON, `--password x`, `+rcon_password x`, `-Dtoken=`, the token after `Authorization: Bearer`, the address of a Discord or Slack webhook, and shortened IPv6 addresses. They are now hidden like the others, before anything leaves the panel (EX-B3).

## 2.0.0-rc.3

- Changed: updates come from pelican.dev, the Pelican Hub's new address. Panels with the Hub key get beta updates again.
- For developers: `Problems::remember()` gives any plugin Explain's button for an error without a log of its own, such as a server that does not answer. Simplify uses it for its own error messages. The list of connections between Simplify's plugins (`docs/koppelingen.md`) and its check are in this repository too.

- For developers: putting Explain's button after your own plugin's errors is now a documented public API that stays the same within 2.x, with a check that guards it. With Simplify 2.0 (add-on API 14) the support link for customers comes from Simplify's public `PanelSettings::supportUrl()`. Nothing looks or works different.

## 2.0.0-rc.1

- First release candidate of 2.0.0.

## 2.0.0-beta.19

- With Simplify Hosting's tickets switched on, **Open a ticket** under an explanation starts a new ticket with the explanation filled in (and the server, for a console), for customers. Without tickets it still opens the support link from Simplify's settings.

## 2.0.0-beta.15

- A user name and password inside an address in a log, such as `mysql://user:password@localhost`, are hidden before the lines go to the AI service. Before, they were only hidden when the host happened to be a domain name.
- A failed **Test** of Ollama says "The test failed" instead of "The key does not work": Ollama has an address, not a key.
- Checks: the panel smoke also runs on Pelican 1.0.0-rc.4.

## 2.0.0-beta.10

- Pelican's 500 page links root admins to the emergency page with Simplify installed too. Simplify has no error page of its own, so the link was missing there.

## 2.0.0-beta.6

- With Simplify, root admins find Explain's AI service under **Connections** in the account menu: the service or Ollama server, its key or address, Test and Remove key, saved with the same Save as everywhere. Who may use Explain stays in the settings.

## 2.0.0-beta.5

- Explain's window and its emergency page use Simplify's header model: what is explained as the title, where the lines come from as the subtitle, and Check again on the right.
- The question button after an error takes its colours from Simplify's theme, or from Pelican's without Simplify, instead of fixed ones.
- Explain on Pelican's own errors, also without Simplify: every red message gets an Explain link, Pelican's Health page an Explain button while a check fails, and its 500 page a link to the emergency page for root admins.
- Uninstalling keeps the settings and saved keys, so installing again brings everything back (see "Updates" in the README).
- Checks: CI updates from the Hub-stable 1.1.0 with every setting filled in, puts the previous release back over this version, and uninstalls and installs again, checking that the settings stay each time. PHPStan runs without a baseline, `tests/run.sh` checks for secrets and internal addresses, and Dependabot keeps the GitHub Actions current.
- With a Simplify that has add-on settings (add-on API 8), Explain's settings sit in Simplify settings › Add-ons and its own page leaves the menu. The page still opens by its address and uses the same form. Test is now a button in the form.
- Failure messages in Simplify's bell can carry the button too: the whole id can be the template `__ID__` (see the README).
- An error shown as a Filament notification can carry an Explain button too: `Problems::notificationAction($id)` (see the README).
- A question button right after an error explains it: Simplify, its add-ons and any other plugin can mark an error with the render hook `simplify::problem.actions` and give the log that belongs to it (see "Explain your plugin's errors" in the README).
- With Simplify, every health check that failed or warns gets that button on the Health page, for root admins. It explains what is wrong and how to fix it, from the check's result and the panel log.
- Clean-up: the PHPStan findings from the start are fixed.
- Checks: PHPStan (level 5) runs in CI, and the panel smoke also runs with the real Simplify core (main) instead of a stub.

## 2.0.0-beta.4

- Settings: "Remove the saved key" is a button that asks first, instead of a switch. It removes the key at once and leaves other unsaved changes alone.

## 2.0.0-beta.1

- First version on the Hub, as a beta. It holds everything of 1.1.1.

## 1.1.1

- A download of the repository (the Pelican Hub's zip) holds only the plugin, without docs, tests, scripts and workflows.
- Settings: with Simplify, a change shows "Changes made" with Save, and leaving the page first asks Save or Discard.
- The plugin description mentions Ollama.
- Checks: a change to docs or Markdown only skips the panel smoke; tests and pint still run.

## 1.1.0

- Ollama as a fourth choice: Explain can use a model on your own Ollama server, with its address and model name
  instead of an API key. The logs stay on your own network.
- "Open a ticket" under a problem Explain found only shows when Simplify Hosting is installed and a support link is
  set in Simplify's settings.

## 1.0.5

- The settings page no longer scrolls as a whole page with Simplify 1.5: the form scrolls under the page title.

## 1.0.4

- Under a problem Explain found, customers get an "Open a ticket" button to the panel's support link from Simplify's
  settings, as in PelicanSimplify 0.7.0. Admins do not see it.

## 1.0.3

- Settings: Test sits in the head of the page next to Save, instead of a button inside the form. In Simplify's host mode
  both are in the title bar.

## 1.0.2

- Simplify's setup (from Simplify 1.3) now asks for the AI service, its API key and who may use Explain, in its last
  step "Set up add-ons", so a new panel is set up in one go. Older Simplify versions and panels without Simplify are
  not affected.

## 1.0.1

- Explain now sits in the Simplify group of Pelican's admin menu, together with the other Simplify add-ons,
  in the same order everywhere. This works with or without the Simplify core.

## 1.0.0

First version as a separate plugin. Explain used to be part of PelicanSimplify.

- **Explain** button on a server's Console page: checks the last 100 console lines (or the install log) and says
  whether something is wrong. When it is, you get the likely cause and steps to fix it, in your panel language.
- **Explain panel log** on the Logs page and **Explain Wings log** on a node's page, for root admins.
- An emergency page at `/simplify-explain/emergency` and the command `php artisan simplify-explain:check` for when
  the panel itself shows an error. `--url` gives a temporary address that works for 60 minutes without signing in.
- Choose Claude, GPT or Gemini with your own API key, stored encrypted. Choose who may use it: everyone who can
  see a console, or administrators only.
- Addresses, e-mail addresses, passwords and secrets are removed before anything is sent.
- Limits: 6 questions per person per 10 minutes, 200 per panel per day; the same lines get the saved answer for
  10 minutes.
- Settings and keys from PelicanSimplify's Explain are taken over.
- Shows up in Simplify's add-on list when Simplify is installed.
- 32 languages.
