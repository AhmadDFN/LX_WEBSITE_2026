# LX Particle Intro to Navbar Handoff

**Goal:** Turn the attached gold-particle logo reveal into a one-time full-screen intro that resolves into the LX navbar logo.

**Implementation:** Homepage-only overlay reuses `images/logo-lx.png`, reveals a masked gold-particle shimmer, then animates the same mark toward the measured navbar logo position. The navbar target appears as the handoff completes. A focused, keyboard-accessible Skip intro button dismisses the overlay; `prefers-reduced-motion` bypasses it. `sessionStorage` prevents replay in the same tab. No audio, gate, looping particles, or dependencies. The prior hero-only reveal was removed; footer, background hero mark, and non-home pages remain unchanged.

**Files:** `_main_app/resources/views/layouts/app.blade.php`, `_main_app/resources/views/home.blade.php`, `_main_app/tests/Feature/PublicPagesTest.php`.

**Verification:** Focused feature test passes (1 test, 6 assertions). Both Blade files pass `php -l`. Full PHPUnit suite: 18 tests, 15 pass, 3 fail in pre-existing content/access assertions (`AuthAndRbacTest::test_staff_roles_can_access_management_sector`, `PublicPagesTest::test_home_page_returns_successful_response`, and `PublicPagesTest::test_matches_page_returns_successful_response`). Browser check confirms accessible skip, session completion, reduced-motion bypass, and a 390×844 mobile layout ending with the navbar logo visible. Browser harness desktop viewport is 762×428; actual device/browser coverage remains unverified. No dependency added.

**Status:** Implemented on `main`; deployment not performed.
