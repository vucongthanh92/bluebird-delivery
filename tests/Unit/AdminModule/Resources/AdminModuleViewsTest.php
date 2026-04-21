<?php

namespace Tests\Unit\AdminModule;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ViewErrorBag;

use Tests\TestCase;

class AdminModuleViewsTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        // ...your existing setup...
        view()->share('errors', new ViewErrorBag());

        $this->defineConstants();
        $this->registerRouteNames();
        $this->actingAs($this->makeUser());

        Gate::before(static fn() => false);
    }

    public function test_activity_log_view_renders(): void
    {
        $logs = new LengthAwarePaginator([], 0, 10, 1, ['path' => '/']);

        $html = view('adminmodule::activity-log', [
            'logs' => $logs,
        ])->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('<table', $html);
    }

    public function test_dashboard_view_renders(): void
    {
        $superAdminAccount = (object) [
            'received_balance' => 0,
            'receivable_balance' => 0,
        ];

        $html = view('adminmodule::dashboard', [
            'customers' => 0,
            'drivers' => 0,
            'superAdminAccount' => $superAdminAccount,
            'totalTrips' => 0,
            'zones' => collect([]),
            'transactions' => collect([]),
            'transaction' => null,
        ])->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('main-content', $html);
    }

    public function test_profile_settings_view_renders(): void
    {
        $html = view('adminmodule::profile-settings')->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('name="first_name"', $html);
    }

    public function test_log_print_view_renders(): void
    {
        $html = view('adminmodule::log-print', [
            'data' => [
                [
                    'edited_date' => '2024-01-01',
                    'edited_time' => '10:00 AM',
                    'email' => 'test@example.com',
                    'edited_object' => 'Banner',
                    'before' => 'off',
                    'after' => 'on',
                ],
            ],
        ])->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('printableTable', $html);
    }

    public function test_layout_and_global_partials_render(): void
    {
        $html = view('adminmodule::layouts.css')->render();
        $this->assertIsString($html);

        $html = view('adminmodule::modal._custom-modal')->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials._settings')->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials._footer')->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials._header')->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials._sidebar', [
            'logo' => null,
            'tripCount' => $this->tripCountFixture(),
        ])->render();
        $this->assertNotEmpty($html);
    }

    public function test_notifications_partial_renders(): void
    {
        $html = view('adminmodule::partials._notifications', [
            'notification' => collect([]),
        ])->render();

        $this->assertNotEmpty($html);
        $this->assertStringContainsString('bi-check2-all', $html);
    }

    public function test_dashboard_partials_render(): void
    {
        $html = view('adminmodule::partials.dashboard._areawise-statistics', [
            'trips' => collect([]),
            'totalCount' => 0,
        ])->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials.dashboard._leader-board-customer', [
            'leadCustomer' => collect([]),
        ])->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials.dashboard._leader-board-driver', [
            'leadDriver' => collect([]),
        ])->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials.dashboard._recent-trip-activity', [
            'trips' => $this->recentTripFixtures(),
        ])->render();
        $this->assertNotEmpty($html);

        $html = view('adminmodule::partials.dashboard.map')->render();
        $this->assertNotEmpty($html);
    }

    private function makeUser(): User
    {
        $user = new User();
        $user->id = 1;
        $user->first_name = 'Test';
        $user->last_name = 'Admin';
        $user->email = 'admin@example.com';
        $user->phone = '1234567890';
        $user->user_type = 'admin';
        $user->profile_image = 'avatar.png';

        return $user;
    }

    private function tripCountFixture(): array
    {
        return [
            'all' => 0,
            'completed' => 0,
            'cancelled' => 0,
            PENDING => 0,
            ACCEPTED => 0,
            ONGOING => 0,
        ];
    }

    private function recentTripFixtures(): Collection
    {
        return collect([
            (object) [
                'id' => 1,
                'customer_id' => 1,
                'ref_id' => 'TRIP-001',
                'created_at' => '2024-01-01 10:00:00',
                'current_status' => PENDING,
                'vehicleCategory' => (object) [
                    'image' => null,
                ],
            ],
        ]);
    }

    private function defineConstants(): void
    {
        $constants = [
            'PENDING' => 'pending',
            'ACCEPTED' => 'accepted',
            'ONGOING' => 'ongoing',
            'DATE_FORMAT' => 'Y-m-d',
            'TODAY' => 'today',
            'PREVIOUS_DAY' => 'previous_day',
            'LAST_7_DAYS' => 'last_7_days',
            'THIS_WEEK' => 'this_week',
            'LAST_WEEK' => 'last_week',
            'THIS_MONTH' => 'this_month',
            'LAST_MONTH' => 'last_month',
            'ALL_TIME' => 'all_time',
            'THIS_YEAR' => 'this_year',
        ];

        foreach ($constants as $name => $value) {
            if (!defined($name)) {
                define($name, $value);
            }
        }
    }

    private function registerRouteNames(): void
    {
        $names = [
            'admin.auth.logout',
            'admin.business.clean-database.index',
            'admin.business.configuration.notification.index',
            'admin.business.configuration.third-party.payment-method.index',
            'admin.business.environment-setup.index',
            'admin.business.languages.index',
            'admin.business.pages-media.business-page.index',
            'admin.business.pages-media.landing-page.intro-section.index',
            'admin.business.pages-media.social-media',
            'admin.business.setup.info.index',
            'admin.customer.create',
            'admin.customer.index',
            'admin.customer.level.create',
            'admin.customer.level.index',
            'admin.customer.show',
            'admin.customer.wallet.index',
            'admin.dashboard',
            'admin.driver.create',
            'admin.driver.index',
            'admin.driver.level.create',
            'admin.driver.level.index',
            'admin.driver.profile-update-request-list',
            'admin.driver.show',
            'admin.driver.withdraw-method.create',
            'admin.driver.withdraw-method.index',
            'admin.driver.withdraw.requests',
            'admin.earning-statistics',
            'admin.employee.create',
            'admin.employee.index',
            'admin.employee.role.index',
            'admin.fare.parcel.index',
            'admin.fare.trip.index',
            'admin.get-notifications',
            'admin.leader-board-customer',
            'admin.leader-board-driver',
            'admin.parcel.attribute.category.index',
            'admin.parcel.attribute.weight.index',
            'admin.promotion.banner-setup.index',
            'admin.promotion.coupon-setup.create',
            'admin.promotion.coupon-setup.index',
            'admin.promotion.discount-setup.create',
            'admin.promotion.discount-setup.index',
            'admin.recent-trip-activity',
            'admin.report.earning',
            'admin.seen-notification',
            'admin.settings',
            'admin.transaction.index',
            'admin.trip.index',
            'admin.trip.show',
            'admin.update-profile',
            'admin.vehicle.attribute-setup.brand.index',
            'admin.vehicle.create',
            'admin.vehicle.index',
            'admin.zone-wise-statistics',
            'admin.zone.get-zones',
            'admin.zone.index',
            'lang',
        ];

        foreach ($names as $index => $name) {
            if (!Route::has($name)) {
                Route::get("/__test/route-{$index}", static fn() => 'ok')->name($name);
            }
        }
    }
}
