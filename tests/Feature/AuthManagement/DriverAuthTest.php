<?php

namespace Tests\Feature\AuthManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverAuthTest extends TestCase
{
    /**
     * ==========================================
     * DRIVER AUTH - REGISTRATION
     * ==========================================
     * 08. Driver registration success
     * POST /api/driver/auth/registration
     * ==========================================
     */
    public function test_driver_registration_success_200(): void
    {
        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/driver/auth/registration',
            [
                'first_name' => 'Driver',
                'last_name'  => 'Test',
                'email'      => 'driver@example.com',
                'phone'      => '+9876543210',
                'password'   => 'password123',
            ]
        );

        $res->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'email'     => 'driver@example.com',
            'user_type' => 'driver',
        ]);
    }
}
