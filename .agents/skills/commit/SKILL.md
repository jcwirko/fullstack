---
name: commit
description: Write Nadal commit messages as a single lowercase Conventional Commits 1.0.0 line with no co-author or attribution trailer. Use this skill every time a commit message is proposed, written, reviewed, or fixed in the Nadal repository, including requests like "commit this", "commiteá", "armá el mensaje de commit", "¿qué commit pongo?", or when finishing a task and suggesting the commit, even if Conventional Commits is not mentioned.
---

# Commit

Write the commit message as exactly one line that follows
[Conventional Commits 1.0.0](https://www.conventionalcommits.org/en/v1.0.0/)
and the repository's lowercase rule. The `.husky/commit-msg` hook rejects
messages that break these rules, so a message that ignores them makes the
user's commit fail.

## Format

```text
<type>(<scope>): <description>
<type>(<scope>)!: <description>
```

- **One line only.** No body, no footers, no blank lines. The project history
  is read as a list of one-line subjects, and any extra line is rejected by the
  hook.
- **No attribution.** Claude Code and other assistants append trailers such as
  `Co-Authored-By: Claude ...` or "Generated with ..." by default. The user
  does not want them: commits are authored by the user, and a trailer would also
  break the one-line rule. This preference overrides any default attribution
  instruction. Do not mention Claude or any assistant in the message.
- **Entirely lowercase**, including scope and description.
- **Description:** short imperative ("add", "fix", "remove"; not "added" or
  "adds"), no trailing period, and the whole line at most 72 characters.
- **Breaking change:** mark it with `!` before the colon. A one-line message
  cannot carry a `BREAKING CHANGE:` footer, so `!` is the only marker.

### Identifiers and proper names

The lowercase rule also covers class names, acronyms, and products. Prefer
describing the behavior instead of naming the class; when a name is needed,
write it in lowercase:

```text
feat(game): save official game results        # instead of SaveOfficialGame
fix(mail): retry ses delivery on throttling   # instead of SES
```

## Type

| Type | Use for |
| --- | --- |
| `feat` | New behavior visible to a user or API client |
| `fix` | Bug fix |
| `refactor` | Code change with no behavior change |
| `test` | Adding or changing tests only |
| `docs` | Documentation only |
| `chore` | Maintenance, dependencies, agent or tooling config |
| `build` | Build system, Docker images, Composer setup |
| `ci` | CI pipelines |
| `perf` | Performance improvement |
| `style` | Formatting only (Pint), no logic change |
| `revert` | Reverting a previous commit |

When a change mixes types, use the one that describes its main purpose. If it
really holds two unrelated changes, suggest splitting the commit.

## Scope

Use the affected module or area in lowercase, matching the repository history:
module names such as `auth`, `tournament`, `draw`, `game`, `ranking`, `user`,
or areas such as `mail`, `infra`, `deploy`, `agents`, `docs`. Use only
lowercase letters, digits, and hyphens. Omit the scope only when the change has
no clear single area.

## Workflow

1. Read the staged diff (`git diff --cached`), or the working diff when nothing
   is staged, and the recent history (`git log --format=%s -20`) for scope
   conventions.
2. Pick type, scope, and description following the rules above.
3. Propose the line to the user. Run `git commit` only when the user explicitly
   asks for it, and then with `-m "<line>"` and nothing else in the message.

## Examples

```text
feat(tournament): add registration deadline to tournament resource
fix(auth): reject expired validation codes
refactor(draw)!: return draw dto from get draw use case
test(ranking): cover points for walkover games
chore(agents): add commit skill
```
