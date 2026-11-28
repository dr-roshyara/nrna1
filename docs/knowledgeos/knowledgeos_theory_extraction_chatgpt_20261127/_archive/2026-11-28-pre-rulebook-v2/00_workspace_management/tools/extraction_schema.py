"""Domain core of the corpus extraction (design §B4): the item schema and its rules.

Pure Python: no file access, no tools. `build_batch.py` and `verify_batch.py` are the adapters.
The vocabulary below is the vocabulary of PROMPT-CORPUS-EXTRACTION-v0.3.md; a change here is a
change of prompt version.
"""
import re

PROMPT_VERSION = "v0.3"
MAX_QUOTE_WORDS = 25

MODELS = {"problem", "theory", "architecture"}
KINDS = {
    "problem": {"problem", "actor", "need", "current_situation", "constraint", "goal",
                "success_criterion", "requirement", "assumption"},
    "theory": {"definition", "concept", "claim", "law_candidate", "derivation", "fork", "contradiction"},
    "architecture": {"architecture_element"},
}
ARCH_TYPES = {"capability", "bounded_context", "context_relation", "aggregate", "entity", "value_object",
              "domain_event", "port", "adapter", "layer", "invariant", "decision", "component"}
STANCES = {"asserts", "proposes", "rejects", "questions", "reports"}
RELATION_TYPES = {"restates", "refines", "contradicts", "depends_on", "supersedes"}
RELEVANCE = {"problem", "boundary", "capability", "decision", "none"}
REQUIRED = ("id", "source_id", "lines", "quote", "model", "kind", "arch_type", "statement", "stance",
            "premises", "alternatives", "relations", "reader_note", "evidential_status", "product_relevance")

ID_RE = re.compile(r"^X-(S\d{4})-(\d{2})$")
LINES_RE = re.compile(r"^L(\d{4})(?:-L(\d{4}))?$")


def parse_lines(spec):
    """'L0040' or 'L0040-L0047' -> (40, 47); None if malformed or reversed."""
    m = LINES_RE.match(spec or "")
    if not m:
        return None
    a = int(m.group(1))
    b = int(m.group(2)) if m.group(2) else a
    return (a, b) if 1 <= a <= b else None


def _norm(s):
    return re.sub(r"\s+", " ", s).strip()


def quote_in_span(quote, span_lines):
    """Verbatim check. The quote must occur in the cited lines, joined by newline or by a space
    (a quote may run across a line break). Only whitespace runs are normalised; nothing else."""
    joined_nl = "\n".join(span_lines)
    if quote and (quote in joined_nl or _norm(quote) in _norm(joined_nl)):
        return True
    return False


def schema_errors(item):
    """Return a list of schema problems for one item (gate G3). Pure."""
    e = []
    for k in REQUIRED:
        if k not in item:
            e.append(f"missing field '{k}'")
    if e:
        return e
    m = ID_RE.match(str(item["id"]))
    if not m:
        e.append(f"id '{item['id']}' is not X-Sxxxx-NN")
    elif m.group(1) != item["source_id"]:
        e.append(f"id '{item['id']}' does not match source_id '{item['source_id']}'")
    if parse_lines(item["lines"]) is None:
        e.append(f"lines '{item['lines']}' malformed (expect L0040 or L0040-L0047)")
    q = item["quote"]
    if not isinstance(q, str) or not q.strip():
        e.append("empty quote")
    elif len(q.split()) > MAX_QUOTE_WORDS:
        e.append(f"quote has {len(q.split())} words (max {MAX_QUOTE_WORDS})")
    kind, model = item["kind"], item["model"]
    if kind == "negative":
        if model is not None:
            e.append("negative item must have model null")
        if item["arch_type"] is not None:
            e.append("negative item must have arch_type null")
        if item["product_relevance"] != "none":
            e.append("negative item must have product_relevance 'none'")
    else:
        if model not in MODELS:
            e.append(f"model '{model}' not in {sorted(MODELS)}")
        elif kind not in KINDS[model]:
            e.append(f"kind '{kind}' not allowed for model '{model}'")
        if model == "architecture":
            if item["arch_type"] not in ARCH_TYPES:
                e.append(f"arch_type '{item['arch_type']}' not in the list")
        elif item["arch_type"] is not None:
            e.append("arch_type must be null outside the architecture model")
    if item["stance"] not in STANCES:
        e.append(f"stance '{item['stance']}' not in {sorted(STANCES)}")
    if item["evidential_status"] != "unexamined":
        e.append("evidential_status must be 'unexamined' at extraction")
    if item["product_relevance"] not in RELEVANCE:
        e.append(f"product_relevance '{item['product_relevance']}' not in {sorted(RELEVANCE)}")
    for f in ("premises", "alternatives", "relations"):
        if not isinstance(item[f], list):
            e.append(f"'{f}' must be a list")
    if isinstance(item["relations"], list):
        for r in item["relations"]:
            if not isinstance(r, dict) or r.get("type") not in RELATION_TYPES or not r.get("target"):
                e.append(f"relation {r!r} malformed")
    if not isinstance(item["reader_note"], str):
        e.append("reader_note must be a string")
    elif item["reader_note"] and not item["reader_note"].startswith("Interpretation:"):
        e.append("a non-empty reader_note must begin with 'Interpretation:'")
    return e
