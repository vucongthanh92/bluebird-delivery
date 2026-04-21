<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Api\New\Customer;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\ParcelManagement\Http\Controllers\Api\New\Customer\ParcelCategoryController;
use Modules\ParcelManagement\Service\Interface\ParcelCategoryServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class NewParcelCategoryControllerTest extends TestCase
{

    /**
     * ==========================================
     * ParcelCategoryController - NewParcelCategoryControllerTest
     * ==========================================
     * 01. Test category fare list without zone returns 200
     * ==========================================
     */
    public function test_category_fare_list_missing_zone_returns_200(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $controller = new ParcelCategoryController($service);

        $request = Request::create('/', 'GET', []);
        $response = $controller->categoryFareList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelCategoryController - NewParcelCategoryControllerTest
     * ==========================================
     * 02. Test category fare list with zone returns 200
     * ==========================================
     */
    public function test_category_fare_list_success_returns_200(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('getBy')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));

        $controller = new ParcelCategoryController($service);
        $request = Request::create('/', 'GET', ['limit' => 10, 'offset' => 1]);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->categoryFareList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
