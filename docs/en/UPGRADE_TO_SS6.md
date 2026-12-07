# Upgrading silverstripe/widgets to Silverstripe CMS 6

## Requirements

⚠️ BREAKING CHANGE: Update dependencies in `composer.json`:

| Package | From | To |
|---|---|---|
| `silverstripe/framework` | `^5` | `^6.0` |
| `silverstripe/cms` | `^5` | `^6.0` |
| `silverstripe/versioned` | `^2` | `^3.0` |
| `silverstripe/vendor-plugin` | `^2` | `^3.0` |

- `phpunit/phpunit` was removed from `require-dev`. Your project (or the framework's dev dependencies) must now supply PHPUnit.

**🚨 CRITICAL REVIEW REQUIRED: `phpunit/phpunit` is no longer required by this module, and `composer.json` was reformatted with 2-space indentation. Confirm your test tooling still installs the PHPUnit version you expect.**

## API changes

### `WidgetAreaEditor::Value()` replaced by `getFormattedValue()`

⚠️ BREAKING CHANGE: `Value()` is removed in favour of `getFormattedValue()` (matching the `FormField` API change).

- Replace calls to `WidgetAreaEditor::Value()` with `getFormattedValue()`.
- If you subclass `WidgetAreaEditor` and override `Value()`, rename the override to `getFormattedValue()`.

### Return types on `forTemplate()`

⚠️ BREAKING CHANGE: `forTemplate()` now declares a `: string` return type on:

- `SilverStripe\Widgets\Model\Widget::forTemplate($holder = true)`
- `SilverStripe\Widgets\Model\WidgetArea::forTemplate()`

Add `: string` to the signature of any subclass overrides, and make sure they always return a string (not `null`).

### Error handling in `WidgetContentControllerExtension`

⚠️ BREAKING CHANGE: When no widget is found, a `RuntimeException('No widget found')` is now thrown instead of `user_error(..., E_USER_ERROR)`. Catch `RuntimeException` if you relied on the old error behaviour.
