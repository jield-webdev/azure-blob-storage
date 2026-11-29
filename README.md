# Azure Blob Storage PHP SDK

A Blob Storage client for PHP 8.3 and later, including PHP 8.6. The development
tools require PHP 8.4.1 or later. The SDK supports Guzzle 7.10+ and 8.6+.

## Development

With PHP 8.6, Composer, and Mago 1.61 installed:

```sh
composer install
composer check
```

`composer check` runs Mago formatting, lint, and analysis, the PHPUnit unit
suite, and PHPStan. The Mago baselines record existing diagnostics by file.
Use `mago lint --ignore-baseline` and `mago analyze --ignore-baseline` to see them.
The unit tests run without Azure credentials. To run them in the PHP 8.6 container:

```sh
docker compose run --rm --build php composer install
docker compose run --rm php composer test
```

## Functional tests

Run the opt-in functional tests against a disposable Azure test account or a
local Azurite Blob instance. The suite creates and deletes containers, changes
service configuration, and exercises public access.

```sh
docker run --rm -p 127.0.0.1:10000:10000 mcr.microsoft.com/azure-storage/azurite:3.38.0 \
  azurite-blob --blobHost 0.0.0.0 --inMemoryPersistence
```

In a separate terminal:

```sh
AZURE_STORAGE_TEST_CONNECTION_STRING='UseDevelopmentStorage=true' composer test-functional
```

For Azure, supply the test account's connection string in
`AZURE_STORAGE_TEST_CONNECTION_STRING`. The tier tests require their own
accounts and read `AZURE_STORAGE_TEST_CONNECTION_STRING_BLOB_ACCOUNT` and
`AZURE_STORAGE_TEST_CONNECTION_STRING_PREMIUM_ACCOUNT`. Tests skip when the
required account or emulator capability is unavailable.
