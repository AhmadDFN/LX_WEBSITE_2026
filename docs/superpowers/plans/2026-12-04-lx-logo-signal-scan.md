# LX Hero Logo Gold Particle Reveal

**Goal:** Apply a one-time gold particle-inspired reveal to the main homepage LX logo.

**Implementation:** The approved HTML reference was distilled into a CSS-only reveal using masked gold particle textures and a brief logo opacity/brightness/scale entrance. No entry gate, audio, replay controls, canvas loop, or continuously moving bokeh was added. The static blurred background logo, navbar logo, footer logo, and non-home pages remain unchanged. `prefers-reduced-motion` disables the reveal and leaves the logo visible.

**Files:** `_main_app/resources/views/home.blade.php` and `_main_app/resources/views/layouts/app.blade.php`.

**Verification:** Both Blade files pass `php -l`; scoped `git diff --check` passes. Full `php artisan test`: 17 tests, 14 passed, 3 failed on existing content/access assertions (home expects “LX Warfare Battalion”; management and matches page assertions also mismatch rendered content). A browser-tool check timed out; local HTTP returned 500, so visual render is not verified. No dependency added.

**Status:** Implemented on `main`; deployment not performed.
