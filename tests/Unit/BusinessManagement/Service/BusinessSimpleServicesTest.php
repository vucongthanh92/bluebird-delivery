<?php

namespace Tests\Unit\BusinessManagement\Service;

use Mockery;
use Modules\BusinessManagement\Entities\NotificationSetting;
use Modules\BusinessManagement\Repository\CancellationReasonRepositoryInterface;
use Modules\BusinessManagement\Repository\FirebasePushNotificationRepositoryInterface;
use Modules\BusinessManagement\Repository\NotificationSettingRepositoryInterface;
use Modules\BusinessManagement\Repository\SettingRepositoryInterface;
use Modules\BusinessManagement\Repository\SocialLinkRepositoryInterface;
use Modules\BusinessManagement\Service\CancellationReasonService;
use Modules\BusinessManagement\Service\FirebasePushNotificationService;
use Modules\BusinessManagement\Service\NotificationSettingService;
use Modules\BusinessManagement\Service\SettingService;
use Modules\BusinessManagement\Service\SocialLinkService;
use Modules\Gateways\Entities\Setting;
use Tests\TestCase;

class BusinessSimpleServicesTest extends TestCase
{
    public function test_cancellation_reason_service_constructs(): void
    {
        $repo = Mockery::mock(CancellationReasonRepositoryInterface::class);
        $service = new CancellationReasonService($repo);

        $this->assertInstanceOf(CancellationReasonService::class, $service);
    }

    public function test_social_link_service_constructs(): void
    {
        $repo = Mockery::mock(SocialLinkRepositoryInterface::class);
        $service = new SocialLinkService($repo);

        $this->assertInstanceOf(SocialLinkService::class, $service);
    }

    public function test_firebase_push_notification_service_constructs(): void
    {
        $repo = Mockery::mock(FirebasePushNotificationRepositoryInterface::class);
        $service = new FirebasePushNotificationService($repo);

        $this->assertInstanceOf(FirebasePushNotificationService::class, $service);
    }

    public function test_notification_setting_service_update_push_type(): void
    {
        $repo = Mockery::mock(NotificationSettingRepositoryInterface::class);
        $model = new NotificationSetting();
        $model->id = 'id-1';
        $repo->shouldReceive('update')->once()->with('id-1', ['push' => 1])->andReturn($model);
        $service = new NotificationSettingService($repo);

        $result = $service->update('id-1', ['type' => 'push', 'status' => 1]);
        $this->assertNotNull($result);
    }

    public function test_notification_setting_service_update_email_type(): void
    {
        $repo = Mockery::mock(NotificationSettingRepositoryInterface::class);
        $model = new NotificationSetting();
        $model->id = 'id-1';
        $repo->shouldReceive('update')->once()->with('id-1', ['email' => 0])->andReturn($model);
        $service = new NotificationSettingService($repo);

        $result = $service->update('id-1', ['type' => 'email', 'status' => 1]);
        $this->assertNotNull($result);
    }

    public function test_setting_service_store_or_update_payment_setting_create(): void
    {
        $repo = Mockery::mock(SettingRepositoryInterface::class);
        $setting = new Setting();
        $setting->id = 'id-1';
        $setting->additional_data = null;
        $repo->shouldReceive('findOneBy')->once()->andReturn($setting);
        $repo->shouldReceive('update')->once();
        $service = new class($repo) extends SettingService {
            public function fileUploader(string $dir, string $format, $image = null, $old_image = null)
            {
                return 'gateway.png';
            }
        };

        $service->storeOrUpdatePaymentSetting([
            'gateway' => 'stripe',
            'gateway_title' => 'Stripe',
            'gateway_image' => 'raw',
            'mode' => 'test',
            'status' => 1,
        ]);

        $this->assertTrue(true);
    }

    public function test_setting_service_store_or_update_sms_setting_update(): void
    {
        $repo = Mockery::mock(SettingRepositoryInterface::class);
        $setting = new Setting();
        $setting->id = 'id-1';
        $repo->shouldReceive('findOneBy')->once()->andReturn($setting);
        $repo->shouldReceive('update')->once();
        $service = new SettingService($repo);

        $service->storeOrUpdateSMSSetting([
            'gateway' => 'twilio',
            'mode' => 'test',
            'status' => 1,
        ]);

        $this->assertTrue(true);
    }
}
