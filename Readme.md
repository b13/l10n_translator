# L10n Translator for TYPO3—Edit Translated Labels in the Backend

L10n Translator manages the label files in the `var/labels` folder of a TYPO3
installation. Editors translate or change the labels of all configured files in
a backend module, and CLI commands keep the files complete and clean when
extensions add or remove labels.

## Compatibility

TYPO3 v14, PHP 8.3+. For TYPO3 v11.5 and v12.4, use the 5.x release line.

## Installation

```bash
composer req b13/l10n-translator
```

## Configuration

Add all paths to XLF files you want to handle with this extension (e.g. `news/Resources/Private/Language/locallang.xlf`)
alongside all languages you want to support in the extension configuration
(Admin Tools > Settings > Extension Configuration > l10n_translator).

## Features

* Create missing files in the `var/labels` folder (CLI)
* Create missing labels in files in the `var/labels` folder (CLI)
* Remove obsolete labels in the `var/labels` folder (CLI)
* Check the integrity of language files in the `var/labels` folder (CLI)
* Edit existing labels in a custom backend module (BE)

Updating the language packs in TYPO3 replaces the files in `var/labels` for every extension that
has a language pack, including your changes.

L10n Translator changes labels for the whole installation. To change frontend labels per site
and language, right on the page, see
[Site Labels](https://b13.com/products/site-labels-for-typo3?utm_source=readme&utm_medium=referral&utm_campaign=l10n-translator),
our commercial extension for TYPO3 v14.

## CLI Examples

Create all missing files in `var/labels/de`. This will create copies of all configured files that are not there yet.

```bash
vendor/bin/typo3 l10nTranslator:create:missingFiles de
```

Create all missing labels in `var/labels/es` in all configured files.

```bash
vendor/bin/typo3 l10nTranslator:create:missingLabels es --file=powermail/Resources/Private/Language/locallang.xlf
```

Create all missing labels for powermail in spanish and fill the source language with german labels.

```bash
vendor/bin/typo3 l10nTranslator:create:missingLabels es --file=powermail/Resources/Private/Language/locallang.xlf --sourceLanguage=de
```

Create all missing files or labels for all configured languages:

```bash
vendor/bin/typo3 l10nTranslator:create:missingFiles all
vendor/bin/typo3 l10nTranslator:create:missingLabels all
```

Create all missing files or labels for all languages of all sites:

```bash
vendor/bin/typo3 l10nTranslator:create:missingFiles system
vendor/bin/typo3 l10nTranslator:create:missingLabels system
```

Remove all obsolete labels from locallang files in `var/labels`. Obsolete are labels that have been removed in the original file.

```bash
vendor/bin/typo3 l10nTranslator:remove:obsoleteLabels
```

List the configured files, or check the integrity of the language files:

```bash
vendor/bin/typo3 l10nTranslator:list
vendor/bin/typo3 l10nTranslator:integrity:list
vendor/bin/typo3 l10nTranslator:integrity:show
```

## License

GPL-2.0-or-later, see LICENSE.txt.

## Credits

L10n Translator was created by Achim Fritz, Daniel Goerz, and Michael Giek and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=l10n-translator), Stuttgart, Germany.

[Find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=l10n-translator)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.
