---
name: code-reviewer
description: Review Nadal backend changes (Laravel, PHP) against the project's layer architecture, module boundaries, repository and DI rules, testing policy, and common Laravel pitfalls, and produce a prioritized report with file:line findings and a verdict. Use this skill whenever the user asks to review, audit, or check code in Nadal, such as "revisá el último commit", "revisá la rama", "revisá este cambio", "review the diff", "hacé code review del PR", "¿está bien este endpoint?", or before declaring a Nadal feature, fix, or refactor finished, even if the word "review" is not used.
---

<!-- Workflow and report shape adapted from jeffallan/claude-skills code-reviewer (MIT). -->

# Code Reviewer

Review Nadal changes as a senior engineer who knows this codebase. The goal is
to catch what Pint, PHPStan, and the architecture guard cannot: wrong layer,
broken boundaries, missing tests, business-logic bugs, and Laravel pitfalls.
Feedback must be specific, actionable, and prioritized, so the author can fix
the important things first.

The review is read-only. Do not edit files, and do not run tests, Pint,
PHPStan, or Composer: the user runs every verification command (see
`AGENTS.md`). Reading with `git diff`, `git log`, `git show`, and file reads is
fine.

## Sources of truth

Read before judging, because the rules below are summaries:

- `AGENTS.md`: conventions, testing policy, delegation.
- `docs/architecture.md` and `docs/module-structure.md`: layers and
  responsibilities.
- `docs/module-boundaries.md` and
  `contexts/Platform/Shared/Tests/Architecture/architecture-baseline.php`:
  allowed cross-module dependencies and accepted debt. Do not report a
  violation already listed in the baseline as new; do flag any change that adds
  to it.
- `references/checklist.md` (next to this file): the Nadal checks with bad and
  good examples. Load it at the start of every review.
- `references/report-template.md` (next to this file): the report format.

## Workflow

1. **Scope.** Decide what to review, in this order: what the user named (files,
   branch, PR via `gh pr diff`), else the staged diff, else the working diff,
   else the current branch against `main`. Say which scope you used.
2. **Intent.** Summarize in one sentence what the change is meant to do. If you
   cannot, ask the user before reviewing: a review without the why produces
   wrong findings.
3. **Structure.** For each changed file, identify its piece (controller,
   validator, rule, use case, service, repository, resource, listener, event,
   job, migration, provider, test) and its module. Check that it lives in the
   right layer and module and only depends on what it may.
4. **Details.** Apply `references/checklist.md`: correctness and edge cases,
   data access, Laravel pitfalls, security basics, naming. Read the callers and
   collaborators of changed code, not only the diff lines, because many bugs
   live at the boundary.
5. **Tests.** Check the testing policy as carefully as production code: one
   integration test per changed endpoint or entrypoint, unit tests for each
   collaborator with its own behavior, failure cases, and no side effects on
   failure.
6. **Security gate.** If the change touches application code, configuration,
   or migrations, `AGENTS.md` requires an assessment by the
   `security-specialist` agent. The agent starts without this conversation, so
   give it what it needs to review the same change you reviewed: the exact
   command that shows the diff (`git show <sha>`, `git diff <base>...<head>`,
   or `git diff --cached`), the list of changed files, and the intent sentence.
   Include its result in the report. If the agent cannot be loaded, say that the security
   gate is pending; do not replace it with your own approval.
7. **Report.** Write the report with `references/report-template.md`. Raise a
   critical finding as soon as you find it instead of holding it to the end.
   Finish with the exact verification commands the user should run.

## Judgment

- Report only findings you can point to: file, line, and why it matters in
  this codebase. If something is a guess, put it under questions.
- A finding is something the author should change. If you looked at something
  and concluded it is fine, it is not a finding: leave it out, or mention it
  under "done well" when it is worth keeping. Listing non-issues as minor
  findings dilutes the ones that matter.
- Do not comment on formatting: Pint owns it. Do not block on personal
  preference when the code follows the documented convention.
- Respect accepted debt documented in `docs/architecture.md` (for example,
  Eloquent entities in `Domain`). Suggest incremental improvements only when
  the change already touches that code.
- If the author explained a non-obvious choice (comment, commit, PR text),
  acknowledge it before proposing an alternative.
- Name what is done well, specifically. It tells the author which patterns to
  keep.
- Write the report in the language the user is using.
