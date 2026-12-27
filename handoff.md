# Project Handoff

## Member 1 status and remaining work

- Current branch: `dev-member1-Espina`; 10 commits are present, meeting the minimum commit count.
- Member 2 and Member 3 remain separate and their files were not merged into this local Member 1 copy. The attempted merge was aborted; the worktree is back on `dev-member1-Espina`.
- Member 1's `routes/bookings.php` now exposes the eight `events.*` endpoint names and matching HTTP methods used by Member 2. In this standalone branch, each endpoint redirects to the existing Bookings placeholder because Member 1 does not contain Member 2's `EventController` or event views.
- Before combining Member 2's actual Events routes with this fallback, remove the `events.*` fallback routes from `routes/bookings.php` to avoid duplicate event paths and route names. The route/view rename conflict still needs to be resolved when the module branches are integrated.
- Finish dashboard data integration after the modules are integrated. Summary cards can show zero when their tables are absent; the chart reads attendance data when the expected attendance table and columns exist.

## Latest local change and verification

- Changed only `routes/bookings.php` for route compatibility; Member 2's worktree was left untouched.
- Verified with `php artisan route:list --name=events --except-vendor` and `git diff --check`.
- Event CRUD is not implemented in Member 1 by these fallback routes; requests redirect to `/bookings` until Member 2's module is integrated.

## Commands for review and PR

Run these from the Member 1 project directory:

```bash
git status
php artisan route:list --name=events --except-vendor
git diff --check
git add routes/bookings.php handoff.md
git commit -m "Align member 1 event route endpoints"
git push -u origin dev-member1-Espina
gh pr create --base staging --head dev-member1-Espina --title "Align Member 1 event route endpoints" --body "Adds Member 2 event route names and HTTP methods as local fallbacks to the Member 1 Bookings placeholder. Event CRUD still requires Member 2's module; remove the fallback routes when integrating that module."
```

The push and PR commands require GitHub authentication. If `gh` is unavailable, push the branch and open a PR from `dev-member1-Espina` to `staging` in GitHub.

## Laravel Boost

- Laravel Boost 2.11.1 is installed from `composer.lock`.
- Boost was installed with guidelines, skills, and MCP configuration for Codex and Claude Code.
- The Codex MCP entry is in the local, git-ignored `.codex/config.toml`; it starts `php artisan boost:mcp` from this project with `APP_ENV=local` and `APP_DEBUG=true`.
- All web `DELETE` requests except profile deletion pass through `EnsureAdminCanDeleteRecords`, which authorizes with the `delete-records` gate.
- If a new machine or session does not show Laravel Boost tools, trust and reopen this project. On a new machine, run `composer install` and `php artisan boost:install --guidelines --skills --mcp` to create its local agent configuration.
