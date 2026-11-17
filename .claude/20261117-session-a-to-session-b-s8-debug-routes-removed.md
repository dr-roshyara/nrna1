# Session A → Session B: debug routes removed (PBDIGIT-368 S-8, D-279), 2026-11-17

- **Removed:** `/api/v1/test-auth`, `/api/v1/test-post-debug`, `/organisations/{slug}/api/governance/test-membership` (and the other test routes).
- **Affected frontend:** `resources/js/Components/CommitteeMemberManager.vue`, the three diagnostic buttons (`testAuthentication`, `testMembership`, `testPostDebug`, lines ~128–144, ~507–605). They now only log a failure to the console. **Please remove them.** No workflow depends on them.
- **Coming (D-279):** the legacy committee screens and API (S-3, S-4, S-5) are being **retired**; Governance S3 replaces them. Session A will hand over the exact routes before removing them. Please don't build on `Committee/Dashboard`, `Committee/Index`, `CommitteeMemberManager` or `AssignMemberModal`.
