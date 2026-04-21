<?php

namespace Tests\Unit\AdminModule;

use Tests\TestCase;
use Modules\AdminModule\Entities\AdminNotification;

class AdminNotificationModelTest extends TestCase
{
    public function test_scope_of_not_seen_filters_correctly(): void
    {
        AdminNotification::factory()->create(['is_seen' => false]);
        AdminNotification::factory()->create(['is_seen' => true]);

        $this->assertEquals(1, AdminNotification::ofNotSeen()->count());
        $this->assertEquals(1, AdminNotification::ofNotSeen(true)->count());
    }

    public function test_admin_notification_relationships(): void
    {
        $notification = AdminNotification::factory()->create();
        $this->assertTrue(method_exists($notification, 'trip'));
        $this->assertTrue(method_exists($notification, 'user'));
        $this->assertTrue(method_exists($notification, 'trasacion'));
    }
}
