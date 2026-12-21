<?php

namespace Mandrew\HardyakkaComponents\Controllers;

use SilverStripe\Control\Controller;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Environment;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\Requirements;

class ComponentPreviewController extends Controller
{
    private static string $default_component = 'Navigation';
    private static array $component_map = [];
    private static array $default_component_css_files = [];
    private static array $component_css_files = [];
    
    private static $allowed_actions = [
        'index',
        'show'
    ];
    
    private static $url_handlers = [
        '$ComponentName' => 'show'
    ];

    private $component;

    public function index(HTTPRequest $request = null)
    {
        if ($this->isLiveEnvironment()) {
            return $this->httpError(404);
        }

        $defaultComponent = Config::inst()->get(self::class, 'default_component');
        $componentClass = $this->getComponentClass($defaultComponent);

        if (!$componentClass) {
            return $this->renderError("Default component '$defaultComponent' not found");
        }

        try {
            $component = $componentClass::make();
            $this->component = $component;
            $this->loadComponentCss($defaultComponent);
        } catch (\Exception $e) {
            return $this->renderError("Error instantiating component: " . $e->getMessage());
        }

        return $this->renderWith(__DIR__ . '/ComponentPreviewController.ss');
    }

    public function show(HTTPRequest $request)
    {
        if ($this->isLiveEnvironment()) {
            return $this->httpError(404);
        }

        $componentName = $request->param('ComponentName');

        if (!$componentName) {
            return $this->index($request);
        }

        $componentClass = $this->getComponentClass($componentName);

        if (!$componentClass) {
            return $this->renderError("Component '$componentName' not found");
        }

        try {
            $component = $componentClass::make();
            $this->component = $component;
            $this->loadComponentCss($componentName);
        } catch (\Exception $e) {
            return $this->renderError("Error instantiating component: " . $e->getMessage());
        }

        return $this->renderWith(__DIR__ . '/ComponentPreviewController.ss');
    }

    private function isLiveEnvironment(): bool
    {
        $env = Environment::getEnv('SS_ENVIRONMENT_TYPE');
        return $env === 'live';
    }

    private function getComponentClass(?string $name): ?string
    {
        if (!$name) {
            return null;
        }

        $componentMap = Config::inst()->get(self::class, 'component_map');
        $lowerName = strtolower($name);

        if ($componentMap && isset($componentMap[$lowerName])) {
            return $componentMap[$lowerName];
        }

        // Fallback: Try the auto-discovered class pattern
        $possibleClass = 'Mandrew\HardyakkaComponents\\' . ucfirst($name) . '\\' . ucfirst($name);

        if (class_exists($possibleClass)) {
            return $possibleClass;
        }

        return null;
    }

    private function loadComponentCss(string $componentName): void
    {
        // Load default CSS files for all components
        $defaultCssConfig = Config::inst()->get(self::class, 'default_component_css_files');
        if ($defaultCssConfig) {
            foreach ($defaultCssConfig as $cssFile) {
                Requirements::themedCSS($cssFile);
            }
        }

        // Load component-specific CSS files
        $componentCssConfig = Config::inst()->get(self::class, 'component_css_files');
        $componentKey = strtolower($componentName);
        $componentSpecificCssFiles = $componentCssConfig[$componentKey] ?? [];

        foreach ($componentSpecificCssFiles as $cssFile) {
            Requirements::themedCSS($cssFile);
        }
    }

    public function getComponent()
    {
        if (!isset($this->component)) {
            return '';
        }
        
        try {
            $output = (string) $this->component->forTemplate();
            return DBHTMLText::create()->setValue($output);
        } catch (\Exception $e) {
            return $this->renderError("Error rendering component: " . $e->getMessage());
        }
    }

    private function renderError(string $message): string
    {
        $html = '<div class="component-error" style="padding: 20px; border: 2px solid #d32f2f; background: #ffebee; color: #b71c1c; border-radius: 4px;">';
        $html .= '<strong>Component Error:</strong> ' . htmlspecialchars($message);
        $html .= '</div>';
        return $html;
    }
}

