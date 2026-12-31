# artspeak-admin-ui: notes

Shared ArtSpeak admin UI kit, vendored by ArtSpeak plugins. Components are in ui/; the version-aware loader is ui/register.php. See README.md and docs/plugin-ui.md. Tests: php tests/render-test.php and php tests/loader-test.php.

## 0.3.1 (branch feat/acf-settings-fields, 2026-12-31)

- Added generic `.asp-acf-fields` and `.asp-acf-actions` styles for ACF fields rendered inside kit sections, including aligned inputs for fields that share a row.

## 0.3.0 (branch feat/status-badge, 2026-12-30)

- Added generic `Badge` and `Link` components and `Table::actions_open()` / `Table::actions_close()`.
- Brought upstream the per-class loader guards previously applied only to vendored copies, so newer components load when an older kit has already loaded some classes.

## Merge status (2026-12-29)

- Merged `feat/versioned-loader` (0.2.0) into `main` in merge commit `5446ce9`, at Jonathan's request. Includes feat/secret-field-and-helpers.
- Local only; not pushed. Local main differs from GitHub main 180ca95 of the public jmeyer1220/artspeak-admin-ui.
- Tests on merged `main`: PHP lint: 18 files passed. Render tests: 26 passed. Loader tests: 11 passed.
- This merge created no tag or release and installed nothing on any site. Earlier branch notes describe the state when that work was done.
