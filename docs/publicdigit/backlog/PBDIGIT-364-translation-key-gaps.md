# PBDIGIT-364: 150 translation keys are missing in 7 locale folders

**Status:** OPEN (2026-11-16) · **step 1 (voter import page) DONE 2026-11-16** (F1-3); 6 folders remain · **Context:** frontend localisation (baseline rule L-2) · **Kind:** missing or untranslated text · **Found by:** Session B, PBDIGIT-361 step 8 (A4)

## Finding (verified)
86 of 93 locale folders have identical keys in en, de and np. These 7 do not:

| Folder (`resources/js/locales/…`) | Missing |
|---|---|
| root `{en,de,np}.json` | de 5, np 5 (`common.note`, `pages.voting.regional_posts.*`) |
| `pages/Code/CreateCode` | en 1, de 1, np 1 (`submit_button_secondary` vs `submit_button_nepali`) |
| `pages/Elections/Voters/Import` | en 2, de 4, np 4 (**renamed in en only**: `columns`/`note` → `*_election_only`/`*_full_membership`) |
| `pages/Security` | np 20 |
| `pages/Tutorials/ElectionJourney` | np 5 |
| `pages/Vote/DemoVote/Guide` | de 26, np 26 |
| `pages/Welcome` | en 12, de 13, np 25 |

The exact keys are in `tests/js/Architecture/known-frontend-gaps.json` → `locale`.

## Why it matters
- **German and Nepali users see a key name or a fallback.** On the voter import page, the info panel texts were renamed in English only, so in de/np the page shows keys.
- None of these gaps were caused by PBDIGIT-361.

## Plan (proposed, one folder per commit)
1. **First, the import page:** it's a real bug. Rename the de/np keys to the new names and translate. Check which names the page uses.
2. Root `regional_posts`, `CreateCode`, `Welcome`: check which keys the pages actually use. Remove the unused ones and translate the rest.
3. `Security`, `DemoVote/Guide`, `ElectionJourney`: translation work (de, np).
4. **Nepali needs a native speaker's check** before release.

After each folder, the register shrinks. The guard forces that.

## Progress
- 2026-11-16: **step 1 DONE, voter import page** (plan F1-3).
  - **The bug:** `Pages/Elections/Voters/Import.vue` reads `info_panel.columns_full_membership` / `columns_election_only` and `note_full_membership` / `note_election_only`. These were split by mode in English only (`527925a4e`). In de and np the column list and the note were **empty**, so in election-only mode a German or Nepali organiser didn't learn that `firstname` and `lastname` are required.
  - **The fix:** de and np now have the four mode keys. The old `columns`/`note` translations moved **unchanged** to the `*_full_membership` keys, so their meaning is kept. The election-only texts are new: column names stay as the literal CSV headers, as in English; the note is translated.
  - **Tests:**
    - spec `Pages/Elections/Voters/Import.spec.js`: 7 tests (both modes × en/de/np, plus "the page's keys = the locale keys"); RED 5 → GREEN 7;
    - a deliberate bug (one de key renamed) was caught by 3 tests;
    - debt register shrunk (−10 entries; the folder is gone from `known-frontend-gaps.json`).
  - **Checks:** suite 365 pass / 4 fail (the known Election baseline); design check 91; build succeeds. Headless Firefox (synthetic preview): 375 px de election-only, 768 px np election-only, 1280 px de full membership; all render the columns and the note.
  - **Nepali:** the new election-only note needs a native speaker's check.
  - **Found, not changed:** in `Import.vue` the `aside` `aria-label` "File format information" is hard-coded English, and the 📋 emoji isn't `aria-hidden`.

## Guard
`tests/js/Architecture/LocaleKeyCompleteness.spec.js` fails on any new gap, and on a fixed gap that is still listed.

## Traceability
PBDIGIT-361 step 8 (A4) · baseline L-2 · guide `developer_guide/frontend/01`.
