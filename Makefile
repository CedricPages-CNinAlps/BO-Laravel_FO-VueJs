.DEFAULT_GOAL = help
.PHONY: help ssh design restart stop start ide-helper fix fix-php fix-prettier renew-app cache renew-rights ci check-files tests cs phpstan stan fix-stan unit queue-listen clean dist-clean db-reset update upgrade preprod local

include .env

COMPOSE = docker-compose
RUN = docker-compose run --rm app bash -c
EXEC = docker exec -u www -t dk_grpmo_app
INTERACTIVE_EXEC = docker exec -ti dk_grpmo_app
COMPOSE_HTTP_TIMEOUT = 300

help:	## Show this help
	@grep -h -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'
	@echo ''

ssh:	## Acces to the dk_grpmo_app
	@$(INTERACTIVE_EXEC) bash

design:	## Acces to the dk_sp_app
	@$(INTERACTIVE_EXEC) bash -c "yarn watch-poll"

restart: start	## Execute stop and start

stop:	## Stop and clear the project
	bash ./.scripts/make/project/stop.sh "$(RUN)"

start: stop	## Start the project
	bash ./.scripts/make/project-preprod/start.sh

ide-helper:	## Create or renew the file used by ide
	bash ./.scripts/make/project-preprod/ide-helper.sh

fix: fix-php fix-prettier	## Remove the .php_cs.cache, run the PHP-CS-Fixer and Prettier to fix the files

fix-php:	## Remove the .php_cs.cache, run the PHP-CS-Fixer to fix the files
	bash ./.scripts/make/project-preprod/fix-php.sh

fix-prettier:	## Run the Prettier to fix the files
	bash ./.scripts/make/project-preprod/fix-prettier.sh

renew-app:	## Renew the app
	bash ./.scripts/make/project-preprod/renew-app.sh

cache:	## Renew the cache
	bash ./.scripts/make/project/cache.sh "$(RUN)"

renew-rights:	## Renew the rights for the projects
	bash ./.scripts/make/project/renew-rights.sh "$(RUN)"

ci: check-files tests	## Run the check-files and tests pipelines

check-files: cs phpstan	## Run the PHP-CS-Fixer and Prettier with PHPstan pipelines

tests: unit	## Run the PHPUnit

cs:	## Run the PHP-CS-Fixer and Prettier pipeline
	bash ./.scripts/make/tests/cs.sh

phpstan:	## Run the PHPstan pipeline
	bash ./.scripts/make/tests/phpstan.sh

stan: phpstan	## Run the PHPstan pipeline

fix-stan: fix phpstan	## Run the fix and php-stan

unit:	## Run the PHPUnit pipeline
	bash ./.scripts/make/tests/unit.sh "$(RUN)"

queue-listen:	## Show the queue listen by artisan through docker
	bash ./.scripts/make/project-preprod/queue-listen.sh

clean:	## Clean the Laravel cache, view, config, route and delete some directories
	bash ./.scripts/make/project-preprod/clean.sh

dist-clean: clean	## In addition to "clean" delete the node_modules and vendor directories
	bash ./.scripts/make/project-preprod/dist-clean.sh

db-reset:	## Rebuild, migrate and seed the database
	bash ./.scripts/make/project-preprod/db-reset.sh

update:	## Update the depencencies of node_modules and vendor directories
	bash ./.scripts/make/project-preprod/update.sh

upgrade:	## Upgrade the depencencies of node_modules and vendor directories
	bash ./.scripts/make/project-preprod/upgrade.sh

preprod:	## Build for preproduction
	bash ./.scripts/make/project-preprod/preprare-preprod.sh

prod:	## Build for preproduction
	bash ./.scripts/make/project-preprod/preprare-prod.sh

local:	## Build for local
	bash ./.scripts/make/project-preprod/preprare-local.sh
