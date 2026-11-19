/**
 * CreateVotingform.vue: the per-position "skip" (no vote) behaviour. Original intent: the vote bug fix.
 *
 * PROTECTED RULE: a position's selection must never be emitted as "not skipped, no candidates"
 * ({ no_vote: false, candidates: [] }). An empty choice counts as a skip, and skip and candidate selection
 * exclude each other.
 *
 * PBDIGIT-393 rewrite (2026-11-19). The original spec never ran in Vitest. It now runs against today's markup:
 *   - the skip checkbox: `name="no_vote_option"` (removed in 7399090f6) → `#no_vote_<post_id>`;
 *   - the candidate checkboxes: `name="President"` → `#candidate-<candidacy_id>`;
 *   - the original exact emission counts (1, then 2) were incidental to the old implementation. Today one
 *     action emits the same state up to three times: the change handler, then the `noVoteSelected` and
 *     `selected` watchers. The tests now check the PROTECTED RULE on EVERY emission (stronger) and the
 *     resulting state on the latest one.
 * Every original test name and behavioural assertion is kept (assertion map: PBDIGIT-393).
 * Note: no controller renders the page that uses this component (`Pages/Vote/Create.vue`) by the search done;
 * the live ballot is `Pages/Vote/CreateVotingPage.vue` (see CreateVotingPage.spec.js).
 */
import { mount } from '@vue/test-utils';
import { createI18n } from 'vue-i18n';
import CreateVotingform from '@/Pages/Vote/CreateVotingform.vue';

// the component uses $t and $i18n.locale; keys render as themselves
const i18n = createI18n({ legacy: false, globalInjection: true, locale: 'en', missingWarn: false, fallbackWarn: false, messages: { en: {} } });

const SKIP = '#no_vote_2021_01';
const CANDIDATE_100 = '#candidate-100';

describe('CreateVotingform.vue - Vote Bug Fix', () => {
    let wrapper;

    const mockPost = {
        post_id: '2021_01',
        name: 'President',
        nepali_name: 'अध्यक्ष',
        required_number: 1
    };

    const mockCandidates = [
        { candidacy_id: 100, user: { name: 'John Doe', user_id: 'user_100' }, disabled: false },
        { candidacy_id: 101, user: { name: 'Jane Smith', user_id: 'user_101' }, disabled: false }
    ];

    const emissions = () => (wrapper.emitted('add_selected_candidates') || []).map(e => e[0]);
    const latest = () => emissions()[emissions().length - 1];
    const candidateBoxes = () => wrapper.findAll('input[type="checkbox"][id^="candidate-"]');
    // the rule that must hold for every emission
    const expectNoBugPattern = () => emissions().forEach(e => {
        expect(e.no_vote === false && e.candidates.length === 0, `bug pattern emitted: ${JSON.stringify(e)}`).toBe(false);
    });

    beforeEach(() => {
        wrapper = mount(CreateVotingform, {
            props: { post: mockPost, candidates: mockCandidates },
            global: { plugins: [i18n] }
        });
    });

    afterEach(() => {
        wrapper.unmount();
    });

    test('it emits no_vote true when skip is unchecked without selecting candidates', async () => {
        expect(wrapper.vm.noVoteSelected).toBe(false);
        expect(wrapper.vm.selected).toEqual([]);

        const noVoteCheckbox = wrapper.get(SKIP);
        await noVoteCheckbox.setValue(true);
        expect(wrapper.vm.noVoteSelected).toBe(true);
        expect(emissions().length).toBeGreaterThan(0);
        expect(latest().no_vote).toBe(true);
        expect(latest().candidates).toEqual([]);
        const afterSkip = emissions().length;

        // change of mind: un-skip without choosing anyone
        await noVoteCheckbox.setValue(false);
        expect(wrapper.vm.noVoteSelected).toBe(false);
        expect(wrapper.vm.selected).toEqual([]);
        expect(emissions().length).toBeGreaterThan(afterSkip);   // the change was reported

        // the bug fix: an empty, un-skipped choice is reported as a skip, never as { no_vote: false, [] }
        const second = latest();
        expect(second.no_vote).toBe(true);
        expect(second.candidates).toEqual([]);
        expect(second.post_id).toBe('2021_01');
        expect(second.post_name).toBe('President');
        expect(second.required_number).toBe(1);
        expectNoBugPattern();
    });

    test('it emits no_vote true when skip checkbox is clicked', async () => {
        await wrapper.get(SKIP).setValue(true);

        expect(emissions().length).toBeGreaterThan(0);
        emissions().forEach(e => {               // every report after skipping says "skipped, nobody chosen"
            expect(e.no_vote).toBe(true);
            expect(e.candidates).toEqual([]);
        });
    });

    test('it emits no_vote false when candidate is selected', async () => {
        await wrapper.get(CANDIDATE_100).setValue(true);
        await wrapper.vm.$nextTick();

        expect(latest().no_vote).toBe(false);
        expect(latest().candidates).toHaveLength(1);
        expect(latest().candidates[0].candidacy_id).toBe(100);
        expectNoBugPattern();
    });

    test('it auto-fixes to no_vote true when all candidates are deselected', async () => {
        const box = wrapper.get(CANDIDATE_100);
        await box.setValue(true);
        await wrapper.vm.$nextTick();
        expect(latest().no_vote).toBe(false);
        expect(latest().candidates).toHaveLength(1);

        await box.setValue(false);
        await wrapper.vm.$nextTick();

        expect(latest().no_vote).toBe(true);
        expect(latest().candidates).toEqual([]);
        expectNoBugPattern();
    });

    test('it allows voting after unchecking skip', async () => {
        const noVoteCheckbox = wrapper.get(SKIP);
        await noVoteCheckbox.setValue(true);
        await noVoteCheckbox.setValue(false);

        await wrapper.get(CANDIDATE_100).setValue(true);
        await wrapper.vm.$nextTick();

        expect(latest().no_vote).toBe(false);
        expect(latest().candidates).toHaveLength(1);
        expectNoBugPattern();
    });

    test('it disables candidate checkboxes when skip is selected', async () => {
        await wrapper.get(SKIP).setValue(true);
        await wrapper.vm.$nextTick();

        expect(candidateBoxes()).toHaveLength(2);
        candidateBoxes().forEach(checkbox => {
            expect(checkbox.element.disabled).toBe(true);
        });
    });

    test('it re-enables candidate checkboxes when skip is unchecked', async () => {
        const noVoteCheckbox = wrapper.get(SKIP);
        await noVoteCheckbox.setValue(true);
        await wrapper.vm.$nextTick();
        await noVoteCheckbox.setValue(false);
        await wrapper.vm.$nextTick();

        expect(candidateBoxes()).toHaveLength(2);
        candidateBoxes().forEach(checkbox => {
            expect(checkbox.element.disabled).toBe(false);
        });
    });

    test('it prevents production bug pattern from occurring', async () => {
        // 1. skip  2. un-skip (change of mind)  3. submit without choosing anyone
        const noVoteCheckbox = wrapper.get(SKIP);
        await noVoteCheckbox.setValue(true);
        await noVoteCheckbox.setValue(false);

        const finalEmission = latest();
        if (finalEmission.candidates.length === 0) {
            expect(finalEmission.no_vote).toBe(true);
        } else {
            expect(finalEmission.no_vote).toBe(false);
        }
        const hasBugPattern = finalEmission.no_vote === false && finalEmission.candidates.length === 0;
        expect(hasBugPattern).toBe(false);
        expectNoBugPattern();                     // and in no intermediate emission either
    });

    test('it handles rapid skip checkbox toggling', async () => {
        const noVoteCheckbox = wrapper.get(SKIP);
        await noVoteCheckbox.setValue(true);
        await noVoteCheckbox.setValue(false);
        await noVoteCheckbox.setValue(true);
        await noVoteCheckbox.setValue(false);
        await wrapper.vm.$nextTick();

        expect(wrapper.vm.noVoteSelected).toBe(false);
        expect(wrapper.vm.selected).toEqual([]);
        expect(latest().no_vote).toBe(true);
        expect(latest().candidates).toEqual([]);
        expectNoBugPattern();
    });
});
