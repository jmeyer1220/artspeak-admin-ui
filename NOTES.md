# artspeak-admin-ui: notes

Shared ArtSpeak admin UI kit, vendored by ArtSpeak plugins. Components are in ui/; the version-aware loader is ui/register.php. See README.md and docs/plugin-ui.md. Tests: php tests/render-test.php and php tests/loader-test.php.

## Merge status (2026-12-29)

- Merged `feat/versioned-loader` (0.2.0) into `main` in merge commit `5446ce9`, at Jonathan's request. Includes feat/secret-field-and-helpers.
- Local only; not pushed. Local main differs from GitHub main 180ca95 of the public jmeyer1220/artspeak-admin-ui.
- Tests on merged `main`: PHP lint: 18 files passed. Render tests: 26 passed. Loader tests: 11 passed.
- This merge created no tag or release and installed nothing on any site. Earlier branch notes describe the state when that work was done.
