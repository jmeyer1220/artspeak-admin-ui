# ArtSpeak plugin UI kit (`asp-`)

Shared WordPress admin chrome. Visual source: Style Guide admin mockup. CSS: `assets/css/plugin-ui.css`. JS: `assets/js/plugin-ui.js`. PHP: `ArtSpeak\Framework\UI\*`.

Do not copy these pieces into a one-off stylesheet. If a piece is missing, add it here and in `plugin-ui.css`, then use it.

## Tokens

Set on `body.asp-app` and `.asp-app`:

| Token | Value | Role |
|-------|-------|------|
| `--asp-paper` | `#F1F0EA` | Page ground |
| `--asp-paper-raised` | `#F8F7F2` | Masthead, glossary, raised panels |
| `--asp-ink` | `#211F1C` | Primary text |
| `--asp-muted` | `#6E6A5F` | Secondary text |
| `--asp-line` | `#DAD6CB` | Hairline |
| `--asp-line-strong` | `#C7C2B4` | Section rules, masthead border |
| `--asp-red` | `#B23A2E` | Accent, `fix`, active nav |
| `--asp-red-wash` | `#F4E4E0` | `fix` pill |
| `--asp-blue` | `#33507D` | `warn` |
| `--asp-blue-wash` | `#E4E9F0` | `warn` pill |
| `--asp-gold` | `#8C7226` | `info` |
| `--asp-gold-wash` | `#F1EAD6` | `info` pill |
| `--asp-radius` | `5px` | Buttons, frames |

Type: IBM Plex Sans (UI), Fraunces (display / italic rule lines), IBM Plex Mono (counts, paths, pills, glossary).

## Pieces

| Need | Piece |
|------|--------|
| App root / WP body | `.asp-app` / `body.asp-app` |
| Masthead | `.asp-masthead` |
| Active nav | `.asp-masthead__link.is-active` |
| Shell | `.asp-shell` |
| TOC | `.asp-toc` |
| Page intro | `.asp-intro` |
| Collapsible group | `.asp-section` |
| Rule / setting row | `.asp-rule` + `.asp-rule__bar` + `.sev-fix` / `.sev-warn` / `.sev-info` |
| Per-rule editor | `.asp-rule__edit` / `.asp-rule__fields` / `.asp-rule__actions` |
| Severity pill | `.asp-pill.fix` / `.warn` / `.info` / `.site` |
| Toggle | `.asp-toggle` |
| Lined textarea | `.asp-glossary` / `.asp-glossary--compact` | Compact is unlined (rule skip phrases) |
| Finding | `.asp-finding` |
| Primary action | `.asp-btn` |
| Quiet action | `.asp-link` |
| Toolbar | `.asp-toolbar` |
| Field | `.asp-field` / `.asp-select` |
| Search | `.asp-search` |
| Empty state | `.asp-empty` |

## Not this kit

Frontend site chrome, Haven Path Skin, as-ui personal products, or wp-admin screens that are not ArtSpeak plugin pages.
