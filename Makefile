# SPDX-License-Identifier: AGPL-3.0-or-later
app_name=files_djvuviewer
build_dir=$(CURDIR)/build/artifacts
appstore_package=$(build_dir)/$(app_name).tar.gz

.PHONY: all dev build watch clean appstore

all: build

node_modules: package.json
	npm install

dev: node_modules
	npm run dev

build: node_modules
	npm run build

watch: node_modules
	npm run watch

clean:
	rm -rf js css build

appstore: build
	mkdir -p $(build_dir)
	tar czf $(appstore_package) --exclude-vcs -C $(CURDIR)/.. \
		$(app_name)/appinfo $(app_name)/css $(app_name)/img \
		$(app_name)/js $(app_name)/lib $(app_name)/templates
