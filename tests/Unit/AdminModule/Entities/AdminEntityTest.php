<?php

namespace Tests\Unit\AdminModule;

use Tests\TestCase;
use Modules\AdminModule\Entities\ActivityLog;
use Modules\AdminModule\Entities\AdminNotification;

class AdminEntityTest extends TestCase
{
    public function test_activity_log_relations_and_casts()
    {
        $model = new ActivityLog();
        $this->assertNotNull($model->logable());
        $this->assertNotNull($model->users());

        $model->before = ['a' => 1];
        $model->after = ['b' => 2];
        $this->assertIsArray($model->before);
        $this->assertIsArray($model->after);
    }

    public function test_admin_notification_casts()
    {
        $model = new AdminNotification();
        $model->is_seen = 1;
        $this->assertIsBool($model->is_seen);
    }
}
