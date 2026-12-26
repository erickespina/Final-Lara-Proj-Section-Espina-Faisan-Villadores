# Project Handoff

## Member 1 status and remaining work

- Current branch: `dev-member1-Espina`; 8 commits are present, so add at least 2 more meaningful commits to meet the 10-commit requirement.
- Review and integrate `dev-member2-Faisan` and `dev-member3-VIlladores`. They are not merged. A merge attempt encountered conflicts, including the Events/Bookings route and view naming; resolve these as part of PR review.
- Finish dashboard data integration after the modules are integrated. Summary cards can show zero when their tables are absent, and the Chart.js chart still uses sample values.

## Laravel Boost

- Laravel Boost 2.11.1 is installed from `composer.lock`.
- Boost was installed with guidelines, skills, and MCP configuration for Codex and Claude Code.
- The Codex MCP entry is in the local, git-ignored `.codex/config.toml`; it starts `php artisan boost:mcp` from this project with `APP_ENV=local` and `APP_DEBUG=true`.
- All web `DELETE` requests except profile deletion pass through `EnsureAdminCanDeleteRecords`, which authorizes with the `delete-records` gate.
- If a new machine or session does not show Laravel Boost tools, trust and reopen this project. On a new machine, run `composer install` and `php artisan boost:install --guidelines --skills --mcp` to create its local agent configuration.
