B4 RECHECK of b99560f17 - VERDICT: PASS (one MINOR note). Tests (reconstruction, verify, r7_full): OK.
S = CR/scripts.

Closure
- F1 CLOSED. verify_r7 (r7_verify.py, W=U branch): aq = E.location_paths(obj) (r7_evidence.py ~322) so the six locations are
  stripped for the definite S3 test; C.s3_anchoring_undetermined (r7_recon.py ~261) returns hits that appear only when the open
  paths are scanned -> RU -> R = U (_value(FR, bool(RU))). G-12 does the same via g12_layer_a_r7(undetermined=, und_out=).
  Reproducer (synthetic quote "the Register ID is assigned F0001" at timeline quote, no archive): G-12/G-01 F=0, S3 F=0,
  undetermined hits 2+1 -> BATCH-UNDETERMINED (also asserted by test_review_1_no_archive_anchored_location_phrase_is_undetermined).
- F2a CLOSED. pointer_hit (r7_recon.py ~207) matches with Cf deleted AND Cf as space; checked: "see<ZWSP>register" and
  "reg<soft-hyphen>ister id" both hit.
- F5 CLOSED (docstring-only, orchestrate.py:575-580; caller still EMPTY objects only).
- F6 CLOSED. fid_layer_a_r7 (p3b_s5_verify.py ~262) runs G-01 on strip_paths(o, anchored): F-id under a non-anchored quote key
  -> F (reproduced F=1; W-present, nothing anchored -> F). Under W=U an F-id only inside an open location -> U.

Attack on the new U channel (synthetic, all with W=U and locations optimistic)
- Phrase outside the six locations ("see register" in a note): definite F=1 (g12 and S3), still BATCH-FAIL. OK.
- F-id outside the locations or under another "quote" key: F=1. OK.
- Register id (B:5): F=1, rsid/ranges/quarantine are tested on the FULL text, untouched by strip. OK.
- Hit in both a location and elsewhere: the definite pass (locations stripped) catches the elsewhere copy; U note only for
  the extra copy. A real F cannot be demoted, because U is added only for hits absent from the definite scan (k not in definite;
  s3: returns [] if the definite scan already hits).
- Witness PRESENT: open set = empty (anchoring_open[lab]=set()) so no U channel; an unanchored-quote phrase is F (reproduced).
- Locations with non-string source_id or quote are not in location_paths, so they stay scanned (F).
- Mapping in verify(): U note only lifts T to U (if preds[p]=="T"), never lowers an F; compose (r7v.compose, unchanged
  r7_verify.py:35-41) is still strong-Kleene: any F -> FAIL, else any U -> UNDETERMINED. RU only affects _value(FR, bool(RU)),
  and FR non-empty still yields F first.
- The channel is reachable only when the archive main.jsonl is absent (r7_verify.py:193-195), an environmental condition the
  agent cannot set.
Revisions <= 6: untouched. The else-branch keeps the old rsid/POINTER/strip_quotes and (now inside it) the old G-01
  "outside a quote" test unchanged; r6 modules not in the diff.

MINOR: under W=U the register-statement (>= 40 char) test and F-id inside an anchored-location value are deferred to U together with
pointers (intended); when the archive returns, E and the definite tests re-run, so no permanent hole. Optional: record the
paths in the report ("anchoring_open" is already returned).
