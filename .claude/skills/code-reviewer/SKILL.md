---
name: code-reviewer
description: Review Nadal backend changes (Laravel, PHP) against the project's layer architecture, module boundaries, repository and DI rules, testing policy, and common Laravel pitfalls, and produce a prioritized report with file:line findings and a verdict. Use this skill whenever the user asks to review, audit, or check code in Nadal, such as "revisá el último commit", "revisá la rama", "revisá este cambio", "review the diff", "hacé code review del PR", "¿está bien este endpoint?", or before declaring a Nadal feature, fix, or refactor finished, even if the word "review" is not used.
---

Before performing any task, read and follow all instructions defined in the
shared skill file and the Nadal `AGENTS.md`. Resolve both paths from the Nadal
repository root (the directory that contains this `.claude/` folder), not
from the current working directory:

- From the Nadal root: `.agents/skills/code-reviewer/SKILL.md` and `AGENTS.md`.
- From the FinalDraw workspace root: `nadal/.agents/skills/code-reviewer/SKILL.md`
  and `nadal/AGENTS.md`.

The shared skill's `references/` files live next to it, in
`.agents/skills/code-reviewer/references/`.

If the shared skill file is missing or unavailable, notify the user before
proceeding.
