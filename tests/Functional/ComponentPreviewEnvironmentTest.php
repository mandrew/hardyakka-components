<?php

namespace Mandrew\HardyakkaComponents\Tests\Functional;

use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Environment;
use SilverStripe\Dev\FunctionalTest;
use Mandrew\HardyakkaComponents\Controllers\ComponentPreviewController;

class ComponentPreviewEnvironmentTest extends FunctionalTest
{
    /**
     * Test that component preview is blocked in live environment
     */
    public function testComponentPreviewBlockedInLiveMode()
    {
        // Store original env
        $originalEnv = Environment::getEnv('SS_ENVIRONMENT_TYPE');
        
        try {
            Environment::setEnv('SS_ENVIRONMENT_TYPE', 'live');
            
            // Try to access the component route
            $response = $this->get('/component');
            
            // Should get 404 in live mode
            $this->assertEquals(404, $response->getStatusCode());
        } finally {
            // Restore original env
            Environment::setEnv('SS_ENVIRONMENT_TYPE', $originalEnv);
        }
    }

    /**
     * Test that component preview is accessible in dev environment
     */
    public function testComponentPreviewAccessibleInDevMode()
    {
        // Store original env
        $originalEnv = Environment::getEnv('SS_ENVIRONMENT_TYPE');
        
        try {
            Environment::setEnv('SS_ENVIRONMENT_TYPE', 'dev');
            
            // Try to access the component route
            $response = $this->get('/component');
            
            // Should get 200 in dev mode (or at least not 404)
            $this->assertNotEquals(404, $response->getStatusCode());
        } finally {
            // Restore original env
            Environment::setEnv('SS_ENVIRONMENT_TYPE', $originalEnv);
        }
    }

    /**
     * Test that component preview is accessible in test environment
     */
    public function testComponentPreviewAccessibleInTestMode()
    {
        // Store original env
        $originalEnv = Environment::getEnv('SS_ENVIRONMENT_TYPE');
        
        try {
            Environment::setEnv('SS_ENVIRONMENT_TYPE', 'test');
            
            // Try to access the component route
            $response = $this->get('/component');
            
            // Should get 200 in test mode (or at least not 404)
            $this->assertNotEquals(404, $response->getStatusCode());
        } finally {
            // Restore original env
            Environment::setEnv('SS_ENVIRONMENT_TYPE', $originalEnv);
        }
    }
}
