# PBDIGIT-364: 150 translation keys are missing in 7 locale folders

**Status:** OPEN (2026-11-16) · **Context:** frontend localisation (baseline rule L-2) · **Kind:** missing or untranslated text · **Found by:** Session B, PBDIGIT-361 step 8 (A4)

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

## Guard
`tests/js/Architecture/LocaleKeyCompleteness.spec.js` fails on any new gap, and on a fixed gap that is still listed.

## Traceability
PBDIGIT-361 step 8 (A4) · baseline L-2 · guide `developer_guide/frontend/01`.
