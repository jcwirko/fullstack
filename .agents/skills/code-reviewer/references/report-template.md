# Report template

Use this structure. Omit a section only when it is empty, except the summary,
the verdict, and the verification commands, which are always present.

```markdown
# Code review: <scope>

**Scope:** <staged diff | working diff | branch vs main | PR #n | files>
**Intent:** <one sentence: what the change is meant to do>
**Verdict:** Approve | Request changes | Comment

## Critical (must fix)

1. `path/to/File.php:42`: <category>: <problem>.
   - **Why:** <impact in Nadal: data loss, wrong result, security, broken contract>.
   - **Fix:** <concrete change, with a short code example when it helps>.

## Major (should fix)

1. `path/to/File.php:10`: <category>: <problem>.
   - **Why:** <impact>.
   - **Fix:** <concrete change>.

## Minor (nice to have)

- `path/to/File.php:7`: <problem and suggestion in one line>.

## Tests

- Integration: <present / missing for which endpoint>.
- Unit: <which collaborators are covered or missing>.
- Failure cases and absence of side effects: <covered / missing>.

## Security

<result of the security-specialist assessment, or "pending: security gate
unavailable", or "not required: documentation only">

## Done well

- <specific pattern worth keeping, with file>.

## Questions

- <specific question the author can answer>.

## Verification commands

Run from `nadal/`:

    docker compose exec -T findra-php php -d memory_limit=1G vendor/bin/phpunit <focused test paths>
    docker compose exec -T findra-php ./vendor/bin/phpstan analyse --memory-limit=1G
```

## Verdict

| Verdict | When |
| --- | --- |
| Approve | No critical or major findings; minor suggestions only |
| Request changes | At least one critical or major finding |
| Comment | No blocking findings, but open questions need answers |

## Severity

| Severity | Meaning | Nadal examples |
| --- | --- | --- |
| Critical | Security risk, data loss, wrong business result, broken production deploy | Missing ownership check, `whereRaw` with input, edited old migration, wrong ranking points |
| Major | Architecture, performance, or test gap that will cost later | Query outside repository, use case calling use case, N+1, endpoint without integration test |
| Minor | Naming, readability, small improvements | Naming convention, magic number, test order |

Before sending, check that every critical and major finding has a file:line,
an impact, and a concrete fix, and that the verdict matches the findings.
