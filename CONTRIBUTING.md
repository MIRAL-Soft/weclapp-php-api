# Contributing to weclapp-php-api

This is a small, focused library: a typed PHP client for the weclapp REST API v2. The aim is that
everything it claims about the API is true of the real API, so most of what follows is about
evidence rather than style.

## Getting set up

PHP 8.3 or 8.4, and Composer.

```sh
composer install
composer gates
```

`composer gates` runs the coding standard, the unit tests and the static analysis, in that order.
It is the same command CI runs, so if it passes here it passes there.

The individual gates, when you want them one at a time:

```sh
composer lint      # PHP_CodeSniffer against phpcs.xml
composer test      # PHPUnit, unit suite
composer analyse   # PHPStan
```

### Dependencies

`composer.lock` is committed. Composer ignores a library's lock file when it resolves this package
for a consumer, so the lock constrains nobody downstream; what it pins is the toolchain this
repository's own checks run on, which is the only way a working copy and CI can agree on a result.
Update it deliberately, in a commit of its own, rather than as a side effect of something else.

CI does not stop at the lock file. A second job resolves the oldest and the newest versions the
constraints in `composer.json` allow and runs the unit suite against both, because that range is
what a consumer can actually end up installing. Both jobs run `composer audit`, so a dependency
with a published advisory fails the build.

## The coding standard

PSR-12, configured in `phpcs.xml`. Two narrowings are written into that file with their reasons:
line endings are not checked, and the method name sniff does not apply to the test suite, whose
methods are named in snake_case because that reads better in a failure report.

Line length has a soft limit of 120 characters. It is a warning, not an error. Please stay under it
in new code; there is no need to rewrap unrelated lines in a file you are touching for something
else.

PHPStan runs at level 6 and has to stay clean. If your change needs an annotation to get there,
add the annotation rather than a baseline entry.

## Tests

The unit suite mocks HTTP and runs everywhere. It has to pass before anything is merged, and a
failing or flaky test gets fixed rather than skipped.

A bug fix comes with a test that reproduces the bug and fails without the fix. Please assert a
property rather than a snapshot: "the request carries this filter" rather than "the built URL is
exactly this string", so the test survives a legitimate change and still catches the interesting
case.

**Values that describe the weclapp API are read from the API, not written from memory.** This is
the one rule worth repeating. A test whose fixture was invented to match an assumption encodes the
same assumption as the code, and the suite goes green while both halves are wrong. Where you
cannot read the real value, say so in the test itself so a later reader can see which claims rest
on evidence.

The integration suite under `tests/Integration` talks to a real weclapp tenant. It needs
credentials in `tests/.env.test`, which is not in version control, it never runs in CI, and tests
that write are additionally gated behind `WECLAPP_ALLOW_WRITES=true`. You do not need it to
contribute. If you have a tenant and run it, use a test tenant.

## The OpenAPI specification

`openapi_v2.json` is the weclapp specification as served by the live API, refreshed with
`composer spec:update`. Do not edit it by hand. It is also incomplete: it carries only the
endpoints the tenant is licensed for, so a missing endpoint there proves nothing about the API.
Where the file and the live API disagree, the live API is right.

The same applies to the browser deep links in `src/Util/WebUrlBuilder.php`. That mapping table is
an allow-list of URL segments that somebody confirmed by opening the page. Do not extend it by
inferring the pattern, however regular the existing entries look: a wrong deep link still renders
as a link, gets stored in another system, and fails for a person weeks later.

## Pull requests

One logical change per pull request, with a description of what it does and why. Please run
`composer gates` before opening it.

Commit messages: a short summary line in the imperative, optionally a blank line and a body
explaining the reasoning. English, like everything else in the repository, including code,
comments and documentation.

House style, for what it is worth: the maintainers write prose without em-dash characters, using
commas, parentheses or separate sentences instead. A contribution is not rejected over
punctuation.

## What this project does not accept

- Credentials, tokens or tenant names in any committed file, including tests and examples. Use a
  short placeholder.
- Hand-edited generated output. Change the source and regenerate it.
- A breaking change to the public surface without a note saying so. This library is resolved from
  this repository by tag, so a consumer has no package index to warn them; a breaking change means
  the next major version and it gets written into the changelog in those words.
- New dependencies without a reason. The current set is Guzzle and three PSR interfaces, and that
  is meant to stay small.

## Licence

MIT, see `LICENSE`. By contributing you agree that your contribution is licensed the same way.
