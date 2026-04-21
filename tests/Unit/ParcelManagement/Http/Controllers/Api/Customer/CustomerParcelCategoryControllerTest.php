<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Api\Customer;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\ParcelManagement\Http\Controllers\Api\Customer\ParcelCategoryController;
use Modules\ParcelManagement\Interfaces\ParcelCategoryInterface;

class CustomerParcelCategoryControllerTest extends TestCase
{

    /**
     * ==========================================
     * ParcelCategoryController - CustomerParcelCategoryControllerTest
     * ==========================================
     * 01. Test category fare list validation error returns 400
     * ==========================================
     */
    public function test_category_fare_list_validation_error(): void
    {
        $repo = Mockery::mock(ParcelCategoryInterface::class);
        $controller = new ParcelCategoryController($repo);

        $response = $controller->categoryFareList(Request::create('/', 'GET', []));

        $this->assertEquals(400, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelCategoryController - CustomerParcelCategoryControllerTest
     * ==========================================
     * 02. Test category fare list missing zone returns 200
     * ==========================================
     */
    public function test_category_fare_list_missing_zone_returns_200(): void
    {
        $repo = Mockery::mock(ParcelCategoryInterface::class);
        $controller = new ParcelCategoryController($repo);

        $request = Request::create('/', 'GET', ['limit' => 10, 'offset' => 1]);
        $response = $controller->categoryFareList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelCategoryController - CustomerParcelCategoryControllerTest
     * ==========================================
     * 03. Test category fare list success returns 200
     * ==========================================
     */
    public function test_category_fare_list_success_returns_200(): void
    {
        $repo = Mockery::mock(ParcelCategoryInterface::class);
        $repo->shouldReceive('get')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));

        $controller = new ParcelCategoryController($repo);
        $request = Request::create('/', 'GET', ['limit' => 10, 'offset' => 1]);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->categoryFareList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
