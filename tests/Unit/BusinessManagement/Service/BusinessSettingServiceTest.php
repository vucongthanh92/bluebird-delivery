<?php

namespace Tests\Unit\BusinessManagement\Service;

use Mockery;
use Modules\BusinessManagement\Repository\BusinessSettingRepositoryInterface;
use Modules\BusinessManagement\Repository\NotificationSettingRepositoryInterface;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Modules\BusinessManagement\Service\BusinessSettingService;
use Modules\UserManagement\Repository\UserRepositoryInterface;
use Tests\TestCase;

class BusinessSettingServiceTest extends TestCase
{
    private function makeSettingModel(string $id, array $value = []): BusinessSetting
    {
        $model = new BusinessSetting();
        $model->id = $id;
        $model->value = $value;

        return $model;
    }

    private function makeService($businessRepo, $userRepo = null, $notificationRepo = null): BusinessSettingService
    {
        $userRepo = $userRepo ?: Mockery::mock(UserRepositoryInterface::class);
        $notificationRepo = $notificationRepo ?: Mockery::mock(NotificationSettingRepositoryInterface::class);

        return new BusinessSettingService($businessRepo, $userRepo, $notificationRepo);
    }

    public function test_store_business_info_runs_create_flow(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->atLeast()->once();
        $service = $this->makeService($repo);

        $service->storeBusinessInfo([
            'business_name' => 'Demo',
            'currency_code' => 'USD',
            'pagination_limit' => 20,
            'driver_verification' => 1,
        ]);

        $this->assertTrue(true);
    }

    public function test_update_setting_runs_create_and_cache_flow(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->atLeast()->once();
        $service = $this->makeService($repo);

        $service->updateSetting([
            'pagination_limit' => 12,
            'bid_on_fare' => 1,
        ]);

        $this->assertTrue(true);
    }

    public function test_maintenance_create_when_missing(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once()->andReturn($this->makeSettingModel('id-1'));
        $service = $this->makeService($repo);

        $result = $service->maintenance(['status' => 1]);
        $this->assertNotNull($result);
    }

    public function test_advance_maintenance_updates_existing_records(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->times(4)->andReturn(
            $this->makeSettingModel('m1'),
            $this->makeSettingModel('m2'),
            $this->makeSettingModel('m3'),
            $this->makeSettingModel('m4')
        );
        $repo->shouldReceive('update')->times(4);
        $service = $this->makeService($repo);

        $service->advanceMaintenance([
            'maintenance_mode' => 1,
            'user_app' => 1,
            'maintenance_duration' => 'for_now',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'business_number' => 1,
            'business_email' => 1,
            'maintenance_message' => 'M',
            'message_body' => 'Body',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_driver_setting_creates_records(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->atLeast()->once();
        $service = $this->makeService($repo);

        $service->storeDriverSetting([
            'type' => 'loyalty_point',
            'loyalty_points' => [
                'status' => 'on',
                'value' => 12,
            ],
        ]);

        $this->assertTrue(true);
    }

    public function test_store_customer_setting_creates_records(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->atLeast()->once();
        $service = $this->makeService($repo);

        $service->storeCustomerSetting([
            'type' => 'loyalty_point',
            'loyalty_points' => [
                'status' => 'on',
                'value' => 7,
            ],
        ]);

        $this->assertTrue(true);
    }

    public function test_store_trip_fare_setting_creates_records(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->atLeast()->once();
        $service = $this->makeService($repo);

        $service->storeTripFareSetting([
            'type' => 'trip_settings',
            'trip_cancel_minutes' => 3,
        ]);

        $this->assertTrue(true);
    }

    public function test_store_business_page_updates_record(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1', ['image' => 'old.png']));
        $repo->shouldReceive('update')->once();
        $userRepo = Mockery::mock(UserRepositoryInterface::class);
        $notificationRepo = Mockery::mock(NotificationSettingRepositoryInterface::class);
        $service = $this->makeService($repo, $userRepo, $notificationRepo);

        $service->storeBusinessPage([
            'type' => 'about_us',
            'short_description' => 'short',
            'long_description' => 'long',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_landing_page_intro_section(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1'));
        $repo->shouldReceive('update')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageIntroSection([
            'type' => INTRO_SECTION,
            'title' => 'T',
            'sub_title' => 'S',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_landing_page_our_solutions_section(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1'));
        $repo->shouldReceive('update')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageOurSolutionsSection([
            'type' => OUR_SOLUTIONS_SECTION,
            'title' => 'T',
            'sub_title' => 'S',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_landing_page_our_solutions_data_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageOurSolutionsData([
            'title' => 'Item',
            'description' => 'Desc',
        ]);

        $this->assertTrue(true);
    }

    public function test_status_change_our_solutions_updates_status(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1', ['title' => 'T', 'description' => 'D', 'image' => 'img.png']));
        $repo->shouldReceive('update')->once()->andReturn($this->makeSettingModel('id-1'));
        $service = $this->makeService($repo);

        $result = $service->statusChangeOurSolutions('id-1', ['status' => '1']);
        $this->assertNotNull($result);
    }

    public function test_delete_our_solutions_deletes_record(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1', []));
        $repo->shouldReceive('delete')->once()->with('id-1')->andReturn(true);
        $service = $this->makeService($repo);

        $result = $service->deleteOurSolutions('id-1');
        $this->assertTrue($result);
    }

    public function test_store_landing_page_business_statistics_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageBusinessStatistics([
            'total_download_count' => 1,
            'total_download_content' => 'a',
            'complete_ride_count' => 1,
            'complete_ride_content' => 'b',
            'happy_customer_count' => 1,
            'happy_customer_content' => 'c',
            'support_title' => 't',
            'support_content' => 's',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_landing_page_earn_money_updates(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1'));
        $repo->shouldReceive('update')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageEarnMoney([
            'type' => EARN_MONEY,
            'title' => 't',
            'sub_title' => 's',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_landing_page_testimonial_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageTestimonial([
            'reviewer_name' => 'John',
            'designation' => 'Driver',
            'rating' => 5,
            'review' => 'Great',
        ]);

        $this->assertTrue(true);
    }

    public function test_status_change_testimonial_updates_status(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeSettingModel('id-1', [
                'reviewer_name' => 'John',
                'designation' => 'Driver',
                'rating' => 5,
                'review' => 'Great',
                'reviewer_image' => 'a.png',
            ],
        ));
        $repo->shouldReceive('update')->once()->andReturn($this->makeSettingModel('id-1'));
        $service = $this->makeService($repo);

        $result = $service->statusChange('id-1', ['status' => '1']);
        $this->assertNotNull($result);
    }

    public function test_store_landing_page_cta_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeLandingPageCTA([
            'type' => CTA,
            'title' => 'CTA',
            'sub_title' => 'Sub',
            'play_store_user_download_link' => 'u1',
            'play_store_driver_download_link' => 'd1',
            'app_store_user_download_link' => 'u2',
            'app_store_driver_download_link' => 'd2',
        ]);

        $this->assertTrue(true);
    }

    public function test_store_email_config_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeEmailConfig(['driver' => 1]);
        $this->assertTrue(true);
    }

    public function test_store_google_map_api_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeGoogleMapApi(['map_api_key_server' => 'x']);
        $this->assertTrue(true);
    }

    public function test_store_recaptcha_create(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn(null);
        $repo->shouldReceive('create')->once();
        $service = $this->makeService($repo);

        $service->storeRecaptha(['site_key' => 'x']);
        $this->assertTrue(true);
    }
}
