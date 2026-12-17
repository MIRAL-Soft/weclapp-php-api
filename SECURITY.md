# Security policy

## Supported versions

| Version | Supported |
|---|---|
| 2.x | yes |
| 1.x | no, superseded by 2.x |

## Reporting a vulnerability

Report privately through GitHub, with **Report a vulnerability** on this repository's Security
tab. That opens a draft advisory only the maintainers can read.

Please do not open a public issue, and do not include a real API token, a tenant name or customer
data in the report. A redacted request and response, or a short description of the call that
triggers the problem, is enough to reproduce most things.

What to expect: an acknowledgement within a few working days, and a fix released as a new tag once
the cause is understood. You will be credited in the advisory unless you ask not to be.

## Scope

This is a client library. It makes HTTPS requests to a weclapp tenant with a token the application
supplies, and it holds no credentials of its own. Relevant reports are things like a token leaking
into a log or an exception message, a URL built in a way that lets a record identifier escape its
path segment, or a response being parsed into something the caller did not ask for.

Anything about the weclapp service itself belongs to weclapp, not here.
