---
name: feature
description: Run the full workflow to implement a feature or fix an endpoint in this Laravel API, from clarifying the request to a reviewed, tested change: clarify, plan, implement the V1 layers, Swagger, unit and integration tests, checks, and review. Use this skill whenever the user asks to build, add or change an endpoint, flow or business behavior, such as "implementá esta feature", "agregá el endpoint para...", "creá el flujo de...", "add an endpoint", "build this feature", or "/feature", even if the workflow is not mentioned.
---

# Feature workflow

This skill orders the steps; the rules themselves live in `AGENTS.md`,
`.ai/rules/` and the `design-principles` skill. Read them, do not restate them
from memory. Keep the user informed at each step with one or two lines.

## 1. Clarify

Check the request against "Clarify before implementing" in `AGENTS.md`:
endpoint, input and validations, response and errors, every action of the
flow in order, business rules and edge cases, authorization. If anything is
missing or ambiguous, ask all the questions in one message and wait. Do not
write code until the gaps are closed.

## 2. Plan

Read `.ai/rules/index.md` and every rule file whose globs match the paths you
will touch. Then state the smallest change, as a list of files with the
responsibility of each:

- Route in the `v1` group of `routes/api.php` (one endpoint per flow).
- Migration, model and model factory when the data is new.
- Form Request and custom Rules (`V1`).
- Factory, only when building the instance needs logic (`V1`).
- Repository (`V1`), Service and Adapter only when the flow needs them.
- Jobs for side effects outside the request.
- API Resource (`V1`).
- Swagger class (`app/Swagger/V1/<Resource>`), applied on the controller method.
- Resource controller method (`V1`) that only coordinates.

Name what is deliberately left out. State any assumption that follows an
obvious default so the user can correct it.

## 3. Implement

Create files with `make artisan c="make:<type> V1/<Name> --no-interaction"`
when a generator exists, following sibling files. Implement in this order so
each piece exists before the next uses it: migration and model, Rules and Form
Request, Factory and Repository, Services, Adapters and jobs, Resource,
Swagger, controller and route. Run `make migrate` after adding migrations, and
`make queue-restart` when jobs changed.

## 4. Tests

Delegate to the `test-writer` agent, giving it the list of new or changed
classes, the endpoint, the expected behavior and every failure path from
step 1. If the agent is not available, write the tests yourself following
`.ai/rules/testing.md`. When it reports a bug or an ambiguity, fix the code or
ask the user; never weaken a test to make it pass.

## 5. Checks

Run, and fix what fails before moving on:

1. `make pint`
2. `make lint-check`
3. `make analyse`
4. `make test`
5. `make swagger`

## 6. Review

Delegate to the `reviewer` agent with the scope (working diff) and the intent
in one sentence. If it is not available, apply the `code-reviewer` skill
yourself. Fix every critical and major finding, then run the checks again.
Finally, run the self-review checklist of the `design-principles` skill.

## 7. Close

Summarize for the user: the endpoint, the files changed by layer, the tests
added and the check results, any principle consciously traded off, and the
suggested commit message following the `commit` skill. Do not commit unless
the user asks.
