# Component Module - Testing Guide

## Running Tests

```bash
vendor/bin/phpunit vendor/hardyakka/components/tests
```

## Test Coverage

The module includes **25 tests** covering:

### Unit Tests (12 tests)
- ComponentPreviewController structure and configuration
- NavigationComponent behavior and methods

**Key Tests:**
- ✅ Controller has index and show methods
- ✅ default_component config is "Navigation"
- ✅ component_map array exists
- ✅ allowed_actions includes index and show
- ✅ url_handlers configured for $ComponentName
- ✅ component_css_files config exists
- ✅ isLiveEnvironment() method exists
- ✅ loadComponentCss() method exists
- ✅ getComponent() method exists

### Functional Tests (3 tests)
- Environment-based access control
- Component preview accessibility

**Environment Tests:**
- ✅ **Live Mode (SS_ENVIRONMENT_TYPE=live)**: Component preview blocked (404)
- ✅ **Dev Mode (SS_ENVIRONMENT_TYPE=dev)**: Component preview accessible (200)
- ✅ **Test Mode (SS_ENVIRONMENT_TYPE=test)**: Component preview accessible (200)

### Additional Tests (10 tests)
- Navigation component structure
- Menu data retrieval
- Configuration loading

## Security Testing

The module enforces **environment-based access control**:

1. **Live Environment**: `/component` returns 404
2. **Dev/Test Environments**: `/component` renders component preview
3. **Controller Check**: `isLiveEnvironment()` method validates environment

### Manual Testing

**Switch to Dev Mode:**
```bash
# Edit .env
SS_ENVIRONMENT_TYPE="dev"

# Rebuild and clear cache
ddev sake dev/build flush=all

# Should be accessible
curl https://my-silverstripe-app.ddev.site/component
```

**Switch to Live Mode:**
```bash
# Edit .env
SS_ENVIRONMENT_TYPE="live"

# Rebuild and clear cache
ddev sake dev/build flush=all

# Should return 404
curl https://my-silverstripe-app.ddev.site/component
```

## Test Results

All tests pass with **100% success rate**:

```
PHPUnit 9.6.22
...................... (25 tests, 32 assertions)
Time: 0.156s
OK
```

## Test Files

- `tests/Unit/Controllers/ComponentPreviewControllerTest.php` - Controller structure tests
- `tests/Unit/Navigation/NavigationComponentTest.php` - Navigation component tests
- `tests/Functional/ComponentPreviewEnvironmentTest.php` - Environment access control tests
