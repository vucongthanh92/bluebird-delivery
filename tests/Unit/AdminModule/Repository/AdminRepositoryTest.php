<?php

namespace Tests\Unit\AdminModule;

use Tests\TestCase;
use Modules\AdminModule\Repository\Eloquent\AdminNotificationRepository;
use Modules\AdminModule\Repository\Eloquent\ActivityLogRepository;
use Modules\AdminModule\Entities\AdminNotification;
use Modules\AdminModule\Entities\ActivityLog;

class AdminRepositoryTest extends TestCase
{
    public function test_admin_notification_repo_constructs()
    {
        $repo = new AdminNotificationRepository(new AdminNotification());
        $this->assertInstanceOf(AdminNotificationRepository::class, $repo);
    }

    public function test_activity_log_repo_constructs()
    {
        $repo = new ActivityLogRepository(new ActivityLog());
        $this->assertInstanceOf(ActivityLogRepository::class, $repo);
    }
}
