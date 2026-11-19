/**
 * CreateVotingPage.vue (the live ballot page, rendered by VoteController): per-position validation.
 * Original intent: the validation bug fix.
 *
 * PROTECTED RULES:
 *   (1) a position that is neither skipped nor given a candidate is rejected, naming that position;
 *   (2) a skipped position is valid with no candidates; a position with its candidates is valid;
 *   (3) positions are validated independently (national and regional alike);
 *   (4) the vote can't be submitted while any position is invalid;
 *   (5) the vote sent to the server never contains { no_vote: false, candidates: [] };
 *   (6) the error message names the position and tells the voter to select a candidate or Skip.
 *
 * PBDIGIT-393 rewrite (2026-11-19). The original spec never ran in Vitest and described an older page API
 * (`form.national_selected_candidates`, `validateVoteData()`, `validationSummary`). Today the page keeps
 * per-position state (`selectedCandidates`, `noVoteSelections`), changed by its own handlers `toggleCandidate` /
 * `toggleNoVote`, checks with `validateAllPosts()`, gates submission with `canSubmit` and builds the payload with
 * `buildVoteData()`. Every original test name and behavioural assertion is kept (assertion map: PBDIGIT-393).
 *
 * Fixtures use exact counts only (select exactly `required_number`), so no assertion depends on the open
 * "exactly N vs up to N" question (PBDIGIT-396).
 * KNOWN RED: the two message-guidance assertions (rule 6) fail. Today's message is "No selection for: <post>",
 * without guidance to select or Skip. Reported as PBDIGIT-396 finding F-2; not weakened.
 */
import { mount } from '@vue/test-utils';
import { vi } from 'vitest';
import { createI18n } from 'vue-i18n';
import CreateVotingPage from '@/Pages/Vote/CreateVotingPage.vue';

// the page uses $t; keys render as themselves
const i18n = createI18n({ legacy: false, globalInjection: true, locale: 'en', missingWarn: false, fallbackWarn: false, messages: { en: {} } });

const post = (post_id, name, required_number, candidates = []) => ({ post_id, name, required_number, candidates });
const cand = (candidacy_id, name) => ({ candidacy_id, user: { name } });

describe('CreateVotingPage.vue - Validation Bug Fix (TDD)', () => {
    let wrapper;

    const mountPage = ({ national = [], regional = [] } = {}) => mount(CreateVotingPage, {
        props: {
            national_posts: national,
            regional_posts: regional,
            user_id: 19,
            user_name: 'Test User',
            user_region: 'TestRegion',
            useSlugPath: false,
            slug: null,
        },
        global: {
            plugins: [i18n],
            mocks: { route: (name) => `/mocked/${name}` },
            stubs: {
                ElectionLayout: { template: '<div><slot /></div>' },
                WorkflowStepIndicator: true,
                VoteSummary: true,
                PostSection: true,
                ConfirmationModal: true,
            },
        },
    });

    // the page's own handlers, as the post cards call them
    const findPost = (name) => wrapper.vm.allPosts.find(p => p.name === name);
    const choose = (postName, candidacyId) => {
        const p = findPost(postName);
        wrapper.vm.toggleCandidate(p, p.candidates.find(c => c.candidacy_id === candidacyId));
    };
    const skip = (postName) => wrapper.vm.toggleNoVote(findPost(postName));
    const issues = () => wrapper.vm.validateAllPosts().map(e => e.msg);
    const builtEntries = () => {
        const v = wrapper.vm.buildVoteData();
        return [...v.national_selected_candidates, ...v.regional_selected_candidates];
    };
    const expectNoBugPatternInPayload = () => builtEntries().forEach(e => {
        expect(e.no_vote === false && e.candidates.length === 0, `bug pattern in payload: ${JSON.stringify(e)}`).toBe(false);
    });

    beforeEach(() => {
        vi.stubEnv('VITE_SELECT_ALL_REQUIRED', 'no');
        try { localStorage.clear(); } catch { /* no storage */ }
    });

    afterEach(() => {
        wrapper?.unmount();
        vi.unstubAllEnvs();
    });

    test('[RED] it should reject submission when no candidates selected and no_vote is false', () => {
        wrapper = mountPage({ national: [post('2021_01', 'President', 1, [cand(100, 'John Doe'), cand(101, 'Jane Smith')])] });
        wrapper.vm.form.agree_button = true;

        expect(issues().length).toBeGreaterThan(0);              // isValid === false
        expect(issues()[0]).toMatch(/\bselect\b/i);               // tells the voter to select a candidate …
        expect(issues()[0]).toMatch(/skip/i);                     // … or Skip (KNOWN RED, PBDIGIT-396 F-2)
        expectNoBugPatternInPayload();
    });

    test('[RED] it should reject when multiple positions have empty candidates without no_vote', () => {
        wrapper = mountPage({ national: [
            post('2021_01', 'President', 1, [cand(100, 'John Doe')]),
            post('2021_02', 'National Delegate', 3, [cand(200, 'Alice'), cand(201, 'Bob'), cand(202, 'Carol')]),
        ] });
        wrapper.vm.form.agree_button = true;

        expect(issues().length).toBe(2);
        expect(issues()[0]).toContain('President');
        expect(issues()[1]).toContain('National Delegate');
    });

    test('[GREEN] it should accept when no_vote is true with empty candidates', () => {
        wrapper = mountPage({ national: [post('2021_01', 'President', 1, [cand(100, 'John Doe')])] });
        skip('President');
        wrapper.vm.form.agree_button = true;

        expect(issues()).toEqual([]);                             // isValid === true, 0 issues
        expect(builtEntries()).toEqual([expect.objectContaining({ post_name: 'President', no_vote: true, candidates: [] })]);
    });

    test('[GREEN] it should accept when candidates are selected', () => {
        wrapper = mountPage({ national: [post('2021_01', 'President', 1, [cand(100, 'John Doe'), cand(101, 'Jane Smith')])] });
        choose('President', 100);
        wrapper.vm.form.agree_button = true;

        expect(issues()).toEqual([]);
        const [entry] = builtEntries();
        expect(entry.no_vote).toBe(false);
        expect(entry.candidates.map(c => c.candidacy_id)).toEqual([100]);
    });

    test('[RED] it should reject regional positions with empty candidates and no_vote false', () => {
        wrapper = mountPage({ national: [], regional: [post('2021_10', 'Regional Chair', 1, [cand(300, 'Dana')])] });
        wrapper.vm.form.agree_button = true;

        expect(issues().length).toBeGreaterThan(0);
        expect(issues()[0]).toContain('Regional Chair');
        expectNoBugPatternInPayload();
    });

    test('[RED] it should disable submit button when validation fails', async () => {
        wrapper = mountPage({ national: [post('2021_01', 'President', 1, [cand(100, 'John Doe')])] });
        wrapper.vm.form.agree_button = true;
        await wrapper.vm.$nextTick();

        expect(wrapper.vm.canSubmit).toBe(false);
        expect(issues().length).toBeGreaterThan(0);               // validationSummary.hasIssues === true

        // control: the same page becomes submittable once the position is valid
        choose('President', 100);
        await wrapper.vm.$nextTick();
        expect(wrapper.vm.canSubmit).toBe(true);
    });

    test('[RED] it should validate each position independently', () => {
        wrapper = mountPage({ national: [
            post('2021_01', 'President', 1, [cand(100, 'John Doe')]),
            post('2021_02', 'VP', 1, [cand(110, 'Eve')]),
            post('2021_03', 'Secretary', 1, [cand(120, 'Finn')]),
        ] });
        choose('President', 100);        // valid vote
        /* VP: neither chosen nor skipped */
        skip('Secretary');               // valid skip
        wrapper.vm.form.agree_button = true;

        expect(issues().length).toBe(1);                          // only VP
        expect(issues()[0]).toContain('VP');
    });

    test('[GREEN] it should provide helpful error message', () => {
        wrapper = mountPage({ national: [post('2021_01', 'President', 1, [cand(100, 'John Doe')])] });
        wrapper.vm.form.agree_button = true;

        const errorMessage = issues()[0];
        expect(errorMessage).toContain('President');
        expect(errorMessage).toMatch(/\bselect\b/i);              // KNOWN RED, PBDIGIT-396 F-2
        expect(errorMessage).toMatch(/skip/i);                    // KNOWN RED, PBDIGIT-396 F-2
    });

    test('[RED] it should catch the exact production bug pattern', () => {
        wrapper = mountPage({ national: [post('2021_02', 'National Deligate', 3, [cand(200, 'Alice'), cand(201, 'Bob'), cand(202, 'Carol')])] });
        wrapper.vm.form.agree_button = true;

        expect(issues().length).toBeGreaterThan(0);               // MUST be caught
        expect(wrapper.vm.canSubmit).toBe(false);
        expectNoBugPatternInPayload();                            // and never sent
    });
});
