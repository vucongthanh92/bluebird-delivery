<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Http\Controllers\LandingPageController;
use Modules\BusinessManagement\Service\Interface\BusinessSettingServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class LandingPageControllerTest extends TestCase
{
    public function test_landing_page_controller_returns_index_view()
    {
        $mockController = Mockery::mock(BusinessSettingServiceInterface::class);
        $mockController->shouldReceive('findOneBy')
            ->andReturnUsing(function ($criteria) {
                return null;
            });
        $mockController->shouldReceive('getBy')
            ->andReturnUsing(function ($criteria) {
                return new Collection([
                    (object) ['value' => ['status' => 1]],
                ]);
            });

        $controller = new LandingPageController($mockController);
        $response = $controller -> index();

        $this -> assertEquals('landing-page.index', $response->name());
    }

    public function test_langdingpage_controller_aboutUs()
    {
        $mockController = Mockery::mock(BusinessSettingServiceInterface::class);
        $mockController->shouldReceive('findOneBy')
            ->andReturnUsing(function ($criteria) {
                return null;
            });

        $controller = new LandingPageController($mockController);
        $response = $controller -> contactUs();

        $this -> assertEquals('landing-page.contact', $response->name());
    }

    public function test_langdingpage_controller_privacy()
    {
        $mockController = Mockery::mock(BusinessSettingServiceInterface::class);
        $mockController->shouldReceive('findOneBy')
            ->andReturnUsing(function ($criteria) {
                return null;
            });

        $controller = new LandingPageController($mockController);
        $response = $controller -> privacy();

        $this -> assertEquals('landing-page.privacy', $response->name());
    }

    public function test_langdingpage_controller_terms()
    {
        $mockController = Mockery::mock(BusinessSettingServiceInterface::class);
        $mockController->shouldReceive('findOneBy')
            ->andReturnUsing(function ($criteria) {
                return null;
            });

        $controller = new LandingPageController($mockController);
        $response = $controller -> terms();

        $this -> assertEquals('landing-page.terms', $response->name());
    }
}
