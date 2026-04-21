<?php

namespace Tests\Unit\BusinessManagement\Repositories;

use Tests\TestCase;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Modules\BusinessManagement\Entities\CancellationReason;
use Modules\BusinessManagement\Entities\FirebasePushNotification;
use Modules\BusinessManagement\Entities\NotificationSetting;
use Modules\BusinessManagement\Entities\SocialLink;
use Modules\BusinessManagement\Repository\Eloquent\BusinessSettingRepository;
use Modules\BusinessManagement\Repository\Eloquent\CancellationReasonRepository;
use Modules\BusinessManagement\Repository\Eloquent\FirebasePushNotificationRepository;
use Modules\BusinessManagement\Repository\Eloquent\NotificationSettingRepository;
use Modules\BusinessManagement\Repository\Eloquent\SocialLinkRepository;
use Modules\BusinessManagement\Repository\Eloquent\SettingRepository;
use Modules\Gateways\Entities\Setting;

class BusinessRepositoriesTest extends TestCase
{
    public function test_business_setting_repository_constructs(): void
    {
        $repo = new BusinessSettingRepository(new BusinessSetting());
        $this->assertInstanceOf(BusinessSettingRepository::class, $repo);
    }

    public function test_setting_repository_constructs(): void
    {
        $repo = new SettingRepository(new Setting());
        $this->assertInstanceOf(SettingRepository::class, $repo);
    }

    public function test_social_link_repository_constructs(): void
    {
        $repo = new SocialLinkRepository(new SocialLink());
        $this->assertInstanceOf(SocialLinkRepository::class, $repo);
    }

    public function test_cancellation_reason_repository_constructs(): void
    {
        $repo = new CancellationReasonRepository(new CancellationReason());
        $this->assertInstanceOf(CancellationReasonRepository::class, $repo);
    }

    public function test_notification_setting_repository_constructs(): void
    {
        $repo = new NotificationSettingRepository(new NotificationSetting());
        $this->assertInstanceOf(NotificationSettingRepository::class, $repo);
    }

    public function test_firebase_push_notification_repository_constructs(): void
    {
        $repo = new FirebasePushNotificationRepository(new FirebasePushNotification());
        $this->assertInstanceOf(FirebasePushNotificationRepository::class, $repo);
    }
}
