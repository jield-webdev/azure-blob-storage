COMPOSER ?= composer
PHP ?= php

.PHONY: build help install cs coverage test test-functional static baseline clean

build: install ## Installs dependencies and runs the development checks
	$(COMPOSER) check

help: ## Lists the available targets
	@awk 'BEGIN {FS = ":.*## "} /^[a-zA-Z0-9_-]+:.*## / {printf "%-20s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

install: ## Installs Composer dependencies
	$(COMPOSER) install

cs: ## Checks formatting and code style with Mago
	$(COMPOSER) cs

coverage: ## Collects coverage with PHPUnit
	$(PHP) vendor/bin/phpunit --coverage-text --coverage-clover=.build/logs/clover.xml

test: ## Runs the unit tests
	$(COMPOSER) test

test-functional: ## Runs the opt-in Azure functional tests
	$(COMPOSER) test-functional

static: ## Runs PHPStan
	$(COMPOSER) phpstan

baseline: ## Generates a PHPStan baseline
	$(COMPOSER) phpstan -- --generate-baseline

clean: ## Removes build and vendor files
	rm -rf .build vendor
