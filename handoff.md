# Project Handoff

## Member 1 status and remaining work

- Current branch: `dev-member1-Espina`; 10 commits are present, meeting the minimum commit count.
- Member 2 and Member 3 remain separate and their files were not merged into this local Member 1 copy. The attempted merge was aborted; the worktree is back on `dev-member1-Espina`.
- Member 1 keeps only the `/bookings` placeholder route. The shared navigation checks whether `events.index` exists: it links to Member 2's Events module when available, and falls back to Member 1's Bookings placeholder when it is not. Member 1 does not declare duplicate `events.*` endpoints.
- The Events/Bookings view rename conflict and shared-file conflicts shown in the Member 2 pull request still need resolution there. No Member 2 files were merged into Member 1 by this change.
- Finish dashboard data integration after the modules are integrated. Summary cards can show zero when their tables are absent; the chart reads attendance data when the expected attendance table and columns exist.

## Latest local change and verification

- Removed Member 1's temporary event fallback routes from `routes/bookings.php` and made the shared sidebar select Events or Bookings based on whether the named Events route exists. This keeps Member 1 runnable by itself and avoids duplicate route names when Member 2's real routes are present. Member 2's worktree was left untouched.
- Event CRUD remains in Member 2's separate branch; Member 1 retains its Bookings placeholder until those routes are available.
- Verified the Blade templates with `php artisan view:cache`, then cleared the compiled view cache. Also verify routes with `php artisan route:list --except-vendor` and whitespace with `git diff --check`.

## Commands for review and PR

Run these from the Member 1 project directory:

```bash
git status
php artisan route:list --except-vendor
php artisan view:cache && php artisan view:clear
git diff --check
git add routes/bookings.php resources/views/layouts/app.blade.php handoff.md
git commit -m "Add event route availability handshake"
git push -u origin dev-member1-Espina
gh pr create --base staging --head dev-member1-Espina --title "Add event route availability handshake" --body "Keeps Member 1's Bookings placeholder separate, removes temporary events.* fallback routes, and makes the shared navigation use Member 2's Events route when it is available."
```

The push and PR commands require GitHub authentication. If `gh` is unavailable, push the branch and open a PR from `dev-member1-Espina` to `staging` in GitHub.

## Laravel Boost

- Laravel Boost 2.11.1 is installed from `composer.lock`.
- Boost was installed with guidelines, skills, and MCP configuration for Codex and Claude Code.
- The Codex MCP entry is in the local, git-ignored `.codex/config.toml`; it starts `php artisan boost:mcp` from this project with `APP_ENV=local` and `APP_DEBUG=true`.
- All web `DELETE` requests except profile deletion pass through `EnsureAdminCanDeleteRecords`, which authorizes with the `delete-records` gate.
- If a new machine or session does not show Laravel Boost tools, trust and reopen this project. On a new machine, run `composer install` and `php artisan boost:install --guidelines --skills --mcp` to create its local agent configuration.
