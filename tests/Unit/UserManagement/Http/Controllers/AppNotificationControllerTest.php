<?php

namespace Tests\Unit\UserManagement\Http\Controllers\Api;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\UserManagement\Http\Controllers\Api\AppNotificationController;
use Modules\UserManagement\Interfaces\AppNotificationInterface;

class AppNotificationControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 01. index - missing limit/offset → 400
     */
    public function test_index_validation_fails_returns_400(): void
    {
        $service = Mockery::mock(AppNotificationInterface::class);
        $controller = new AppNotificationController($service);

        $response = $controller->index(Request::create('/', 'GET', []));
        $this->assertSame(400, $response->getStatusCode());
    }

    /**
     * 02. index - valid request → 200
     */
    public function test_index_success_returns_200(): void
    {
        $service = Mockery::mock(AppNotificationInterface::class);
        $service->shouldReceive('get')->once()->andReturn(
            new LengthAwarePaginator([], 0, 10, 1)
        );

        $controller = new AppNotificationController($service);
        $request = Request::create('/', 'GET', ['limit' => 10, 'offset' => 1]);

        $response = $controller->index($request);
        $this->assertSame(200, $response->getStatusCode());
    }
}
