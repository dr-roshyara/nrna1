B4 REVIEW (commit 00aa3f219) - VERDICT: PASS-WITH-MINOR-FIX (one MATERIAL, fix is 2 lines)
Tests: 155 run, OK (reconstruction, evidence, verify). R6 files untouched (git diff --stat empty for p3b_s5_r6*).
Scripts dir = CR/scripts.

1. MATERIAL - missing archive turns UNDETERMINED into BATCH-FAIL (CONFIRMED).
 Evidence: p3b_s5_r7_verify.py:286-289: w_undetermined => FE=[] (E=U) but FR is kept; reads are empty, so
 E.anchored_quote_paths (r7_evidence.py:313-319; anchored() needs non-empty intervals, :94) returns {} for every label.
 Then s3_violations (r7_reconstruction.py:236) and g12_layer_a_r7 (p3b_s5_verify.py:239) flag any pointer phrase inside a
 legitimately anchored quote => R=F. compose (r7_verify.py:35-41): F beats U => BATCH-FAIL (retirable) instead of
 BATCH-UNDETERMINED (restore + re-verify, R7 s2.8).
 Reproducer: obj with timeline[0].states.quote="the Register ID is assigned": S3 with anchored={} => 1 violation;
 with anchored={0:{("timeline",0,"states","quote")}} => []. Under no archive the first case is what the verifier sees.
 Severity: a batch whose quotes legitimately contain a phrase would be retired for a missing archive, a retire/restore
 decision error (integrity-adjacent, not a security bypass; fails closed). Likelihood limited to quotes containing
 a pointer phrase, but then certain.
 Fix: in verify_r7 keep anchoring-dependent R failures out of FR when w_undetermined: compute
 aq=None when w_undetermined; in s3_violations/g12_layer_a_r7 return a separate list "anchoring-dependent" (the
 pointer-phrase message and register-statement message only; rsid, ranges, quarantine stay R) and route that list to FW/
 an U-bucket (value U) when w_undetermined, to FR otherwise. Minimal variant: when w_undetermined, drop messages
 containing "outside an anchored quote" from FR and append one U note. Same for G-12 in p3b_s5_verify.py (r7res
 predicates R/E = U case): g12_layer_a_r7 must not add F for anchoring-dependent hits when r7res says W=U.
 Add a test: w_undetermined + quote with phrase => BATCH-UNDETERMINED.

2. Attack 1 (undetected pointer via quote) - NOT EXPLOITABLE; two MINOR notes.
 - Cross-source/cross-label: anchored_quote_paths uses the quote's own source_id and witnessed_intervals(reads, r, sid)
   over THIS label's reading runs only (r7_evidence.py:317-319); another label's run or an unwitnessed page does not
   anchor. A quote must be bytes of the declared source inside bytes the label's run read, so no new text can ride in.
 - Short/common quote ("see"): the whole VALUE is blanked, and the value is that substring, so it cannot carry more than
   the substring; "see" alone exempts only "see". The exemption is by path, not text; a phrase NOT in the quote value is
   still scanned (strip_paths exact path, r7_reconstruction.py:208-215). Path enumeration indices are consistent between
   quote_locations and strip_paths (non-dict items still count in enumerate).
 - Residual (by design): a source that itself contains "register id" can be quoted verbatim. Intended by row 11.
 - MINOR 2a: normalization gaps (same as before B4, not regressions): ZWSP/ZWJ joined without space
   ("see​register") => "seeregister", no match (Cf stripped by _range_norm); homoglyphs (Cyrillic e) and U+2011
   hyphen in "register-id" are not matched. NBSP/tab/newline/case/NFKC are handled (checked: 'see\xa0 the\tRegister' matches).
   Optional: map Cf to a space instead of deleting for the pointer test only.
 - MINOR 2b: N-WS anchoring is ASCII-whitespace only (r7_evidence.py WS), so an NBSP quote variant does not anchor
   (fails closed to R/E).

3. Attack 2 (superset) - CONFIRMED, plus new coverage.
 POINTER_R7 contains every alternative of POINTER (verify.py:123-124) and POINTER7 (r7_recon.py:34-35):
 see register, research[- ]register (>= research register), register record/id/entry, rs[-_ ]?id (>= rs_id), cf register,
 and the 6+SUGGESTION class list. test_p3b_s5_verify.py:1128 asserts equivalence on samples. Matching text is
 normalized (more matches than the old raw json.dumps), so R7 is stricter on whitespace/NBSP; no old match is lost.
 rsid_r7 = both old forms plus B#n on the full text (superset).

4. Attack 4 - PASS. Pre-R7 G-12 branch retained verbatim (verify.py else-branch, old regex, strip_quotes, POINTER);
 s3_violations is called only from r7_verify.py:249 and r7_orchestrate.py:580; no R6 caller. r7c is loaded only in the rev7
 branch; r6 modules unchanged. HistoricalIsolation: the new code adds no corpus/hold-out read; tests use synthetic strings.

5. Attack 5 (orchestrator self-check) - REFUTED, MINOR doc point.
 self_check_violations (orchestrate.py:575-580) calls S3 without anchored, but its only caller (:668) runs it on
 empty_object(), a tool-built record with no quote fields, so it cannot refuse an assembly the verifier passes.
 MINOR: if self_check_violations is ever applied to agent objects, it WILL over-refuse quotes containing phrases; add
 an assertion/docstring "EMPTY objects only" or pass anchored explicitly.

6. Attack 6 (G-01 F-id under unanchored quote keys) - CONFIRMED hole, MINOR/MATERIAL-LIGHT.
 verify.py:~719 (mf = FID.search(ptxt)), ptxt = json.dumps(strip_quotes(o)); strip_quotes blanks EVERY key named "quote"
 at any depth (verify.py:218-224). Reproduced: strip_quotes({"note":{"quote":"F0001"}}) then FID.search => None. So an F-id
 placed in any field called "quote" (including the six locations when the quote is NOT anchored, and any extra/nested
 "quote" key outside the six locations) escapes G-01. Scope: F-ids only (G-01); the pointer/register-statement/S-id
 paths now use anchored paths. Mitigation today: unanchored quotes at the six locations already fail E (quote_violations) =>
 BATCH-FAIL; the open path is quote keys OUTSIDE the six locations (e.g. in a free field) - no E check applies.
 Fix: at rev7 compute the F-id test on C.strip_paths(o, anchored) (same set as g12_layer_a_r7); at w_undetermined
 same U treatment as item 1. Keep strip_quotes for <= 6.

7. MINOR - r7res None/absent anchored: p3b_s5_verify.py G-12 uses `(r7res or {}).get("anchored_quotes")...or set()`; if
 r7res is None at rev7 (mismatch run name path, verify.py ~508) the stricter set() applies = fails closed. Acceptable.

Summary: fix item 1 (and 6 with the same plumbing); everything else holds.
