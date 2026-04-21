<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Illuminate\Support\Facades\DB;

class DriverGetTripOverViewTest extends TestCase
{
    /** test API Driver Get Trip Over View
     * =========================================================================
     * API DRIVER
     * =========================================================================
     * 01. API Driver Get Overview Filter This Week Success
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_api_driver_get_overview_filter_this_week_success()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl .
            $this->appConfig->apiDriverGetOverview .
            "?filter=this_week");

        // verify assert response status
        $response->assertStatus(200);

        $content = $response->json();
        $requiredTopLevel = [
            'success_rate',
            'total_trips',
            'total_earn',
            'total_complete',
            'total_cancel',
            'total_reviews',
            'tax_deduction',
            'total_net_income',
            'income_stat',
        ];

        $missing = [];
        foreach ($requiredTopLevel as $key) {
            if (!array_key_exists($key, $content)) {
                $missing[] = $key;
            }
        }

        if (!empty($missing)) {
            $this->fail('Missing required top-level fields: ' . implode(', ', $missing));
        }

        // check income_stat inner keys
        $expectedDays = ['Mon', 'Tues', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $missingDays = [];
        if (is_array($content['income_stat'])) {
            foreach ($expectedDays as $day) {
                if (!array_key_exists($day, $content['income_stat'])) {
                    $missingDays[] = $day;
                }
            }
        } else {
            $this->fail('income_stat is not an array');
        }

        if (!empty($missingDays)) {
            $this->fail('Missing income_stat fields: ' . implode(', ', $missingDays));
        }
    }



    /** test API Driver Get Trip Over View
     * =========================================================================
     * API DRIVER
     * =========================================================================
     * 02. API Driver Get Overview Filter today Success
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_api_driver_get_overview_filter_today_success()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl .
            $this->appConfig->apiDriverGetOverview .
            "?filter=today");

        // verify assert response
        $response->assertStatus(200);

        $content = $response->json();
        $requiredTopLevel = [
            'success_rate',
            'total_trips',
            'total_earn',
            'total_complete',
            'total_cancel',
            'total_reviews',
            'tax_deduction',
            'total_net_income',
            'income_stat',
        ];

        $missing = [];
        foreach ($requiredTopLevel as $key) {
            if (!array_key_exists($key, $content)) {
                $missing[] = $key;
            }
        }

        if (!empty($missing)) {
            $this->fail('Missing required top-level fields: ' . implode(', ', $missing));
        }

        // check income_stat inner keys
        $expectedDays = ['6:00 am', '10:00 am', '2:00 pm', '6:00 pm', '10:00 pm', '2:00 am'];
        $missingDays = [];
        if (is_array($content['income_stat'])) {
            foreach ($expectedDays as $day) {
                if (!array_key_exists($day, $content['income_stat'])) {
                    $missingDays[] = $day;
                }
            }
        } else {
            $this->fail('income_stat is not an array');
        }

        if (!empty($missingDays)) {
            $this->fail('Missing income_stat fields: ' . implode(', ', $missingDays));
        }
    }



    /** test API Driver Get Trip Over View
     * =========================================================================
     * API DRIVER
     * =========================================================================
     * 03. API Driver Get Overview Filter Last Week Success
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_api_driver_get_overview_filter_last_week_success()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl .
            $this->appConfig->apiDriverGetOverview .
            "?filter=last_week");

        // verify assert response
        $response->assertStatus(200);

        $content = $response->json();
        $requiredTopLevel = [
            'success_rate',
            'total_trips',
            'total_earn',
            'total_complete',
            'total_cancel',
            'total_reviews',
            'tax_deduction',
            'total_net_income',
            'income_stat',
        ];

        $missing = [];
        foreach ($requiredTopLevel as $key) {
            if (!array_key_exists($key, $content)) {
                $missing[] = $key;
            }
        }

        if (!empty($missing)) {
            $this->fail('Missing required top-level fields: ' . implode(', ', $missing));
        }

        // check income_stat inner keys
        $expectedDays = ['Mon', 'Tues', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $missingDays = [];
        if (is_array($content['income_stat'])) {
            foreach ($expectedDays as $day) {
                if (!array_key_exists($day, $content['income_stat'])) {
                    $missingDays[] = $day;
                }
            }
        } else {
            $this->fail('income_stat is not an array');
        }

        if (!empty($missingDays)) {
            $this->fail('Missing income_stat fields: ' . implode(', ', $missingDays));
        }
    }
}
