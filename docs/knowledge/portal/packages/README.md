---
knowledge_id: PKG-README
title: Knowledge Packages — reusable context bundles
knowledge_type: reference
bounded_context: global
status: approved
authority: authoritative
audience: [ai, developer, architect]
owner: nab.raj.sharma
version: 1.1
schema_version: 1
tags: [packages, ai, context, bundle]
related_to: [PORTAL-INDEX]
---

# Knowledge Packages

> A **package** is a reusable *context bundle*: a manifest listing the exact set of knowledge documents (by `knowledge_id`) to load together for a given task. It exists so a human — or an AI assistant — can pull the right context in one step instead of hunting across folders.

## Why

When you sit down to "implement an aggregate" you don't think *"I need a prompt"* — you think about the task. A package assembles everything that task needs: principles + guide + template + prompt + example + checklist + tests.

## Format

Each package is a small YAML manifest:

```yaml
package: <kebab-name>
knowledge_id: PKG-<NAME>
purpose: <one line>
audience: [ai, developer]
includes:           # ordered list of knowledge_ids to load
  - <KNOWLEDGE-ID>
  - ...
code_refs: []       # optional reference code to read
```

`knowledge-lint` checks that every `includes` id resolves to a real document.

## Briefing-index packages (second format; EKS-118 pilot only)

This folder also holds a second, distinct kind of package: a **briefing index**. A briefing index is the
strict **S2 v1** knowledge package that the engineering briefing reads
(`npm run eks:briefing -- --package <file> …`). It lists, for **one bounded context**, the decisions an
engineer should know, each quoted from its source with the source's own authority, plus gaps and
conflicts.

- **Not a context bundle.** It has no `includes` list and is not loaded by the bundle format above.
  `knowledge-lint` registers its `knowledge_id` only; it does not validate the S2 v1 shape.
- **Scope of this admission.** Admitted here for the EKS-118 Organisation pilot only
  (`organisation.yaml`; EKS-99 D-Q1-2, D-Q1-4). Further briefing-index packages need a separate decision.
- **No authority of its own.** It carries no package-level `authority` and no `approval` field (strict
  S2 v1). Each item states the authority its source states. Being in this folder does not make an item
  authoritative.

### How a briefing-index `status` relates to the lifecycle

The Knowledge Constitution requires every doc to have a `status` that moves through the governed state
machine (`schema/statuses.yaml`, `_meta/lifecycle.md`). For a briefing index:

- **The leading word of `status` is the lifecycle status**, and it must be a value from
  `schema/statuses.yaml` (in the pilot: `draft`, `discovery` or `reviewed`).
- **Anything after the first `;` is an annotation**, not a status value. In the pilot, a reviewed package
  carries the annotation:
  `'reviewed; index, not authority; display-only ARB act <ruling id> in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS'`
- **`approved` is not used** for a briefing index in the pilot. The display-only ARB act permits the
  reviewed index to be supplied to the briefing; it does not approve its content.
- The annotation introduces no new status value. Tooling that reads `status` must read only the
  leading word.

## Available packages

- [`implement-aggregate.yaml`](implement-aggregate.yaml) — everything to add a DDD aggregate.
- [`architecture-review.yaml`](architecture-review.yaml) — everything to run an architecture review.
- [`organisation.yaml`](organisation.yaml) — briefing index for the Organisation context (EKS-118 pilot; reviewed, display-only ARB act R-104; index, not authority; not approved).
