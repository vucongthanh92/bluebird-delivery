<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Web\Admin;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\ParcelManagement\Http\Controllers\Web\New\Admin\ParcelCategoryController;
use Modules\ParcelManagement\Http\Requests\ParcelCategoryStoreOrUpdateRequest;
use Modules\ParcelManagement\Service\Interface\ParcelCategoryServiceInterface;
use Modules\ParcelManagement\Entities\ParcelCategory;
use Modules\UserManagement\Entities\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class WebParcelCategoryControllerTest extends TestCase
{
    // Helper methods to create controller and request instances
    private function makeController($service): ParcelCategoryController
    {
        return new class($service) extends ParcelCategoryController {
            public function authorize($ability, $arguments = [])
            {
                return true;
            }
        };
    }

    // Helper method to create a validated request with authentication
    private function makeRequest(array $data): ParcelCategoryStoreOrUpdateRequest
    {
        $files = [];
        if (($data['category_icon'] ?? null) instanceof UploadedFile) {
            $files['category_icon'] = $data['category_icon'];
        }

        $request = ParcelCategoryStoreOrUpdateRequest::create('/', 'POST', $data, [], $files);
        $request->setContainer(app())->setRedirector(app('redirect'));
        $user = User::factory()->create();
        Auth::login($user);
        $request->validateResolved();
        return $request;
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 01. Test index returns view
     * ==========================================
     */
    public function test_index_returns_view(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('index')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));

        $controller = $this->makeController($service);
        $response = $controller->index(Request::create('/', 'GET', []));

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.category.index', $response->name());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 02. Test store creates and redirects back
     * ==========================================
     */
    public function test_store_creates_and_redirects_back(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('create')->once();

        $controller = $this->makeController($service);
        $request = $this->makeRequest([
            'category_name' => 'Small',
            'short_desc' => 'Desc',
            'dimension_text' => '10x10',
            'category_icon' => UploadedFile::fake()->image('icon.png'),
        ]);

        $response = $controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 03. Test edit returns view
     * ==========================================
     */
    public function test_edit_returns_view(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('findOne')->once()->andReturn(new ParcelCategory(['name' => 'Small']));

        $controller = $this->makeController($service);
        $response = $controller->edit('id-1');

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.category.edit', $response->name());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 04. Test update redirects to index
     * ==========================================
     */
    public function test_update_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('update')->once();

        $controller = $this->makeController($service);
        $request = $this->makeRequest([
            'id' => 'id-1',
            'category_name' => 'Updated',
            'short_desc' => 'Desc',
            'dimension_text' => '10x10',
        ]);

        $response = $controller->update($request, 'id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 05. Test destroy redirects to index
     * ==========================================
     */
    public function test_destroy_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('delete')->once()->andReturn(true);

        $controller = $this->makeController($service);
        $response = $controller->destroy('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 06. Test status returns JSON
     * ==========================================
     */
    public function test_status_returns_json(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('statusChange')->once()->andReturn(new ParcelCategory(['name' => 'Small']));

        $controller = $this->makeController($service);
        $request = Request::create('/', 'POST', ['id' => 'id-1', 'status' => true]);
        $response = $controller->status($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 07. Test download returns view
     * ==========================================
     */
    public function test_download_returns_view(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('export')->once()->andReturn(collect([]));

        $controller = $this->makeController($service);
        $request = Request::create('/', 'GET', []);

        $response = $controller->download($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.category.print', $response->name());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 08. Test log returns view
     * ==========================================
     */
    public function test_log_returns_view(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $controller = $this->makeController($service);

        $request = Request::create('/', 'GET', []);
        $response = $controller->log($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('adminmodule::activity-log', $response->name());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 09. Test trashed returns view
     * ==========================================
     */
    public function test_trashed_returns_view(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('trashedData')->once()->andReturn(new EloquentCollection([]));

        $controller = $this->makeController($service);
        $request = Request::create('/', 'GET', []);

        $response = $controller->trashed($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('parcelmanagement::admin.attributes.category.trashed', $response->name());
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 10. Test restore redirects to index
     * ==========================================
     */
    public function test_restore_redirects_to_index(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('restoreData')->once();

        $controller = $this->makeController($service);
        $response = $controller->restore('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }


    /**
     * ==========================================
     * WebParcelCategoryController - WebParcelCategoryControllerTest
     * ==========================================
     * 11. Test permanent delete redirects back
     * ==========================================
     */
    public function test_permanent_delete_redirects_back(): void
    {
        $service = Mockery::mock(ParcelCategoryServiceInterface::class);
        $service->shouldReceive('permanentDelete')->once()->andReturn(true);

        $controller = $this->makeController($service);
        $response = $controller->permanentDelete('id-1');

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }
}
