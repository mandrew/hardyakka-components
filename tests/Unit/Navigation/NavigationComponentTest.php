<?php

namespace Mandrew\HardyakkaComponents\Tests\Unit\Navigation;

use Mandrew\HardyakkaComponents\Navigation\Navigation;
use PHPUnit\Framework\TestCase;

class NavigationComponentTest extends TestCase
{
    public function testNavigationClassExists()
    {
        $this->assertTrue(class_exists(Navigation::class));
    }

    public function testNavigationCanBeInstantiated()
    {
        $reflection = new \ReflectionClass(Navigation::class);
        $this->assertTrue($reflection->isInstantiable());
    }

    public function testNavigationHasMakeMethod()
    {
        $this->assertTrue(method_exists(Navigation::class, 'make'));
    }

    public function testNavigationHasGetMenuMethod()
    {
        $this->assertTrue(method_exists(Navigation::class, 'getMenu'));
    }

    public function testNavigationHasForTemplateMethod()
    {
        $this->assertTrue(method_exists(Navigation::class, 'forTemplate'));
    }

    public function testNavigationMakeReturnsInstance()
    {
        $reflection = new \ReflectionClass(Navigation::class);
        $makeMethod = $reflection->getMethod('make');
        $this->assertTrue($makeMethod->isStatic());
    }

    public function testNavigationConstructorAcceptsMenuLevel()
    {
        $reflection = new \ReflectionClass(Navigation::class);
        $constructor = $reflection->getConstructor();
        $this->assertNotNull($constructor);
        $params = $constructor->getParameters();
        $this->assertEquals(1, count($params));
    }

    public function testNavigationDefaultMenuLevelIsOne()
    {
        $reflection = new \ReflectionClass(Navigation::class);
        $constructor = $reflection->getConstructor();
        $params = $constructor->getParameters();
        $this->assertTrue($params[0]->getDefaultValue() === 1);
    }

    public function testNavigationHasPrivateMenuLevelProperty()
    {
        $reflection = new \ReflectionClass(Navigation::class);
        $this->assertTrue($reflection->hasProperty('menu_level'));
        $property = $reflection->getProperty('menu_level');
        $this->assertTrue($property->isPrivate());
    }

    public function testNavigationImplementsViewableData()
    {
        $this->assertTrue(is_subclass_of(Navigation::class, 'SilverStripe\View\ViewableData'));
    }

    public function testNavigationTemplateFileExists()
    {
        $templatePath = dirname(__DIR__, 3) . '/src/Navigation/Navigation.ss';
        $this->assertFileExists($templatePath);
    }
}
