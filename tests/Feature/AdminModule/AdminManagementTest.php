<?php

namespace Tests\Feature\AdminModule;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Database\Factories\UserFactory;

class AdminManagementTest extends TestCase
{
    public function test_admin_get_page_index(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminIndex);
        $response->assertStatus(200)->assertViewIs('adminmodule::dashboard');
    }

    public function test_admin_get_recent_trip_activity(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminRecentTripActivity);
        $response->assertStatus(200);
    }

    public function test_admin_get_leader_board_driver(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminLeaderBoardDriver);
        $response->assertStatus(200);
    }

    public function test_admin_get_leader_board_customer(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminLeaderBoardCustomer);
        $response->assertStatus(200);
    }

    public function test_admin_get_earning_statistics(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $params = [
            'date' => 'all_time',
            'zone' => 'all',
        ];

        $response = $this->get($this->appConfig->restUrl
            . $this->appConfig->adminEarningStatistics
            . '?'. http_build_query($params));
        $response->assertStatus(200);
    }

    public function test_admin_get_zone_wise_statistics(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminZoneWiseStatistics);
        $response->assertStatus(200);
    }

    public function test_admin_get_seen_notification(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $params = [
            'id' => '0',
        ];
        $response = $this->get(
            $this->appConfig->restUrl
            . $this->appConfig->adminSeenNotification
            . '?'. http_build_query($params));
        $response->assertStatus(200);
    }

    public function test_admin_get_notifications(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl
            . $this->appConfig->adminGetNotification);
        $response->assertStatus(200);
    }

    public function test_admin_get_locale(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $localeUrl = Str::replaceFirst(
            "{locale}", "en" ,
            $this->appConfig->restUrl . $this->appConfig->adminGetLocale);

        $response = $this->get($localeUrl);
        $response->assertStatus(302);
    }
}
