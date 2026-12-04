# LX Landing Page Rework Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rework the Luxury Elite homepage into a clear, welcoming landing page aligned with the current reform era and verified LX information.

**Architecture:** Keep the work in the existing Laravel Blade homepage, its current data/controller path, and focused feature tests. Use compact editorial copy, management portrait cards, a sourced chronological achievement section, and a modest partner block; do not add a dependency or invent missing biographies, results, dates, or imagery.

**Tech Stack:** Laravel Blade, existing Tailwind CDN/CSS, PHPUnit feature tests.

**Spec:** User requirements in chat (2026-12-05).

## Global Constraints

- Preserve every nickname exactly, including case and the `lx` suffix for each nickname.
- Management cards use the order PHOTO → NICKNAME → ROLE.
- Only present achievements, partnership claims, and history that have been confirmed; leave unknown details unasserted.
- The current partner is Elite E-Sport (Delta Force); Alter Ego × Elite is historical context and must not imply a current partnership.
- Keep the current repo's dependencies and page architecture; do not code until the user explicitly approves the plan and supplies requested content/assets.

## Review Focus

- Nickname suffix/casing or role assignment gets altered — assert the exact roster data.
- Existing member cards leak into the management section — verify homepage section shows management only.
- Unverified TBX-to-LX milestones appear as fact — verify each achievement against user-provided/source material.
- Partnership history is worded as current — test rendered current partner and label historical item clearly.
- Long slogan and card labels overflow on mobile — verify responsive layout at narrow viewport.

---

## Homepage Sections and Content Direction

1. **Hero:** Simplify the headline to a short brand line, with supporting slogan “Precision is Our Luxury. With Luxury Elite, We Rise.” kept as restrained secondary copy rather than a long, oversized headline. Keep the current intro behavior unless the user asks to revisit it.
2. **Pengurus LX:** Replace the landing-page roster preview with management introduction cards, each laid out PHOTO → NICK → JABATAN. Preserve the exact nicknames below, appending `lx` exactly as instructed:
   - Leader — `IronFistlx`
   - DIV SOCMED — `Ravenixlx`, `Lylithlx`, `Chalx`
   - DIV RECRUITMENT MEMBER — `Rimuru lx`, `Xualx` (confirm whether the first `lx` suffix should be separated; don't normalize before confirmation)
   - DIV PUBLIC RELATION — `iRzellllx`, `Tufflx`
   - DIV LADIES MANAGEMENT — `Kesilx`
   - DIV OPERATION MANAGEMENT — `ASBAKlx`
   - PENASIHAT — `Asalx`
   Portraits have been supplied under `_main_app/public/images/Pengurus/`; filenames appear to map to the named members, but confirm the `Iron Fist.png` → `IronFist` spelling and case-sensitive nickname display before implementation. Files: `Asa.png`, `Asbak.png`, `Cha.png`, `Iron Fist.png`, `iRzell.png`, `Kesi.png`, `Lylith.png`, `Ravenix.png`, `Rimuru.png`, `Tuff.png`, `Xua.png`. Keep their current file names unless a reviewed asset audit requires otherwise.
3. **Pencapaian LX:** A chronological section covering the organization's path from TBX to LX. Treat the timeline and each result as pending until the user provides verified names, dates, events, and outcomes.
4. **Sponsor & Partnership:** Present Elite E-Sport (Delta Force) as current partner. Place Alter Ego × Elite in a separately labeled historical note only if the user confirms exact dates and relationship; do not conflate Alter Ego Elite with Team Elite E-Sport.
5. **Close/CTA:** Preserve clear navigation and join/contact calls to action.

## Implementation Tasks (after user approval and required content/assets)

### Task 1: Confirm editorial data

**Files:** no code changes.

- [ ] Receive concise hero headline preference or approve a proposed short headline; retain the slogan as supporting copy.
- [ ] Confirm exact nickname spellings/suffix formatting, in particular `Rimuru`, `iRzelll`, and whether suffix is concatenated.
- [ ] Receive portraits and owner mapping, or approve text-only cards until assets arrive.
- [ ] Receive sourced TBX→LX milestone list and dates/results.
- [ ] Confirm wording/URL/logo use for Elite E-Sport and historical Alter Ego × Elite mention.

**Acceptance:** Every displayed personal name, role, milestone, and partnership statement has explicit user confirmation or a supplied source.

### Task 2: Add failing homepage feature assertions

**Files:**
- Modify: `_main_app/tests/Feature/PublicPagesTest.php`

- [ ] Assert the homepage shows the management-section title and exact confirmed nicknames/roles, and no longer presents the old player roster as the landing management section.
- [ ] Assert the confirmed milestones and current partner; assert historical partnership is distinct if included.
- [ ] Run the focused test and confirm it fails before implementation.

### Task 3: Implement the homepage sections

**Files:**
- Modify: `_main_app/resources/views/home.blade.php`
- Modify the existing controller/view data path only if required for supplied portrait assets.

- [ ] Shorten the hero hierarchy; present the slogan as supporting copy.
- [ ] Replace the visible roster preview with management cards in PHOTO → NICK → ROLE order.
- [ ] Add a compact chronological TBX-to-LX achievements section using only confirmed entries.
- [ ] Add current Elite E-Sport partnership section and separately labeled historical context only if confirmed.
- [ ] Keep responsive behavior accessible and avoid new packages or abstractions.

### Task 4: Verify and ship

- [ ] Run focused PHPUnit tests, PHP lint, and `git diff --check`.
- [ ] Inspect the changed page at desktop and mobile sizes; verify image/name matching and overflow.
- [ ] Update project docs with final confirmed content and decisions.
- [ ] Commit and push only the approved homepage implementation and related tests/docs; verify remote HEAD matches local HEAD.

**Expected checks:** focused PHPUnit test passes; all touched PHP files lint cleanly; `git diff --check` exits 0; manual responsive review confirms readable layout and correct image/name mapping.

## Pending Content / Decisions

- A short hero headline that doesn't repeat the supporting slogan.
- Exact visible spelling/spacing for `Rimuru` and suffix `lx` across every nickname.
- Management portrait files and identity-to-file mapping.
- TBX-to-LX chronology with verifiable dates and achievements.
- Current Elite E-Sport official display name/link/logo and whether historical Alter Ego × Elite should appear.
