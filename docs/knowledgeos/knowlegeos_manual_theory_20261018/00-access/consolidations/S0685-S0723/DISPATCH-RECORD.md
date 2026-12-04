# Consolidation S0685–S0723: reader dispatch record (the Professor; reviewers never open this file)

*Dispatched by the Professor (session nrna1-e6) on the Principal's instruction in this session, after the GE's G1–G8 pass (`c4e5a5809`) and the verified frozen copy with Part A (`e716e66f0`). Briefs `00b11f64f`.*

| Reader | Commission | Agent type | Model requested at dispatch | Dispatched (UTC, batch) |
|---|---|---|---|---|
| A | COMMISSION-A.md (Ch. 9 §9.00–§9.09) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| B | COMMISSION-B.md (Ch. 9 §9.10–§9.14) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| C | COMMISSION-C.md (Ch. 9 §9.15–§9.18) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| E | COMMISSION-E.md (Ch. 9 §9.19–§9.23, 09.99, TODO) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| D | COMMISSION-D.md (§8.188–§8.194) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| D2 | COMMISSION-D2.md (§8.188–§8.194, blind to D) | kos-lane-reviewer | **sonnet** (different from D) | 2026-12-04T12:39:32Z |
| G | COMMISSION-G.md (C3 T01–T08) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |
| H | COMMISSION-H.md (C3 T09–T18) | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T12:39:32Z |

The model is the one requested at dispatch; whether each ran on it is not verified (Rulebook v1.6 §12). Each reader's scratch: `/tmp/claude-1891886374/s/115116713397/scratchpad/readers/<X>/`. Reports are saved verbatim with `tmp/tools/save_handback.py` and their sha256 as `REPORT-<X>.md` and `SHA256-REPORT-<X>.txt` in the reviewers' folder.

## Hand-backs (saved with `save_handback.py` from each reader's transcript; harness usage as reported at completion)

| Reader | Saved (UTC) | sha256 | Harness usage (tokens · tool uses · duration) |
|---|---|---|---|
| G | 12:49:00Z | `95e27a13f855fc4f42d96fc1c2891f0ffd49c68e3240b626aa63be6442644bbb` | 334,532 · 39 · 526 s |
| H | 12:50:46Z | `23724ddf5eb0374896655cacdd3cc772bd69192fdafdb1a49263e39d81f5a613` | 237,654 · 44 · 585 s |
| C | 12:51:13Z | `897ce3490a16c45e0f46c6e7500fd7bd66806203c3854eb3336a2943eb0543a8` | 300,848 · 55 · 660 s |
| D2 | 12:53:14Z | `9994c84d1d1363fd9b2694c683b0208022f50649495de53a5c754d28ef3dc36e` | 403,118 · 56 · 781 s |
| E | 12:54:11Z | `d2db750c905e7d52132c127813f6361892a1e3fb3c00f515dc9b574c4193d364` | 307,793 · 57 · 839 s |
| D | 12:54:18Z | `3eeaa8c250a48f88c6b67f81dc69b0ffcd81302e07381c70562111f9db68d0b1` | 122,439 · 77 · 840 s (the reader reports one context compaction; the token figure is as the harness reported it) |
| A | 12:54:18Z | `ab9ea1ee24f58899321deda9183a7d8475e64fd7020c49456834928ee001a6d4` | 305,689 · 72 · 841 s |
| B | 12:54:37Z | `f5155728079747e8f5931a28d81e0b30bbc017e94d5cac3d1332cfe825e99570` | 342,226 · 73 · 858 s |

## Integration review

| Role | Agent type | Model | Dispatched (UTC) | Authority | Basis |
|---|---|---|---|---|---|
| Integration | kos-lane-reviewer | session default (claude-opus-5-5) | 2026-12-04T13:01:32Z | Principal, 2026-12-04T13:00:26Z (decision record addendum, `bcc4f02f6`) | INTEGRATION-COMMISSION.md as committed in `00b11f64f`; the eight reports of `1c2386280`; the GE's Part A coverage fact (GE-CHECK-BRIEFS.md, `4c227874d`) given in the dispatch text, since 00-access is outside its list |

- **13:03:13Z, a correction sent to the running integration:** the GE corrected the Part A fact (GE-CHECK-BRIEFS.md § Reports received → Correction, `954381de0`; check R5 `3cbcfc3f5`). Only "**Cn." headers are parsed. §9.01–§9.05 were parsed, and §9.03 is the only qualified header, with 0 flags. The other 18 Ch. 9 sections, which use other forms, were not parsed. The Professor sent this wording to the integration by message, to replace the earlier sentence under task 7.

| Hand-back | Saved (UTC) | sha256 | Harness usage (tokens · tool uses · duration) |
|---|---|---|---|
| Integration | 13:20:44Z | `835728b5e1bc7381e650e9b6fa8400fd3de642e4296ea188d9086511c562137c` | 84,773 · 102 · 1,152 s (the reviewer reports one context compaction; the token figure is as the harness reported it) |
