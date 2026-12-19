# Lumen: an OJS 3.4/3.5 theme

An editorial, card-based journal theme modelled on the layout of the Meridian demo
(top bar, brand row with ISSNs and a Submit button, hero banner, floating highlights
strip, current-issue showcase with article cards, About + Subject Scope, announcements,
indexing logos, newsletter / submit call-to-action, four-column footer).

It is a **child of the Default theme**: the header, footer, journal homepage and issue
archive are replaced; the article and issue pages are re-laid-out in CSS; everything else
(search, login, ...) still works, re-coloured and re-typeset to match.

Works on OJS **3.4.x and 3.5.x** (checked against the 3.4.0 and 3.5.0 source) with the Default theme present (it always ships with OJS).
The **Editorial Team** page is restyled too: on 3.5 the masthead roles become sections of member cards (a wide card for a single Editor-in-Chief, cards for a few, a compact roll for a large board), with jump links, an Editorial Principles band and the peer reviewer list; on 3.4 or for a hand-written page, paste in the markup from `docs/editorial-team-page.html`.
On 3.5 the journal *Highlights* carousel, if you have set one up, is shown above the hero, and the footer link points to the Editorial Masthead.

## Install

1. Upload `lumen.tar.gz` under **Settings > Website > Plugins > Upload A New Plugin**
   (or unpack the `lumen` folder into `plugins/themes/` on the server).
2. **Enable the plugin.** Go to **Settings > Website > Plugins > Installed Plugins**, filter the
   category to **Theme Plugins** (or search "Lumen"), and tick the checkbox next to **Lumen Theme**.
   OJS does not enable uploaded themes automatically, and the Theme dropdown lists enabled themes only.
3. Go to **Settings > Website > Appearance > Theme**, choose **Lumen Theme**, save.
4. Clear the template cache once: Administration > Clear Template Cache
   (and Clear Data Caches), or delete `cache/t_compile/*` and `cache/*.php`.

## Set up the navigation (Settings > Website > Appearance > Navigation Menus)

Create or edit menus and assign them to these theme areas:

| Area | Where it appears | Suggested items |
|---|---|---|
| Primary | Main menu under the logo | Current, Archives, About (submenu), Submissions, Announcements |
| User | Top-right of the top bar | Register, Login (OJS fills this automatically) |
| lumenTopbar | Small links in the top bar | Editorial Team, Contact |
| lumenFooterQuick | Footer "Quick Links" | Any custom links |
| lumenFooterPolicies | Footer "Policies" | Privacy, Author Guidelines, Ethics ... |

If the two footer areas are left unassigned, sensible default links are shown.

## Appearance options (Settings > Website > Appearance > Theme)

* **Primary colour / Accent colour**: the whole theme, including inner pages, follows these.
* **Typography**: Inter + Source Serif 4 from Google Fonts (untick to use system fonts,
  which avoids any request to Google).
* **Hero style**: a light panel with the picture filling the right half (default), or the
  primary-colour background with a framed picture. **Hero background colour** (hex, optional)
  sets the light panel's colour; leave it empty for a soft tint of the primary colour.
* **Hero** text fields, **Highlights strip** (`Title | Description | icon`, one per line),
  **Subject scope** (`Subject | icon`, one per line), **Articles beside the current issue**
  (default 2, which makes one row of three cards), **Previous issues on the homepage** (default 4, so five issues in all; 0 hides the row), **Indexing** (`Name | Link | Logo URL`),
  **Newsletter form address**, **Footer tagline**, **Footer connect links** (`Label | URL`).
* **Journal at a glance (figures)**: a card laid over the hero picture on the homepage, so the homepage image (or the built-in illustration) becomes its background. One figure per
  line as `Value | Label`, for example `1-2 weeks | Time to first decision`; up to six, shown two to a row.
  **Figures card: button text** and **button link** add an optional full-width button at the bottom
  (for example `Recommend to Library`, linking to a page, a `/index.php/...` address or `mailto:`).
  Leave the figures empty and the card does not appear (the hero shows the picture alone); the button needs both a link and figures.
* **Floating contact buttons**: round buttons fixed to the right edge of every page. Fill in any of
  **WhatsApp** (a number with country code such as `+234 800 000 0000`, or a `wa.me` link),
  **Messenger** and **Telegram** (a user name or a full link), **Facebook**, **LinkedIn**, **X**,
  **Instagram** and **YouTube** (full `https://` addresses), and **Email** (the address that receives the
  message, plus an optional subject line). A button with nothing in its field is not shown, and the whole
  column disappears when every field is empty. On phones the buttons sit at the bottom right.

Also set, as usual in OJS:

* **Homepage image** (Appearance > Setup > Homepage Image): shown inside the hero frame.
  Without one, a built-in illustration is used.
* **Journal logo / ISSNs / Description / Announcements / Current issue cover**: all appear
  on the homepage automatically; sections hide themselves when there is nothing to show.
* Announcements show on the homepage when "Number of announcements on homepage" is above 0.

## Notes

* The newsletter box posts the field `EMAIL` to the address you give (Mailchimp's embedded-form
  action works as is). Leave the address empty to hide the box.
* Option text is stored as plain text and escaped on output; link and image URLs are limited to
  http(s), mailto and site-relative addresses.
* Translations: add `locale/<locale>/locale.po` copies of `locale/en/locale.po`.
* Licence: GNU GPL v3, like OJS.

## Editorial team page

- **OJS 3.5 (automatic):** the page at *About > Editorial Masthead* is built from the roles you
  tick under Settings > Website > Appearance > Masthead. Under Appearance > Theme you can set the
  introduction sentence and the *Editorial principles* (`Title | Statement` per line; a single `-`
  hides the band). Names, affiliations, ORCID and start dates come from OJS; e-mail addresses and
  bios are not part of the masthead data, so they do not appear.
- **Hand-written (3.4, or when you want e-mail links, subject areas and bios):** open
  `docs/editorial-team-page.html`, paste it into the editor's *Source* view (3.4: Masthead >
  Editorial Team; 3.5: a Custom Page navigation item) and replace the sample names.

## Icons

Lumen includes 43 line icons that need no extra files. They appear in the highlights strip, the
subject scope list, announcement cards, the call-to-action cards and the footer social buttons,
and you can use them in your own pages with `<span class="lm_icon lm_i-users"></span>`.
Icon names and examples are in `docs/icons.md`.
