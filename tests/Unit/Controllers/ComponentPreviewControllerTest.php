<?php

namespace Mandrew\HardyakkaComponents\Tests\Unit\Controllers;

use Mandrew\HardyakkaComponents\Controllers\ComponentPreviewController;
use Mandrew\HardyakkaComponents\Navigation\Navigation;
use PHPUnit\Framework\TestCase;

class ComponentPreviewControllerTest extends TestCase
{
    public function testControllerClassExists()
    {
        $this->assertTrue(class_exists(ComponentPreviewController::class));
    }

    public function testControllerHasIndexMethod()
    {
        $this->assertTrue(method_exists(ComponentPreviewController::class, 'index'));
    }

    public function testControllerHasShowMethod()
    {
        $this->assertTrue(method_exists(ComponentPreviewController::class, 'show'));
    }

    public function testDefaultComponentConfigExists()
    {
        $reflection = new \ReflectionClass(ComponentPreviewController::class);
        $defaults = $reflection->getDefaultProperties();
        $this->assertArrayHasKey('default_component', $defaults);
        $this->assertEquals('Navigation', $defaults['default_component']);
    }

    public function testComponentMapConfigExists()
    {
        $reflection = new \ReflectionClass(ComponentPreviewController::class);
        $defaults = $reflection->getDefaultProperties();
        $this->assertArrayHasKey('component_map', $defaults);
        $this->assertIsArray($defaults['component_map']);
    }

    public function testAllowedActionsConfigured()
    {
        $reflection = new \ReflectionClass(ComponentPreviewController::class);
        $defaults = $reflection->getDefaultProperties();
        $this->assertArrayHasKey('allowed_actions', $defaults);
        $this->assertContains('index', $defaults['allowed_actions']);
        $this->assertContains('show', $defaults['allowed_actions']);
    }

    public function testUrlHandlersConfigured()
    {
        $reflection = new \ReflectionClass(ComponentPreviewController::class);
        $defaults = $reflection->getDefaultProperties();
        $this->assertArrayHasKey('url_handlers', $defaults);
        $this->assertArrayHasKey('$ComponentName', $defaults['url_handlers']);
        $this->assertEquals('show', $defaults['url_handlers']['$ComponentName']);
    }

    public function testNavigationComponentClassExists()
    {
        $this->assertTrue(class_exists(Navigation::class));
    }

    public function testControllerHasIsLiveEnvironmentMethod()
    {
        $this->assertTrue(method_exists(ComponentPreviewController::class, 'isLiveEnvironment'));
    }

    public function testControllerHasLoadComponentCssMethod()
    {
        $this->assertTrue(method_exists(ComponentPreviewController::class, 'loadComponentCss'));
    }

    public function testControllerHasGetComponentMethod()
    {
        $this->assertTrue(method_exists(ComponentPreviewController::class, 'getComponent'));
    }

    public function testComponentCssFilesConfigExists()
    {
        $reflection = new \ReflectionClass(ComponentPreviewController::class);
        $defaults = $reflection->getDefaultProperties();
        $this->assertArrayHasKey('component_css_files', $defaults);
        $this->assertIsArray($defaults['component_css_files']);
    }
}
