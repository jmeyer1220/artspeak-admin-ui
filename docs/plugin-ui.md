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
| `--asp-gold-ink` | `#7A6320` | Text on gold wash (`info`, `site` pills), 4.8:1 |
| `--asp-ink-hover` | `#39352E` | Primary button hover / focus fill |
| `--asp-line-control` | `#8E897C` | Control borders (inputs, select, search, choice, toggle off), 3:1+ |
| `--asp-red-hover` | `#962F25` | Danger button hover |
| `--asp-focus` | `var(--asp-blue)` | Keyboard focus ring, 2px solid |
| `--asp-radius` | `5px` | Buttons, frames |
| `--asp-radius-pill` | `3px` | Pills, checkboxes |
| `--asp-radius-tick` | `2px` | Severity tick, diff insert, progress |
| `--asp-radius-track` | `10px` | Toggle track |
| `--asp-shadow-knob` | `0 1px 2px rgba(0,0,0,.18)` | Toggle knob (the only shadow) |
| `--asp-space-{4,10,12,14,16,22,24,28,32,40,44}` | px | The kit's repeated spacing values, named for new pieces |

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
| Status badge | `.asp-pill` via `Badge` |
| Severity pill | `.asp-pill.fix` / `.warn` / `.info` / `.site` |
| Toggle | `.asp-toggle` |
| Lined textarea | `.asp-glossary` / `.asp-glossary--compact` | Compact is unlined (rule skip phrases) |
| Finding | `.asp-finding` |
| Primary action | `.asp-btn` | `<button>` for actions; `<a class="asp-btn">` for navigation (e.g. Add new). Disable an anchor with `aria-disabled="true"` |
| Quiet action | `.asp-link` |
| Toolbar | `.asp-toolbar` |
| Field | `.asp-field` / `.asp-select` |
| File upload | `.asp-field input[type="file"]` |
| Search | `.asp-search` |
| Empty state | `.asp-empty` |
| Focus / disabled | `.asp-btn:focus-visible`, `.asp-btn:disabled` |
| Secondary action | `.asp-btn--quiet` |
| Destructive action | `.asp-btn--danger` | Pair with a confirming `.asp-choice.is-danger` |
| Checkbox / radio | `.asp-choice` + `.asp-choice__text` / `.asp-choice__hint` |
| Data table | `.asp-table-wrap` > `.asp-table`, `.is-num`, `.asp-table__mono` |
| Long-running work | `.asp-progress` + native `<progress class="asp-progress__bar">` |
| Fix preview | `.asp-diff` with `<del>`, `.asp-diff__arrow`, `<ins>` |
| Secret (password) | `TextField` type `password` → `input.asp-secret` | Value never printed; `saved` sets the "leave blank to keep" placeholder; save with `TextField::keep_or_replace()` |
| Confirmation | `Dialog` → native `<dialog class="asp-dialog">` (+ `.is-danger`), `.asp-dialog__title`, `.asp-dialog__actions` | Open with `Button` `command="show-modal" commandfor="id"`; autofocus the safe action; `plugin-ui.js` covers browsers without invoker commands |

PHP helpers for the CSS-only pieces: `Button` (`.asp-btn` variants, `<a>` when `href` is set), `ChoiceField` (`.asp-choice`), `Table` (`.asp-table` with `.asp-empty` fallback), `Progress` (`.asp-progress`, indeterminate without a value), `Diff` (`.asp-diff`).

Status and links (0.3.0):

- `Badge`: `Badge::render()`. Takes `label` and `tone`: `success` (blue, for active), `neutral` (default, for disabled), `warning` (gold) or `error` (red). Always include a text label; color is not the only signal.
- `Link`: `Link::render()`. Takes `label`, `href` and optional `aria`; renders an anchor with `.asp-link`.
- `Table actions`: wrap buttons and links inside a cell with `Table::actions_open()` and `Table::actions_close()`. Forms inside the group have no margin.

Stacked tables (0.3.2):

- Table::render() adds asp-table--stack and a data-label on each cell. At 782px and below, each row becomes a block and each cell shows its column label, so wide tables stay readable without sideways scrolling.

Inline notices (0.3.2):

- Notice: Notice::render(). Takes text and tone: success, info (default), warning or error. Renders .asp-notice.asp-notice--{tone} with a left tick in the tone color. Errors use role="alert"; other tones use role="status". Use it for results shown inside a kit screen instead of hand-built notice markup.

ACF fields inside kit sections (0.3.1):

- Wrap `acf_render_fields()` in `<div class="acf-fields asp-acf-fields">...</div>`. Fields without an ACF width take the full row. Fields with an ACF width share a row, and their inputs align at the bottom regardless of how many lines of help text each field has. Below 782px those fields take the full width. Hidden ACF fields stay hidden.
- Wrap the save button in `<div class="asp-actions asp-acf-actions">...</div>`.

## Not this kit

Frontend site chrome, Haven Path Skin, as-ui personal products, or wp-admin screens that are not ArtSpeak plugin pages.
