# A local copy of the Goonj CRM

One command gives you a working copy of the CRM on your machine: WordPress, CiviCRM, Goonj's extensions and Goonj's configuration, with made-up people and donations. Nothing in it reaches a real person or a real service; the one exception you can turn on is Razorpay's test mode (Payments, below).

## Start it

You need Docker Desktop, and the repo in a folder Docker Desktop shares (Settings → Resources → File sharing; on ColoredCow Macs that is `~/Projects`). In a brain, the brain's `make setup` puts it at `code/goonj`.

First, tell the copy where production's configuration is. It is not in this public repo: ColoredCow keeps it privately, and its engineers know where. Copy `local/env.example` to `local/.env` (git ignores it) and set `GOONJ_CONFIG_DIR` to that folder. Without it, `bin/local-up` stops and says so.

```bash
bin/local-up
```

The first run takes about 40 minutes, most of it saving Goonj's 496 forms. After that, `bin/local-up` starts it and applies any configuration that changed in code since the last start.

| What | Where |
|---|---|
| The CRM | http://localhost:8080: sign in as admin / admin, and it opens CiviCRM. To see it as one of Goonj's roles, sign in with that role's name as both user name and password, for example the role `account_team` signs in as `account_team` / `account_team`. The chapter roles' logins belong to one chapter, so they see its two made-up donors; `local-test-data.php` says which chapter |
| Every email it sends | http://localhost:8025 (Mailpit) |
| Every WhatsApp and PAN call | `local/stubs/calls.log` |

To start again from nothing, run `docker compose -f local/docker-compose.yml down -v`, remove `wp-config.php` and `wp-content/uploads/civicrm`, and run `bin/local-up`. After a CiviCRM upgrade, run `bin/local-up --rebuild`. CiviCRM's own code is copied into the image, because Docker's folder sharing on a Mac breaks CiviCRM's schema loading.

Goonj's theme sends everyone to the home page to sign in, and production keeps that page in its database. Here, setup makes the home page WordPress's own sign-in form.

## Check it

```bash
bin/local-check
```

It checks:

- every outside service points at a stand-in;
- Goonj's own PHP code has no syntax errors;
- CiviCRM's status check shows no errors;
- the copy matches production where it is meant to, and lists what it doesn't have yet (*Production's snapshot*, below);
- what reached the stand-ins.

It exits 1 if anything fails.

The Playwright tests in `playwright/e2e/` don't run here yet. They open staging's pages and forms and staging records by their ID, and those aren't in the local copy (see *Not here yet*).

## The parts, and where each one comes from

| Part | Here it comes from |
|---|---|
| Code | This repo, on the branch you have checked out |
| Server | `local/Dockerfile`: PHP 8.3 and Apache, production's PHP limits, WP-CLI and `cv`. MariaDB 10.11, as on production |
| Configuration | Production's, from the private folder `GOONJ_CONFIG_DIR` names, applied on this copy only (see below). The repo holds only the scripts that apply it |
| Data | `local/scripts/local-test-data.php`: made-up people (`@goonj.test`, phones starting 90000) and their donations, and one login per production role, the chapter roles' logins placed in one chapter that has two made-up donors; never a copy of a real site |
| Settings outside the database | `local/wp-config.local.php`, copied to `wp-config.php` on the first run. Every value in it is a placeholder or a stand-in address; no real secret belongs in it |
| Uploaded files | None. Receipt PDFs made here go to `wp-content/uploads/` and stay there |

## Stand-ins for outside services

| Service | Stand-in |
|---|---|
| Glific (WhatsApp) | `local/stubs/index.php`, at `http://stubs/glific`. It answers each call the way Glific would and writes it to `calls.log`. A contact's id is its phone number. It refuses by number, so each kind of failure can be made (table below) |
| Surepass (PAN checks) | The same stand-in, at `http://stubs/surepass/pan`. A PAN ending in **Z** comes back "not verified"; any other is verified |
| CiviCRM email | SMTP to Mailpit |
| WordPress email | PHP's mail to Mailpit |
| Payments | CiviCRM's Dummy processor. Or, with Razorpay **test** keys in `local/.env` (copy `local/env.example`), Razorpay in test mode: donors go through Razorpay's test checkout, and `bin/local-razorpay-notify` then delivers Razorpay's payment notifications, which complete the donation and send its receipts. Live keys are refused |
| Sentry | Not configured |
| civicrm.org | The version check, the extensions feed and the News dashlet are off |
| wordpress.org and other sites | WordPress refuses any web request outside this machine, except to the stand-ins, and its auto-updater is off |

The plugins that call out (Wordfence, WP Mail SMTP, WP Sentry) stay off.

What the Glific stand-in refuses. The number is the phone in `contacts`, `createContact` and `optinContact`, and the `receiverId` in `createAndSendMessage`; anything else is accepted.

| Number or flag | The stand-in answers |
|---|---|
| Not `91` and ten digits | `createContact` and `optinContact`: no contact, and an error with key `phone` |
| Ends `99` | `createAndSendMessage`: no message, and the error "Message refused (stand-in)" |
| Ends `98` | `createAndSendMessage`: waits 3 seconds, then accepts, so two sends can overlap |
| Ends `97` | `createAndSendMessage`: HTTP 500 |
| Ends `96` | `createAndSendMessage`: no data, and a top-level GraphQL error |
| Ends `95` | `createAndSendMessage`: no message, and an error that quotes the number |
| Ends `94` | The contact lookup by phone (`contacts`): HTTP 500. `createContact`: no contact, and an error with key `phone`, "has already been taken", as for a contact Glific already has |
| The file `local/stubs/refuse-login` exists (git ignores it) | Login and renewal: an error and no token |

## Checks

```bash
bin/local-run-checks                      # every check in local/checks
bin/local-run-checks local/checks/<folder-or-file> ...
```

A check is a PHP file in `local/checks/`, run with `cv scr` inside the web container. `bin/local-run-checks` runs it once for each login its `// user:` line names (for example `// user: ho_account,civicrm_admin`; admin if there is none), signed in as that login, and prints `PASS <check> (<login>)` or `FAIL <check> (<login>): <what didn't hold>`. It exits 1 if any failed. `local/checks/harness/` checks the stand-ins themselves; each issue's checks have a folder of their own.

A check starts with `require_once` of `local/checks/lib/check.php`, which refuses to run outside a local copy, and gives it:

- `check($ok, $what)` and `check_same($expected, $actual, $what)`: a check fails at the first one that doesn't hold;
- made-up fixtures: `fixture_donor($phone, $email)`, `fixture_add_phone($contactId, $phone)` and `fixture_contribution($contactId, $values, $sendFlag)`. Everything a check makes is deleted when it ends; `KEEP_FIXTURES=1 bin/local-run-checks …` keeps it, to look at on screen;
- the stand-ins' calls: `stub_offset()` before, then `stub_calls_since($offset)` or `stub_graphql_calls_since($offset, 'createAndSendMessage')`; `stub_refuse_login(TRUE)` (undone when the check ends);
- CiviCRM's log: `civicrm_log_contains($text)`, for what was written since the check started;
- runs of a background job: `fixture_run_cleanup($userJobId)` deletes a WhatsApp receipt run and its queue when the check ends; `render_page($class, $request)` gives the HTML a CiviCRM page renders.

Use made-up data only, as everywhere in this copy.

### Background queues

This copy runs no coworker, so a background job started here waits until you run its queue. A bulk WhatsApp receipt run (issue 389) is sent with:

```bash
docker compose -f local/docker-compose.yml exec -T -u www-data web cv api4 Queue.run queue=whatsapp_receipt_<id> maxRequests=-1
```

`<id>` is the run's id, in its page's address. A check that starts a run runs its queue itself.

## Production's configuration, on this copy only

Nothing in `local/` or `bin/` runs on staging or production. The deploy copies these files to the servers, but no workflow, extension or page there loads them, and their PHP files refuse to run outside this copy.

Production's configuration is never kept in this public repo. Docker mounts the private folder `GOONJ_CONFIG_DIR` names into this copy only. It holds `production-snapshot.json` (below), `production-backoffice.json` (production's menus, saved searches and their displays, Goonj's own forms, groups without members, and access rules, applied by `local/scripts/local-apply-backoffice.php`), `production-cities.json` (the cities each state offers in the forms, applied by `local/scripts/local-apply-cities.php`) and `managed/`, Goonj's custom fields and types as CiviCRM managed entities:

- `01-entity-types/`: the ECK entity types;
- `02-sub-types/`: the contact types and the activity, event and ECK sub-types the custom groups hang off;
- `03-custom-groups/`: one file per custom group, with its fields and option lists.

`managed/` is mounted into a small CiviCRM extension, `goonj_local_config` (`local/civicrm-extension/`, empty in the repo). Docker mounts it into `wp-content/civi-extensions/` inside this copy only; in the repo it sits outside that folder, so staging and production never see it.

**Configuration ColoredCow deploys with the code** (searches, forms and menu entries that a feature needs) is a second private extension, `goonj_config`. `GOONJ_CONFIG_EXTENSION_DIR` in `local/.env` names its folder (`local/env.example`); the copy mounts it at `wp-content/civi-extensions/goonj_config` and enables it on setup and on every later `bin/local-up`. Without it, an empty folder is mounted (`local/civicrm-extension/none/`) and the copy runs without that configuration.

**When Goonj changes configuration on production,** refresh the copy's files. Run this on production; it only reads the database:

```bash
cv scr local/scripts/export-configuration.php /tmp/goonj-config
```

It writes `managed/` and `production-snapshot.json` to that folder. Copy them into the private configuration folder, never into this repo.

The invoice counter (`invoice_sequence`) is deliberately not in code: it is a live counter, and syncing it would reset production's invoice numbers. The test-data script seeds a local one.

Two of production's text fields are 10,000 characters long: `Individual_fields.Website` and `Institution_Goonj_Activities_Outcome.Remarks`. On a fresh utf8mb4 database they don't fit in their table's row, so `local/scripts/local-missing-columns.php` adds them as TEXT, on a local copy only.

## Production's snapshot

Some of Goonj's configuration can't be kept as managed entities: the site settings (currency, country, date formats, invoice settings, which fields screens show) records CiviCRM ships and Goonj then edited (the receipt message templates, financial types, payment methods, PDF formats, "from" addresses, the organisation's name and address), and WordPress's roles with their permissions (on WordPress, CiviCRM's permissions are role capabilities). Production's contribution pages, with their price sets and profiles, are made by `local/scripts/local-apply-contribution-pages.php`; on this copy they take payments with the Dummy processor, and link to a campaign only when this copy has one of that name.

`production-snapshot.json`, in the private folder, holds production's copy of these. `local/setup.sh` applies it on a local copy only; staging and production never read it. It leaves out secrets, server paths and URLs, and a few run-time values. PAN numbers in templates are masked as `XXXXX0000X`, since this repo is public.

The snapshot also records how many of each kind of configuration production has. `bin/local-check` compares the copy with it:

- **ok / FAIL:** settings, the records above, and the configuration kept in code must match production;
- **gap:** what the copy doesn't have yet, by count (*Not here yet*).

The export script above refreshes it. A stale snapshot shows as FAIL lines once production changes.

## Not here yet

These are listed so nobody assumes they work. Each is added when work needs it.

- **Saved searches, SearchKit displays, forms (Afform), menus, and message templates other than the receipts:** they are still kept only in production's database.
- **WordPress pages and users:** what the Playwright tests and the public forms open.
- **Scheduled jobs:** no cron runs here. Run one by hand with `cv api3 Job.<name>`.
- **Posters:** Node and Puppeteer, for event posters.
