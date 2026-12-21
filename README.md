# Hardyakka Components

A reusable UI component library for SilverStripe CMS, allowing component driven development

## Installation

```bash
composer require mandrew/hardyakka-components
```

## Usage

### Zero-Configuration Preview

After installation, run:

```bash
vendor/bin/sake dev/build flush=all
```

Then visit: **`/component`**

This shows the default Navigation component without any page setup. The component preview is only available in `dev` and `test` environments.

### View Specific Components

Visit `/component/{name}` to preview a component:

- `/component/navigation` - Shows the Navigation component
- `/component/breadcrumbs` - Shows the Breadcrumbs component

### Configuration

Component CSS files can be configured per-site. Create `app/_config/hardyakka-components-css.yml`:

```yaml
---
Name: hardyakka-components-css
Only in: dev,test
---
Mandrew\HardyakkaComponents\Controllers\ComponentPreviewController:
  default_component_css_files:
    - 'normalize'
    - 'typography'
  component_css_files:
    navigation:
      - 'components/navigation'
    breadcrumbs:
      - 'components/breadcrumbs'
```

**Configuration structure:**
- `default_component_css_files` - CSS files loaded for **all** components (e.g., normalize, typography, base styles)
- `component_css_files` - Component-specific CSS files, organized by component name
  - Use lowercase component name as key (e.g., `navigation`, `breadcrumbs`)
  - List only component-specific CSS files here

**Benefits of this structure:**
- Eliminates duplication of common CSS files
- Easy to add new components without repeating shared styles
- Changes to default styles apply to all components
- Each component clearly shows its unique CSS requirements

## Components

### Navigation

Renders a site navigation menu using SilverStripe's SiteTree.

**Usage in templates:**
```silverstripe
<% with Navigation.make() %>
  $forTemplate
<% end_with %>
```

**Usage in PHP:**
```php
$nav = Mandrew\HardyakkaComponents\Navigation\Navigation::make(1);
echo $nav->forTemplate();
```

**Parameters:**
- `$menu_level` (int, default: 1) - Menu level to display

### Breadcrumbs

Renders breadcrumb navigation for page hierarchy.

**Usage in templates:**
```silverstripe
<% with Breadcrumbs.make($Page.ID) %>
  $forTemplate
<% end_with %>
```

**Usage in PHP:**
```php
$breadcrumbs = Mandrew\HardyakkaComponents\Breadcrumbs\Breadcrumbs::make($page_id);
echo $breadcrumbs->forTemplate();
```

**Parameters:**
- `$page_id` (int|null) - Page ID for breadcrumb generation (optional, for demo/testing)

## Development

### Running Tests

```bash
vendor/bin/phpunit hardyakka-components/tests
```

Or if running in Docker:

```bash
ddev exec php vendor/bin/phpunit hardyakka-components/tests
```

### Creating New Components

1. Create component class in `src/{ComponentName}/{ComponentName}.php`
2. Create template in `src/{ComponentName}/{ComponentName}.ss` (co-located with logic)
3. Create a static `make()` factory method
4. Add `forTemplate()` method using `__DIR__ . '/{ComponentName}.ss'`
5. Add to `component_map` in `_config/config.yml` (if in module) or app config
6. Create component CSS file in `themes/{theme}/css/components/{componentname}.css` (if needed)
7. Add component-specific CSS to `app/_config/hardyakka-components-css.yml` under `component_css_files` (if needed)
   ```yaml
   component_css_files:
     mycomponent:
       - 'components/mycomponent'
   ```
8. **Restart Docker**: `ddev restart` to clear PHP OPcache and config caches
9. Test via `/component/{name}` route

**Example component structure:**
```
src/MyComponent/
  MyComponent.php          (class with make() factory)
  MyComponent.ss          (template co-located with logic)

themes/hardyakka/css/components/
  mycomponent.css          (component-specific styles)
```

**Note:** Default styles (normalize, typography, etc.) are already configured in `default_component_css_files` and load for all components. Only add component-specific CSS to `component_css_files`.

### Troubleshooting

**New components not appearing or CSS not loading:**
- Run `ddev restart` to clear PHP OPcache and SilverStripe config caches
- After adding new components or updating config, container caches may need clearing
- Then run `vendor/bin/sake dev/build flush=all`

## Architecture

This module uses a component-driven architecture pattern:

- **Co-located logic and templates**: Each component's PHP class and template are stored together in the same folder
- **Factory pattern**: Components use `make()` static factory method instead of `create()`
- **Zero-configuration**: Module is fully self-contained with sensible defaults
- **Environment-aware routing**: Component preview is only available in `dev` and `test` environments
- **Flexible CSS loading**: Per-site CSS configuration allows different styling across deployments

## License

Proprietary - Mandrew / Hardyakka
