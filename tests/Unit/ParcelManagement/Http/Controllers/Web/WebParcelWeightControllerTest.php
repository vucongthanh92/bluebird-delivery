<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Web\Admin;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\BusinessManagement\Interfaces\BusinessSettingInterface;
use Modules\ParcelManagement\Entities\ParcelWeight;
use Modules\ParcelManagement\Http\Controllers\Web\New\Admin\ParcelWeightController;
use Modules\ParcelManagement\Http\Requests\ParcelWeightStoreOrUpdateRequest;
use Modules\ParcelManagement\Service\Interface\ParcelWeightServiceInterface;
use Modules\UserManagement\Entities\User;
use Illuminate\Support\Facades\Auth;

class WebParcelWeightControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function makeController($service, $businessInfo): ParcelWeightController
    {
        return new class($service, $businessInfo) extends ParcelWeightController {
            public function authorize($ability, $arguments = [])
            {
                return true;
            }
        };
    }

    // Helper method to create a validated request with authentication
    private function makeRequest(array $data): ParcelWeightStoreOrUpdateRequest
    {
        $request = ParcelWeightStoreOrUpdateRequest::create('/', 'POST', $data);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $user = User::factory()->create();
        Auth::login($user);
        $request->validateResolved();
        return $request;
    }

    public function test_index_returns_view(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('index')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $businessInfo->shouldReceive('getBy')->once()->andReturn((object) ['value' => 'kg']);

        $controller = $this->makeController($service, $businessInfo);
        $response = $controller->index(Request::create('/', 'GET', []));

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.weight.index', $response->name());
    }


    public function test_store_with_overlap_redirects_back(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('getAll')->once()->andReturn(new EloquentCollection([
            (object) ['min_weight' => 1, 'max_weight' => 5],
        ]));
        $service->shouldReceive('create')->never();

        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $controller = $this->makeController($service, $businessInfo);

        $request = $this->makeRequest([
            'min_weight' => 2,
            'max_weight' => 4,
        ]);

        $response = $controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_store_success_creates_and_redirects_back(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('getAll')->once()->andReturn(new EloquentCollection([
            (object) ['min_weight' => 1, 'max_weight' => 5],
        ]));
        $service->shouldReceive('create')->once();

        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $controller = $this->makeController($service, $businessInfo);

        $request = $this->makeRequest([
            'min_weight' => 6,
            'max_weight' => 10,
        ]);

        $response = $controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_edit_returns_view(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $weight = new ParcelWeight(['min_weight' => 1, 'max_weight' => 5]);
        $weight->id = 'id-1';
        $service->shouldReceive('findOne')->once()->andReturn($weight);
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $businessInfo->shouldReceive('getBy')->once()->andReturn((object) ['value' => 'kg']);

        $controller = $this->makeController($service, $businessInfo);
        $response = $controller->edit('id-1');

        $this->assertInstanceOf(View::class, $response);
    }

    public function test_update_with_overlap_redirects_back(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('getAll')->once()->andReturn(new EloquentCollection([
            (object) ['id' => 'id-1', 'min_weight' => 1, 'max_weight' => 5],
            (object) ['id' => 'id-2', 'min_weight' => 6, 'max_weight' => 10],
        ]));
        $updatedWeight = new ParcelWeight(['min_weight' => 6, 'max_weight' => 10]);
        $updatedWeight->id = 'id-2';
        $service->shouldReceive('findOne')->once()->andReturn($updatedWeight);
        $service->shouldReceive('update')->never();

        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $controller = $this->makeController($service, $businessInfo);

        $request = $this->makeRequest([
            'id' => 'id-2',
            'min_weight' => 4,
            'max_weight' => 8,
        ]);

        $response = $controller->update($request, 'id-2');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_update_success_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('getAll')->once()->andReturn(new EloquentCollection([
            (object) ['id' => 'id-1', 'min_weight' => 1, 'max_weight' => 5],
            (object) ['id' => 'id-2', 'min_weight' => 6, 'max_weight' => 10],
        ]));
        $updatedWeight = new ParcelWeight(['min_weight' => 6, 'max_weight' => 10]);
        $updatedWeight->id = 'id-2';
        $service->shouldReceive('findOne')->once()->andReturn($updatedWeight);
        $service->shouldReceive('update')->once();

        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $controller = $this->makeController($service, $businessInfo);

        $request = $this->makeRequest([
            'id' => 'id-2',
            'min_weight' => 11,
            'max_weight' => 15,
        ]);

        $response = $controller->update($request, 'id-2');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_destroy_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('delete')->once()->andReturn(true);
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $response = $controller->destroy('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_status_returns_json(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $statusModel = new ParcelWeight(['min_weight' => 1, 'max_weight' => 5, 'is_active' => true]);
        $statusModel->id = 'id-1';
        $service->shouldReceive('statusChange')->once()->andReturn($statusModel);
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $request = Request::create('/', 'POST', ['id' => 'id-1', 'status' => true]);
        $response = $controller->status($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_download_returns_view(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('export')->once()->andReturn(collect([]));
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $request = Request::create('/', 'GET', []);
        $response = $controller->download($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.weight.print', $response->name());
    }

    public function test_log_returns_view(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $request = Request::create('/', 'GET', []);
        $response = $controller->log($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('adminmodule::activity-log', $response->name());
    }

    public function test_trashed_returns_view(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('trashedData')->once()->andReturn(new EloquentCollection([]));
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);
        $businessInfo->shouldReceive('getBy')->once()->andReturn((object) ['value' => 'kg']);

        $controller = $this->makeController($service, $businessInfo);
        $request = Request::create('/', 'GET', []);
        $response = $controller->trashed($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.weight.trashed', $response->name());
    }

    public function test_restore_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('restoreData')->once();
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $response = $controller->restore('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_permanent_delete_redirects_back(): void
    {
        $service = Mockery::mock(ParcelWeightServiceInterface::class);
        $service->shouldReceive('permanentDelete')->once()->andReturn(true);
        $businessInfo = Mockery::mock(BusinessSettingInterface::class);

        $controller = $this->makeController($service, $businessInfo);
        $response = $controller->permanentDelete('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }
}
