Docker PHP API
==============

Generated API client from the OpenAPI specification of [Docker](https://www.docker.com/),
using the [Jane](https://github.com/janephp/janephp) OpenAPI client generator.

[![Documentation](https://img.shields.io/badge/docs-Mintlify-blue?style=flat-square)](https://docker-php.mintlify.site/)
[![Latest Version](https://img.shields.io/packagist/v/docker-php/docker-php-api.svg?style=flat-square)](https://packagist.org/packages/docker-php/docker-php-api)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Total Downloads](https://img.shields.io/packagist/dt/docker-php/docker-php-api.svg?style=flat-square)](https://packagist.org/packages/docker-php/docker-php-api)

## Documentation

The [Docker PHP documentation](https://docker-php.mintlify.site/) covers the
3.0 client, API versioning and migration.

## New maintainers

After this repository was archived, the code was forked in
[beluga-php/docker-php-api](https://github.com/beluga-php/docker-php-api), where
maintenance and improvements continued.

We later contacted [joelwurtz](https://github.com/joelwurtz) and agreed to take over
maintenance of the original `docker-php/docker-php-api` repository to give you a
better upgrade path. Development will continue here, and we will archive
`beluga-php/docker-php-api` once the migration is complete.

Version `7.1.57.1` of this package targets Docker Engine API v1.57. It works
with the [Docker PHP client](https://github.com/docker-php/docker-php) 4.1 or
later. Each Docker API version has its own branch and release line.

## Requirements

- PHP 8.2 or later, with the `mbstring` extension.
- [Composer](https://getcomposer.org/).
- Access to a Docker daemon that accepts API v1.57 requests.

## Usage

For most applications, use the [docker-php client](https://github.com/docker-php/docker-php)
instead of this package directly. It adds connection handling and decoded log
and exec streams. Require this API line next to it to use Docker API v1.57:

```bash
composer require "docker-php/docker-php:^4.1" "docker-php/docker-php-api:>=7.1.57.0 <7.1.58.0"
```

See the [client README](https://github.com/docker-php/docker-php#usage) for examples.

If your application depends directly on the generated client or models, require
the matching API line:

```bash
composer require "docker-php/docker-php-api:>=7.1.57.0 <7.1.58.0"
```

For direct client use, provide compatible PSR-18, PSR-17 and PSR-7 implementations
and configure the daemon connection on your HTTP client. The PHP namespace
remains `Docker\API`.

## Versioning

See the official [Docker Engine API v1.57 reference](https://docs.docker.com/reference/api/engine/version/v1.57/)
for endpoint descriptions, parameters and response schemas matching this API line.

This package does not follow semantic versioning. It retains the four-part
version scheme used by previous releases:

- The first number is the Jane major version used to generate the code.
- The second and third numbers are the Docker Engine API version.
- The last number is the revision for that API specification.

For example, `7.1.57.0` is Docker Engine API v1.57 generated with Jane 7,
revision 0. Version `3.0` refers to the Docker PHP client, not this package.

Pin one Docker API line. Use `>=7.1.57.0 <7.1.58.0` to allow newer revisions of
API v1.57 without changing specifications. Avoid broad constraints such as
`^7.1.57.0`, which also allow different Docker API versions. See
[Composer's version constraints](https://getcomposer.org/doc/articles/versions.md).

Each API line has its own generated endpoints and models. Changing the version
in request URLs does not add fields or endpoints from another specification.

## Migrating to the new releases

### From docker-php-api 4.x

The new package requires PHP 8.2 or later and PSR-7 v2. Review
endpoint signatures and model types before upgrading from Jane 4-generated code.
Change an explicit `docker-php/docker-php-api:4.1.*` requirement to the API v1.57
range above.

If you also use `docker-php/docker-php`, upgrade it to 4.1 at the same time and
follow its [migration guide](https://docker-php.mintlify.site/migration).
Resolve the dependency changes together, test your application and commit the
updated `composer.lock`.

### From beluga-php

Replace an explicit `beluga-php/docker-php-api` requirement with
`docker-php/docker-php-api:>=7.1.57.0 <7.1.58.0`. If your application only requires
the Docker PHP client, switch to `docker-php/docker-php:^4.1` and let it install
the API dependency.

The `Docker\API` namespace is unchanged. Use one package family at a time: the
Beluga and original packages contain the same PHP classes. Replace any Beluga
client requirement at the same time, test the application and commit its updated
`composer.lock`.

## Generation

This API line is generated from [spec/v1.57.json](spec/v1.57.json). The spec is
the Swagger 2.0 version Docker generates from its OpenAPI 3.2 specification,
[`api/docs/v1.57-swagger.yaml`](https://github.com/moby/moby/blob/28396bf4817db0f6619d6656cded0877aae11293/api/docs/v1.57-swagger.yaml)
at commit `28396bf4817d` (tag `api/v1.57.0`), converted to OpenAPI 3 with `swagger2openapi` 7.0.8. The code was
generated with Jane 7.14.4 using the configuration in [.jane-openapi](.jane-openapi).

Since `7.1.57.1` the package does not depend on Jane's runtime packages.
`jane-php/json-schema-runtime` and `jane-php/open-api-runtime` have security
advisories that are fixed only in Jane 8, and Jane 8 generates models with
public properties instead of getters and setters. This package now has its own
copies of the three things it used from those runtimes:

- `Docker\API\Runtime\Reference` replaces Jane's `Reference`. It keeps the
  `$ref` text of a response and never loads it.
- `Docker\API\Exception\MalformedJsonException` replaces Jane's exception of
  the same name and implements `Docker\API\Exception\ApiException`.
- The client sends the `X-Jane-Authentication` scopes header by name instead of
  reading it from Jane's `AuthenticationRegistry`. No Docker endpoint declares
  authentication scopes, so the header is never sent.

Jane 7's generator has advisories of its own, so this line is no longer
regenerated. Fixes to it are made by hand and released as new revisions.

## Credits

This package was created by [Joel Wurtz](https://github.com/joelwurtz).

## License

[MIT](LICENSE).
