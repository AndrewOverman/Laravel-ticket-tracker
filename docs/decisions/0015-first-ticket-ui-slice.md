# 0015: First ticket UI slice

- **Status:** Accepted
- **Date:** 2026-12-31

## Context

The ticket data layer is in place (0012, PR #6), and so is soft deleting (0005, PR #9). There are no ticket routes, controllers or pages yet. 0004 lets every member view and create tickets, but roles and policies don't exist in the code. 0006 asks for a list with filters, a "mine" shortcut and search. This record settles the first slice of UI, so people can use tickets end to end.

## Options considered

1. **Scope:** the whole of 0006's list at once, or create, show and a plain list first, with filters and search in the next slice.
2. **Access:** a `TicketPolicy` now, whose methods all return `true`, or the `auth` middleware now and a policy with the first rule that differs by user.
3. **Page data:** pass Eloquent models straight to Inertia, or shape them with an API Resource.
4. **Labels:** map enum values to text in React, or give each enum a `label()` method in PHP.

## Decision

**Scope**

- Create, show, and a plain list: newest first, 25 per page.
- Filters, search and the "mine" shortcut (0006) come in the next slice.

**Access and routes**

- `Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store', 'show'])`, in an `auth`-only group.
- No `verified` middleware, because v1 sends no email (0007).
- No roles and no `TicketPolicy` yet. Guests are denied by `auth`. The policy arrives with the first rule that differs by user, such as editing your own tickets or admins deleting.

**Creating a ticket**

- The form has title, description and priority. Priority defaults to `medium`.
- The reporter is always the logged-in user, never a value from the request.
- No assignee field yet. Assignment gets its own slice.
- `StoreTicketRequest` enforces 0012:
    - **title:** required, 3–120 characters, trimmed
    - **description:** required, not blank, at most 10,000 characters
    - **priority:** optional, a `Priority` value

    Each rule has a feature test for invalid input, including whitespace-only text.

- A successful submit redirects to the new ticket's show page.

**Pages**

- **List:** title, status, priority, assignee ("Unassigned" when empty), reporter ("Deleted user" when empty), created date.
- **Show:** the same fields plus the full description.
- A "Tickets" link in the sidebar.
- A soft-deleted ticket returns 404 on its show page and isn't in the list.

**Data and queries**

- `TicketResource` sends only the fields the pages need.
- `Status` and `Priority` each get a unit-tested `label()` method (for example "In progress"). The resource sends the labels.
- The list eager-loads `reporter` and `assignee`. `Model::preventLazyLoading()` is on outside production, so an N+1 query fails the tests.

**Testing and delivery**

- PHPUnit feature tests with `assertInertia` check which page renders and its props. No JS tests (0003).
- One PR, test-first, with a commit for each piece.

## Consequences

- Tickets can be created and read in the app. They can't be edited, assigned or deleted until later slices.
- No policy class exists yet, so the first slice that adds one sets the pattern for every later rule.
- `TicketResource` is the contract between PHP and React. A new field shows up on a page only when it's added there.
- `preventLazyLoading()` applies to the whole app, so any existing code that lazy loads will fail its tests and need eager loading.
- Refines 0004 and 0006; both stay Accepted.
