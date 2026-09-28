# noirapi/phpmd-ruleset

Shared [PHPMD 3](https://github.com/phpmd/phpmd) ruleset for the NoirAPI framework and its apps.

PHPMD 3 parses PHP 8.4 syntax (property hooks, `new Foo()->bar()`), which PHPMD 2.15 can't.

## What's in it

| Ruleset | Rules |
|---|---|
| codesize, unusedcode, design | all |
| naming | all; `ShortVariable` allows `$id` |
| cleancode | `ErrorControlOperator`, `IfStatementAssignment`, `MissingImport` |

Left out on purpose:
- **cleancode's `StaticAccess`, `ElseExpression`, `BooleanArgumentFlag`**: style opinions.
- **cleancode's `UndefinedVariable`**: it reports static properties of other classes and traits as undefined variables.
- **controversial**: its CamelCase rules clash with snake_case properties that mirror DB columns, and a framework has to read superglobals.

Fix findings instead of excluding files. When a name is fixed by public API or an interface, suppress that one rule on that one symbol and give the reason:

```php
/** @SuppressWarnings("PHPMD.ShortMethodName") name fixed by SessionHandlerInterface. */
public function gc(int $max_lifetime): int|false
```

## Install

PHPMD 3 isn't tagged yet, so the root package has to accept dev versions:

```bash
composer require --dev noirapi/phpmd-ruleset phpmd/phpmd:3.x-dev@dev pdepend/pdepend:3.x-dev@dev
cp vendor/noirapi/phpmd-ruleset/pdepend.yml.dist pdepend.yml.dist
```

`pdepend.yml.dist` switches pdepend to its memory cache. PHPMD reads that file from the working directory. With pdepend's default file cache (`~/.pdepend`), the first run after a file changes can report findings from the file's old content too.

## Use

Reference the ruleset from your own `phpmd.xml` and add your project's tweaks on top:

```xml
<?xml version="1.0"?>
<ruleset name="my-app" xmlns="http://pmd.sf.net/ruleset/1.0.0">
    <description>My app</description>
    <rule ref="vendor/noirapi/phpmd-ruleset/phpmd.xml" />
</ruleset>
```

```json
"scripts": {
    "phpmd": "phpmd analyze app --format text --ruleset phpmd.xml --no-progress"
}
```

In the git-submodule layout, point `ref` at wherever the package is installed.

## Development

```bash
composer install
composer test    # runs the ruleset over tests/fixtures and checks exactly which rules fire
```
