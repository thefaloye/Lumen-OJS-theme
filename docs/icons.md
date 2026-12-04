# Lumen icons

Lumen ships 43 line icons. They are drawn inside the theme's stylesheet, so they need no
extra files, no icon font and no request to any other site, and they take the colour of the
text around them.

![All icons](icons.png)

## Where Lumen already uses them

| Place | How to choose the icon |
|---|---|
| Highlights strip under the hero | Third column: `Title \| Description \| icon` |
| Subject scope list | Second column: `Subject \| icon` |
| Footer connect links | Chosen from the label or address (LinkedIn, Facebook, X, YouTube, mail, phone, ...) |
| Announcement cards | Alternate megaphone, calendar and document automatically |

Set the first two under **Settings > Website > Appearance > Theme**. If you leave the icon out,
Lumen picks one from the words in the line (for example *Epidemiology* gets `activity`, *Public
Health* gets `heart-pulse`, *Sociology* gets `users`). Type `none` to show no icon on that line.

Examples:

```
Peer Reviewed | Rigorous and independent editorial process | users
Open Access | Knowledge for a more equitable world | lock-open
Published Biannually | Regular scholarly publication | calendar
```

```
Public Health | heart-pulse
Epidemiology | activity
Geospatial Science | map-pin
Research Methodology | bar-chart
Nutrition | leaf
```

## Using an icon in your own content

In any page, announcement or custom block that accepts HTML (open the editor's *Source* view),
write:

```html
<span class="lm_icon lm_i-book-open"></span> Read the guidelines
```

Make it bigger with a font size, and colour it with a colour on the element or a parent:

```html
<span class="lm_icon lm_i-shield-check" style="font-size: 32px; color: #14284b;"></span>
```

An icon that does not exist simply shows nothing.

## Names

`users`, `user`, `lock`, `lock-open`, `bar-chart`, `trending-up`, `file-text`, `book-open`, `globe`, `graduation-cap`, `landmark`, `message`, `map-pin`, `compass`, `megaphone`, `calendar`, `heart-pulse`, `activity`, `stethoscope`, `flask`, `shield-check`, `search`, `mail`, `award`, `layers`, `clock`, `link`, `lightbulb`, `leaf`, `scale`, `cpu`, `clipboard`, `database`, `arrow-right`, `play`, `x`, `linkedin`, `facebook`, `instagram`, `phone`, `check-circle`, `star`, `bookmark`
