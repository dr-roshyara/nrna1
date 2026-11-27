
import { createI18n } from 'vue-i18n';
import de from './locales/de.json';
import en from './locales/en.json';
import np from './locales/np.json';

// Import common translations
import commonDe from './locales/common/de.json';
import commonEn from './locales/common/en.json';
import commonNp from './locales/common/np.json';

// Import page-specific translations
import votingStartDe from './locales/pages/voting-start/de.json';
import votingStartEn from './locales/pages/voting-start/en.json';
import votingStartNp from './locales/pages/voting-start/np.json';

import roleSelectionDe from './locales/pages/RoleSelection/de.json';
import roleSelectionEn from './locales/pages/RoleSelection/en.json';
import roleSelectionNp from './locales/pages/RoleSelection/np.json';

import votingElectionDe from './locales/pages/voting-election/de.json';
import votingElectionEn from './locales/pages/voting-election/en.json';
import votingElectionNp from './locales/pages/voting-election/np.json';

import pricingDe from './locales/pages/pricing/de.json';
import pricingEn from './locales/pages/pricing/en.json';
import pricingNp from './locales/pages/pricing/np.json';

// PBDIGIT-355: the read-only Reference Geography explorer
import referenceGeographyDe from './locales/pages/reference-geography/de.json';
import referenceGeographyEn from './locales/pages/reference-geography/en.json';
import referenceGeographyNp from './locales/pages/reference-geography/np.json';

// PBDIGIT-419 S-6d: the claim-redemption page (Identity)
import identityRedeemDe from './locales/pages/identity-redeem/de.json';
import identityRedeemEn from './locales/pages/identity-redeem/en.json';
import identityRedeemNp from './locales/pages/identity-redeem/np.json';

import welcomeDe from './locales/pages/Welcome/de.json';
import welcomeEn from './locales/pages/Welcome/en.json';
import welcomeNp from './locales/pages/Welcome/np.json';

import demoResultDe from './locales/pages/DemoResult/de.json';
import demoResultEn from './locales/pages/DemoResult/en.json';
import demoResultNp from './locales/pages/DemoResult/np.json';

import vereinswahlenDe from './locales/pages/Vereinswahlen/de.json';
import vereinswahlenEn from './locales/pages/Vereinswahlen/en.json';
import vereinswahlenNp from './locales/pages/Vereinswahlen/np.json';

import hybridDe from './locales/pages/Hybrid/de.json';
import hybridEn from './locales/pages/Hybrid/en.json';
import hybridNp from './locales/pages/Hybrid/np.json';

import sicherheitDe from './locales/pages/Sicherheit/de.json';
import sicherheitEn from './locales/pages/Sicherheit/en.json';
import sicherheitNp from './locales/pages/Sicherheit/np.json';

import authDe from './locales/pages/Auth/de.json';
import authEn from './locales/pages/Auth/en.json';
import authNp from './locales/pages/Auth/np.json';

import verifyEmailDe from './locales/pages/Auth/VerifyEmail/de.json';
import verifyEmailEn from './locales/pages/Auth/VerifyEmail/en.json';
import verifyEmailNp from './locales/pages/Auth/VerifyEmail/np.json';

import forgotPasswordDe from './locales/pages/Auth/ForgotPassword/de.json';
import forgotPasswordEn from './locales/pages/Auth/ForgotPassword/en.json';
import forgotPasswordNp from './locales/pages/Auth/ForgotPassword/np.json';

import electionDe from './locales/pages/Election/de.json';
import electionEn from './locales/pages/Election/en.json';
import electionNp from './locales/pages/Election/np.json';

import electionShowDe from './locales/pages/Election/show/de.json';
import electionShowEn from './locales/pages/Election/show/en.json';
import electionShowNp from './locales/pages/Election/show/np.json';

import electionNavigationDe from './locales/pages/ElectionNavigation/de.json';
import electionNavigationEn from './locales/pages/ElectionNavigation/en.json';
import electionNavigationNp from './locales/pages/ElectionNavigation/np.json';

import createCodeDe from './locales/pages/Code/CreateCode/de.json';
import createCodeEn from './locales/pages/Code/CreateCode/en.json';
import createCodeNp from './locales/pages/Code/CreateCode/np.json';

import agreementDe from './locales/pages/Code/Agreement/de.json';
import agreementEn from './locales/pages/Code/Agreement/en.json';
import agreementNp from './locales/pages/Code/Agreement/np.json';

import votingDe from './locales/pages/Voting/de.json';
import votingEn from './locales/pages/Voting/en.json';
import votingNp from './locales/pages/Voting/np.json';

import createVotingPageDe from './locales/pages/createvotingpage/de.json';
import createVotingPageEn from './locales/pages/createvotingpage/en.json';
import createVotingPageNp from './locales/pages/createvotingpage/np.json';

import voteVerifyDe from './locales/pages/VoteVerify/de.json';
import voteVerifyEn from './locales/pages/VoteVerify/en.json';
import voteVerifyNp from './locales/pages/VoteVerify/np.json';

import voteShowVerifyDe from './locales/pages/VoteShowVerify/de.json';
import voteShowVerifyEn from './locales/pages/VoteShowVerify/en.json';
import voteShowVerifyNp from './locales/pages/VoteShowVerify/np.json';

import voteFinalDe from './locales/pages/VoteFinal/de.json';
import voteFinalEn from './locales/pages/VoteFinal/en.json';
import voteFinalNp from './locales/pages/VoteFinal/np.json';

import adminDe from './locales/pages/Admin/de.json';
import adminEn from './locales/pages/Admin/en.json';
import adminNp from './locales/pages/Admin/np.json';

import commissionDe from './locales/pages/Commission/de.json';
import commissionEn from './locales/pages/Commission/en.json';
import commissionNp from './locales/pages/Commission/np.json';

import voteDashboardDe from './locales/pages/Vote/Dashboard/de.json';
import voteDashboardEn from './locales/pages/Vote/Dashboard/en.json';
import voteDashboardNp from './locales/pages/Vote/Dashboard/np.json';

import voteDemoCreateDe from './locales/pages/Vote/DemoVote/Create/de.json';
import voteDemoCreateEn from './locales/pages/Vote/DemoVote/Create/en.json';
import voteDemoCreateNp from './locales/pages/Vote/DemoVote/Create/np.json';

import voteDemoThankYouDe from './locales/pages/Vote/DemoVote/ThankYou/de.json';
import voteDemoThankYouEn from './locales/pages/Vote/DemoVote/ThankYou/en.json';
import voteDemoThankYouNp from './locales/pages/Vote/DemoVote/ThankYou/np.json';

import voteDemoPublicResultDe from './locales/pages/Vote/DemoVote/PublicResult/de.json';
import voteDemoPublicResultEn from './locales/pages/Vote/DemoVote/PublicResult/en.json';
import voteDemoPublicResultNp from './locales/pages/Vote/DemoVote/PublicResult/np.json';

import voteDemoGuideDe from './locales/pages/Vote/DemoVote/Guide/de.json';
import voteDemoGuideEn from './locales/pages/Vote/DemoVote/Guide/en.json';
import voteDemoGuideNp from './locales/pages/Vote/DemoVote/Guide/np.json';

import welcomeDashboardDe from './locales/pages/Welcome/Dashboard/de.json';
import welcomeDashboardEn from './locales/pages/Welcome/Dashboard/en.json';
import welcomeDashboardNp from './locales/pages/Welcome/Dashboard/np.json';

import organisationDe from './locales/pages/Dashboard/organisation/de.json';
import organisationEn from './locales/pages/Dashboard/organisation/en.json';
import organisationNp from './locales/pages/Dashboard/organisation/np.json';

import organisationShowDe from './locales/pages/Organisation/de.json';
import organisationShowEn from './locales/pages/Organisation/en.json';
import organisationShowNp from './locales/pages/Organisation/np.json';

import organisationShowPageDe from './locales/pages/Organisations/Show/de.json';
import organisationShowPageEn from './locales/pages/Organisations/Show/en.json';
import organisationShowPageNp from './locales/pages/Organisations/Show/np.json';

import securityDe from './locales/pages/Security/de.json';
import securityEn from './locales/pages/Security/en.json';
import securityNp from './locales/pages/Security/np.json';

import votingSecurityDe from './locales/pages/VotingSecurity/de.json';
import votingSecurityEn from './locales/pages/VotingSecurity/en.json';
import votingSecurityNp from './locales/pages/VotingSecurity/np.json';

import trustSignalsDe from './locales/pages/Dashboard/trust_signals/de.json';
import trustSignalsEn from './locales/pages/Dashboard/trust_signals/en.json';
import trustSignalsNp from './locales/pages/Dashboard/trust_signals/np.json';

import voterImportTutorialDe from './locales/pages/Elections/Voters/ImportTutorial/de.json';
import voterImportTutorialEn from './locales/pages/Elections/Voters/ImportTutorial/en.json';
import voterImportTutorialNp from './locales/pages/Elections/Voters/ImportTutorial/np.json';

import memberImportTutorialDe from './locales/pages/Organisations/Members/ImportTutorial/de.json';
import memberImportTutorialEn from './locales/pages/Organisations/Members/ImportTutorial/en.json';
import memberImportTutorialNp from './locales/pages/Organisations/Members/ImportTutorial/np.json';

import committeeDe from './locales/pages/Committee/de.json';
import committeeEn from './locales/pages/Committee/en.json';
import committeeNp from './locales/pages/Committee/np.json';

import committeeMembersDe from './locales/committee/members/de.json';
import committeeMembersEn from './locales/committee/members/en.json';
import committeeMembersNp from './locales/committee/members/np.json';

import organisationCreateTutorialDe from './locales/pages/OrganisationCreateTutorial/de.json';
import organisationCreateTutorialEn from './locales/pages/OrganisationCreateTutorial/en.json';
import organisationCreateTutorialNp from './locales/pages/OrganisationCreateTutorial/np.json';

import governanceLevelsDe from './locales/pages/GovernanceLevels/de.json';
import governanceLevelsEn from './locales/pages/GovernanceLevels/en.json';
import governanceLevelsNp from './locales/pages/GovernanceLevels/np.json';

import governanceLevelsTutorialDe from './locales/pages/GovernanceLevelsTutorial/de.json';
import governanceLevelsTutorialEn from './locales/pages/GovernanceLevelsTutorial/en.json';
import governanceLevelsTutorialNp from './locales/pages/GovernanceLevelsTutorial/np.json';

import geoUnitsDe from './locales/pages/GeoUnits/de.json';
import geoUnitsEn from './locales/pages/GeoUnits/en.json';
import geoUnitsNp from './locales/pages/GeoUnits/np.json';

import electionArchitectureDe from './locales/pages/ElectionArchitecture/de.json';
import electionArchitectureEn from './locales/pages/ElectionArchitecture/en.json';
import electionArchitectureNp from './locales/pages/ElectionArchitecture/np.json';

import tutorialHubDe from './locales/pages/TutorialHub/de.json';
import tutorialHubEn from './locales/pages/TutorialHub/en.json';
import tutorialHubNp from './locales/pages/TutorialHub/np.json';

import electionSubmitForApprovalDe from './locales/pages/Election/SubmitForApproval/de.json';
import electionSubmitForApprovalEn from './locales/pages/Election/SubmitForApproval/en.json';
import electionSubmitForApprovalNp from './locales/pages/Election/SubmitForApproval/np.json';

// Get locale from multiple sources in priority order
function getInitialLocale() {
  // 1. Check for server-provided locale (from Inertia props - highest priority)
  // This will be injected via window variable by app.js
  if (typeof window !== 'undefined' && window.__initialLocale) {
    const serverLocale = window.__initialLocale;
    if (['de', 'en', 'np'].includes(serverLocale)) {
      return serverLocale;
    }
  }

  // 2. Check localStorage first (user's saved preference)
  if (typeof localStorage !== 'undefined') {
    const saved = localStorage.getItem('preferred_locale');
    if (saved && ['de', 'en', 'np'].includes(saved)) {
      return saved;
    }
  }

  // 3. Check environment variable (Vite)
  const envLocale = import.meta.env.VITE_DEFAULT_LOCALE || 'de';
  if (['de', 'en', 'np'].includes(envLocale)) {
    return envLocale;
  }

  // 4. Default to German
  return 'de';
}

const initialLocale = getInitialLocale();

// Merge page-specific translations with core translations
const messages = {
  de: {
    ...de,
    ...commonDe,
    // Dashboard welcome page translations (root level for direct access)
    ...welcomeDashboardDe,
    // Trust signals translations (root level for direct access)
    ...trustSignalsDe,
    organisation: organisationDe,
    organisations: {
      demo: organisationShowPageDe.demo,
    },
    modals: organisationShowPageDe.modals,
    pages: {
      'voting-start': votingStartDe,
      'role-selection': roleSelectionDe,
      'voting-election': votingElectionDe,
      pricing: pricingDe,
      'reference-geography': referenceGeographyDe,
      'identity-redeem': identityRedeemDe,
      welcome: welcomeDe,
      'demo-result': demoResultDe,
      vereinswahlen: vereinswahlenDe,
      hybrid: hybridDe,
      sicherheit: sicherheitDe,
      auth: authDe,
      'verify-email': verifyEmailDe,
      'forgot-password': forgotPasswordDe,
      election: electionDe,
      'election-show': electionShowDe,
      'election-submit-for-approval': electionSubmitForApprovalDe,
      'election-navigation': electionNavigationDe,
      'code-create': createCodeDe,
      'code-agreement': agreementDe,
      voting: { ...votingDe, ...createVotingPageDe },
      'vote-verify': voteVerifyDe,
      'vote-show-verify': voteShowVerifyDe,
      'vote-final': voteFinalDe,
      'admin': adminDe,
      'commission': commissionDe,
      'vote-dashboard': voteDashboardDe,
      'welcome-dashboard': welcomeDashboardDe,
      'organisation-show': { ...organisationShowDe, ...organisationShowPageDe },
      security: securityDe,
      votingSecurity: votingSecurityDe,
      'Vote': {
        'DemoVote': {
          'Create': voteDemoCreateDe,
          'ThankYou': voteDemoThankYouDe,
          'PublicResult': voteDemoPublicResultDe,
          'Guide': voteDemoGuideDe,
        }
      },
      'voter-import-tutorial': voterImportTutorialDe,
      'member-import-tutorial': memberImportTutorialDe,
      committee: { ...committeeDe, ...committeeMembersDe.committee },
      'organisation-create-tutorial': organisationCreateTutorialDe,
      'governance-levels': governanceLevelsDe,
      'geo-units': geoUnitsDe,
      'election-architecture': electionArchitectureDe,
      'tutorial-hub': tutorialHubDe,
    },
    // Governance Levels Tutorial (flat-spreaded for root-level $t() access)
    ...governanceLevelsTutorialDe,
  },
  en: {
    ...en,
    ...commonEn,
    // Dashboard welcome page translations (root level for direct access)
    ...welcomeDashboardEn,
    // Trust signals translations (root level for direct access)
    ...trustSignalsEn,
    organisation: organisationEn,
    organisations: {
      demo: organisationShowPageEn.demo,
    },
    modals: organisationShowPageEn.modals,
    pages: {
      'voting-start': votingStartEn,
      'role-selection': roleSelectionEn,
      'voting-election': votingElectionEn,
      pricing: pricingEn,
      'reference-geography': referenceGeographyEn,
      'identity-redeem': identityRedeemEn,
      welcome: welcomeEn,
      'demo-result': demoResultEn,
      vereinswahlen: vereinswahlenEn,
      hybrid: hybridEn,
      sicherheit: sicherheitEn,
      auth: authEn,
      'verify-email': verifyEmailEn,
      'forgot-password': forgotPasswordEn,
      election: electionEn,
      'election-show': electionShowEn,
      'election-submit-for-approval': electionSubmitForApprovalEn,
      'election-navigation': electionNavigationEn,
      'code-create': createCodeEn,
      'code-agreement': agreementEn,
      voting: { ...votingEn, ...createVotingPageEn },
      'vote-verify': voteVerifyEn,
      'vote-show-verify': voteShowVerifyEn,
      'vote-final': voteFinalEn,
      'admin': adminEn,
      'commission': commissionEn,
      'vote-dashboard': voteDashboardEn,
      'welcome-dashboard': welcomeDashboardEn,
      'organisation-show': { ...organisationShowEn, ...organisationShowPageEn },
      security: securityEn,
      votingSecurity: votingSecurityEn,
      'Vote': {
        'DemoVote': {
          'Create': voteDemoCreateEn,
          'ThankYou': voteDemoThankYouEn,
          'PublicResult': voteDemoPublicResultEn,
          'Guide': voteDemoGuideEn,
        }
      },
      'voter-import-tutorial': voterImportTutorialEn,
      'member-import-tutorial': memberImportTutorialEn,
      committee: { ...committeeEn, ...committeeMembersEn.committee },
      'organisation-create-tutorial': organisationCreateTutorialEn,
      'governance-levels': governanceLevelsEn,
      'geo-units': geoUnitsEn,
      'election-architecture': electionArchitectureEn,
      'tutorial-hub': tutorialHubEn,
    },
    // Governance Levels Tutorial (flat-spreaded for root-level $t() access)
    ...governanceLevelsTutorialEn,
  },
  np: {
    ...np,
    ...commonNp,
    // Dashboard welcome page translations (root level for direct access)
    ...welcomeDashboardNp,
    // Trust signals translations (root level for direct access)
    ...trustSignalsNp,
    organisation: organisationNp,
    organisations: {
      demo: organisationShowPageNp.demo,
    },
    modals: organisationShowPageNp.modals,
    pages: {
      'voting-start': votingStartNp,
      'role-selection': roleSelectionNp,
      'voting-election': votingElectionNp,
      pricing: pricingNp,
      'reference-geography': referenceGeographyNp,
      'identity-redeem': identityRedeemNp,
      welcome: welcomeNp,
      'demo-result': demoResultNp,
      vereinswahlen: vereinswahlenNp,
      hybrid: hybridNp,
      sicherheit: sicherheitNp,
      auth: authNp,
      'verify-email': verifyEmailNp,
      'forgot-password': forgotPasswordNp,
      election: electionNp,
      'election-show': electionShowNp,
      'election-submit-for-approval': electionSubmitForApprovalNp,
      'election-navigation': electionNavigationNp,
      'code-create': createCodeNp,
      'code-agreement': agreementNp,
      voting: { ...votingNp, ...createVotingPageNp },
      'vote-verify': voteVerifyNp,
      'vote-show-verify': voteShowVerifyNp,
      'vote-final': voteFinalNp,
      'admin': adminNp,
      'commission': commissionNp,
      'vote-dashboard': voteDashboardNp,
      'welcome-dashboard': welcomeDashboardNp,
      'organisation-show': { ...organisationShowNp, ...organisationShowPageNp },
      security: securityNp,
      votingSecurity: votingSecurityNp,
      'Vote': {
        'DemoVote': {
          'Create': voteDemoCreateNp,
          'ThankYou': voteDemoThankYouNp,
          'PublicResult': voteDemoPublicResultNp,
          'Guide': voteDemoGuideNp,
        }
      },
      'voter-import-tutorial': voterImportTutorialNp,
      'member-import-tutorial': memberImportTutorialNp,
      committee: { ...committeeNp, ...committeeMembersNp.committee },
      'organisation-create-tutorial': organisationCreateTutorialNp,
      'governance-levels': governanceLevelsNp,
      'geo-units': geoUnitsNp,
      'election-architecture': electionArchitectureNp,
      'tutorial-hub': tutorialHubNp,
    },
    // Governance Levels Tutorial (flat-spreaded for root-level $t() access)
    ...governanceLevelsTutorialNp,
  },
};

// Create i18n instance
const i18n = createI18n({
  legacy: false, // Use Vue 3 Composition API mode
  locale: initialLocale,
  fallbackLocale: 'en',
  messages,
  globalInjection: true,
  missingWarn: false,
  fallbackWarn: false,
  warnHtmlMessage: false,
  onWarn: () => {}, // suppress all vue-i18n warnings
});

export default i18n;
