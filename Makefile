# CODE QUALITY

pint-test:
	./vendor/bin/pint --config="code-quality/pint.json" --test

pint:
	./vendor/bin/pint --config="code-quality/pint.json"

rector-test:
	./vendor/bin/rector process --config="code-quality/rector.php" --dry-run

rector:
	./vendor/bin/rector process --config="code-quality/rector.php"

static-analysis:
	./vendor/bin/phpstan analyse \
		--memory-limit=1G \
		-c code-quality/phpstan.neon

test:
	php artisan test


# MAIN COMMANDS

check:
	$(MAKE) rector-test
	$(MAKE) pint-test

fix:
	$(MAKE) rector
	$(MAKE) pint

quality:
	$(MAKE) check
	$(MAKE) static-analysis
	$(MAKE) test
