<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    private string|false $previousRender;

    protected function setUp(): void
    {
        $this->previousRender = getenv('RENDER');
        putenv('RENDER=true');
        parent::setUp();
    }

    protected function tearDown(): void
    {
        $this->previousRender === false ? putenv('RENDER') : putenv('RENDER='.$this->previousRender);
        parent::tearDown();
    }

    public function test_health_endpoint_is_available(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_render_proxy_preserves_https_in_links_and_forms(): void
    {
        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.1',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.1',
        ])->get('/login')->assertOk()
            ->assertSee('action="https://', false)
            ->assertDontSee('action="http://', false);
    }
}
