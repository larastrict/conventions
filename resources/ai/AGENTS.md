# LaraStrict conventions

## MUST USE

- Use `$larastrict` and the relevant `$larastrict-*` skills for implementation details. Laravel conventions extend StrictPHP.
- Before you report PHP implementation complete, run the project's Rector, ECS, and PHPStan checks, in that order. Include all new and changed PHP files.
- Inject collaborators and clocks through supported lifecycle methods.
- Keep persistence in Queries. Extract reused workflows into Actions; focused endpoint workflows may stay in Controllers.
- Declare model lifecycle events in `$dispatchesEvents` and register their listeners in the domain provider.
- Use `Capabilities` for technical framework extensions. Put business features and their application roles in a domain or subdomain.
- Use typed request and view data, and named constants for request and model keys.
- Use `RunInTransactionActionContract` for application transactions.
- Roll back an undeployed migration that has run locally before editing it. Use a new migration to change a deployed schema.

## DON'T USE

- Do not resolve injectable collaborators manually or construct dates statically where injection is supported.
- Do not use Queries to orchestrate business workflows.
- Do not put application validation, authorization, or workflow rules in Eloquent model methods. Keep them in Actions or Services and call them from listeners when a lifecycle event needs them.
- Do not use schema-existence checks in migrations. Use the schema established by earlier migrations.
- Do not use `toArray()` for transport between application layers; protocol serialization is allowed.
