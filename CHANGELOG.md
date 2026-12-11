# Changelog

## [0.4.1](https://github.com/sightpress/theme-interface/compare/0.4.0...0.4.1) (2026-12-11)


### Bug fixes

* the theme preview workflow takes the locale and theme id through the environment (H-1.1) ([#19](https://github.com/sightpress/theme-interface/issues/19)) ([c2ef82b](https://github.com/sightpress/theme-interface/commit/c2ef82b21f4a0e3b04e3fcd45c89cd9d3a451f94))

## [0.4.0](https://github.com/sightpress/theme-interface/compare/0.3.0...0.4.0) (2026-12-03)


### Features

* list core's date, number and money functions for themes (I-9) ([#16](https://github.com/sightpress/theme-interface/issues/16)) ([90ee6be](https://github.com/sightpress/theme-interface/commit/90ee6be67fc36b8240393efbc20fac03a1dba13e))
* samples of every block type, code and scrim tokens, and title_in_content (TI-0.4) ([#14](https://github.com/sightpress/theme-interface/issues/14)) ([d8954dd](https://github.com/sightpress/theme-interface/commit/d8954dd0a7342aefb33bc10ece619a21c2f8d9c3))


### Documentation

* a site with one language gets no language switcher, and site.multilingual (I-10) ([#17](https://github.com/sightpress/theme-interface/issues/17)) ([7615d76](https://github.com/sightpress/theme-interface/commit/7615d7693244a0a16950966608084610badbc6fd))

## [0.3.0](https://github.com/sightpress/theme-interface/compare/0.2.1...0.3.0) (2026-11-26)


### ⚠ BREAKING CHANGES

* Screenshot and ThemeManifest::$screenshot are removed; ThemeManifest needs a previewDescription. Themes declare ^0.3.

### Features

* add the page_list, embed and sign_language_video samples to the preview page, and remove Screenshot (BL-2) ([#13](https://github.com/sightpress/theme-interface/issues/13)) ([ef86dde](https://github.com/sightpress/theme-interface/commit/ef86dded3890cef5e35bae5158f2d8706bdf4ec1))


### Documentation

* accept ADR 0001 (theme architecture) ([#11](https://github.com/sightpress/theme-interface/issues/11)) ([4798958](https://github.com/sightpress/theme-interface/commit/479895869a428bb6674d0f7a88deb3ee430e573c))

## [0.2.1](https://github.com/sightpress/theme-interface/compare/0.2.0...0.2.1) (2026-11-20)


### Features

* add the reusable theme preview workflows for pull requests (TI-0.2c) ([#9](https://github.com/sightpress/theme-interface/issues/9)) ([6d192e3](https://github.com/sightpress/theme-interface/commit/6d192e3140aab7be5a82146d5e642a0d0262e518))

## [0.2.0](https://github.com/sightpress/theme-interface/compare/0.1.1...0.2.0) (2026-11-20)


### ⚠ BREAKING CHANGES

* colors.light must define the six chart colours (chart-1 … chart-4, chart-grid, chart-text), and ThemeTokens::$chart is never null.

### Features

* add the preview page and previewDescription, and deprecate Screenshot (TI-0.2b) ([#7](https://github.com/sightpress/theme-interface/issues/7)) ([b502932](https://github.com/sightpress/theme-interface/commit/b502932ec7b127de9930de0d6cebc3072ac2f8ab))
* align the contract with M2: chart colours, search landmark, layouts (TI-0.2) ([#5](https://github.com/sightpress/theme-interface/issues/5)) ([605c76f](https://github.com/sightpress/theme-interface/commit/605c76f0aee9d8557cd1b103b40d2e6428a01ada))

## [0.1.1](https://github.com/sightpress/theme-interface/compare/0.1.0...0.1.1) (2026-11-19)


### Documentation

* add a code of conduct and a contributing guide ([#3](https://github.com/sightpress/theme-interface/issues/3)) ([b2bfe03](https://github.com/sightpress/theme-interface/commit/b2bfe03e0085dd93fcd8071ca9a5daf672872a3a))

## 0.1.0 (2026-11-16)


### Features

* add the theme contracts 0.1 (T-0) ([#1](https://github.com/sightpress/theme-interface/issues/1)) ([6e5621a](https://github.com/sightpress/theme-interface/commit/6e5621a3e0b2d1d1e3666999f0079fe39977e60e))
