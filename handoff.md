# Project Handoff

## Member 1 status and remaining work

- Current branch: `dev-member1-Espina`; 10 commits are present, meeting the minimum commit count.
- Member 2's Events module is merged into this local Member 1 worktree on `dev-member1-Espina`; Member 3 remains separate. The merge is resolved and staged but intentionally not committed, so it is ready for review.
- The Events module is kept under `resources/views/modules/events`; Member 1's Bookings placeholder remains under `resources/views/modules/bookings`.
- The dashboard retains Member 1's real bookings, request, and attendance data and adds the Events count. It supports both `attendees.status`/`attendances.attendance_status` and `attendances.status` schemas.
- Event deletion uses the `delete-records` gate, and the Member 2 local route/controller authorization edits were included. Profile deletion remains excluded from the admin-only record deletion gate.

## Latest local integration and verification

- Member 1 and Member 2 are now combined locally in an uncommitted merge. Member 3 was not included.
- Resolved the seeder, JavaScript entry, dashboard, layout, Events/Bookings view location, and Events route conflicts. Kept both seeders, Member 1's live dashboard data, both navigation links, the Bookings placeholder, and Member 2's Events views/routes.
- Verify with `php artisan route:list --except-vendor`, `php artisan view:cache`, `php artisan view:clear`, `npm run build`, PHP lint, and `git diff --check` before committing.

## Commands for review and PR

Run these from the Member 1 project directory:

```bash
git status
git diff --check
git commit -m "Integrate member 2 event module"
git push origin dev-member1-Espina
```

The merge resolution is already staged. `git commit` will finish the merge; `git push` will update the Member 1 branch and its PR. Member 2's source branch and Member 3's branch remain unchanged.

## Laravel Boost

- Laravel Boost 2.11.1 is installed from `composer.lock`.
- Boost was installed with guidelines, skills, and MCP configuration for Codex and Claude Code.
- The Codex MCP entry is in the local, git-ignored `.codex/config.toml`; it starts `php artisan boost:mcp` from this project with `APP_ENV=local` and `APP_DEBUG=true`.
- All web `DELETE` requests except profile deletion pass through `EnsureAdminCanDeleteRecords`, which authorizes with the `delete-records` gate.
- If a new machine or session does not show Laravel Boost tools, trust and reopen this project. On a new machine, run `composer install` and `php artisan boost:install --guidelines --skills --mcp` to create its local agent configuration.
