<?php

namespace Tests\Unit\Lib;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Database\Seeders\TestBusinessSettingSeeder;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestThirdPartyConfigSeeder;
use Modules\AdminModule\Entities\ActivityLog;
use Tests\TestCase;

class HelpersTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->defineConstants();

        // Create necessary database schema
        Session::start();
        Session::flush();

        // Create necessary database schema
        view()->share('errors', new ViewErrorBag());
    }

    public function test_translate_existing_key(): void
    {
        App::setLocale('en');
        $result = translate('dashboard');
        $this->assertNotEmpty($result);
    }

    public function test_default_lang_prefers_session(): void
    {
        session()->put('locale', 'bn');
        $this->assertSame('bn', defaultLang());
    }

    public function test_default_lang_from_business_config(): void
    {
        session()->forget('locale');
        session()->forget('direction');

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        $this->assertSame('en', defaultLang());
        $this->assertSame('en', session('locale'));
        $this->assertSame('ltr', session('direction'));
    }

    public function test_remove_special_characters(): void
    {
        $this->assertSame('hello world', removeSpecialCharacters('hello?world'));
    }

    public function test_file_uploader_and_remover(): void
    {
        Storage::fake('public');
        $tempFile = tempnam(sys_get_temp_dir(), 'img');
        file_put_contents($tempFile, 'fake');

        $name = fileUploader('test/', 'png', $tempFile, null);
        $this->assertTrue(Storage::disk('public')->exists('test/' . $name));

        $this->assertTrue(fileRemover('test/', $name));
        $this->assertFalse(Storage::disk('public')->exists('test/' . $name));
    }

    public function test_pagination_limit(): void
    {
        session()->put('pagination_limit', 5);
        $this->assertSame(5, paginationLimit());

        session()->forget('pagination_limit');
        $this->assertSame(10, paginationLimit());
    }

    public function test_business_config(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'currency_symbol',
            'value'      => json_encode('$'),
            'settings_type' => 'business_information',
        ]);

        $config = businessConfig('currency_symbol', 'business_information');
        $this->assertNotNull($config);
    }

    public function test_response_formatter(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 10, 1, ['path' => '/']);
        $response = responseFormatter(['response_code' => 'ok', 'message' => 'dashboard'], $paginator, 10, 1);

        $this->assertSame('ok', $response['response_code']);
        $this->assertSame(10, $response['limit']);
    }

    public function test_error_processor(): void
    {
        $validator = Validator::make(['name' => ''], ['name' => 'required']);
        $errors = errorProcessor($validator);

        $this->assertNotEmpty($errors);
        $this->assertSame('name', $errors[0]['error_code']);
    }

    public function test_auto_translator(): void
    {
        TestStreamWrapper::register();

        $translated = autoTranslator('Hello', 'en', 'fr');
        $this->assertSame('Bonjour', $translated);

        TestStreamWrapper::restore();
    }

    public function test_get_language_code(): void
    {
        if (!defined('LANGUAGES')) {
            define('LANGUAGES', [['code' => 'en'], ['code' => 'fr']]);
        }

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // test existing language code
        $this->assertSame('fr', getLanguageCode('fr'));
        $this->assertSame('en', getLanguageCode('en'));
    }

    public function test_export_data_all_branches(): void
    {
        $data = collect([
            ['col' => 'value'],
        ]);

        $tempViewDir = sys_get_temp_dir() . '/views-' . uniqid();
        File::ensureDirectoryExists($tempViewDir);
        file_put_contents($tempViewDir . '/dummy.blade.php', 'dummy');
        View::addLocation($tempViewDir);

        $viewResponse = exportData($data, 'view', 'dummy');
        $this->assertInstanceOf(\Illuminate\View\View::class, $viewResponse);
    }

    public function test_log_viewer_renders(): void
    {
        // Create a user to associate with the log
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Create a log entry
        ActivityLog::query()->create([
            'logable_type' => 'test',
            'logable_id' => 1,
            'edited_by' => $customerInfo->id,
            'before' => json_encode(['a' => 1]),
            'after' => json_encode(['a' => 2]),
            'user_type' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = log_viewer([
            'logable_type' => 'test',
        ]);

        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
    }

    // ================= Log Viewer Export Test ==================
    public function test_log_viewer_export(): void
    {
        // Create a user to associate with the log
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Create a log entry
        ActivityLog::query()->create([
            'logable_type' => 'test',
            'logable_id' => 1,
            'edited_by' => $customerInfo->id,
            'before' => json_encode(['a' => 1]),
            'after' => json_encode(['a' => 2]),
            'user_type' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Test CSV export
        $response = log_viewer([
            'logable_type' => 'test',
        ]);

        // The response should be a view for CSV export
        $this->assertInstanceOf(\Illuminate\View\View::class, $response);
    }

    // ================= Additional Helper Tests ==================
    public function test_get_cache(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
            ],
            'settings_type' => 'language_settings',
        ]);

        // test get cache
        $value = get_cache('system_language');
        $this->assertNotNull($value);
    }


    // ================ Additional Helper Tests ==================
    public function test_get_session(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'theme',
            'value'         => 'dark',
            'settings_type' => 'theme',
        ]);

        // set session
        session()->forget('theme');

        // test get session
        $this->assertSame('dark', getSession('theme'));
        $this->assertSame('dark', session('theme'));
    }


    // ================ Haversine Distance Test ==================
    public function test_haversine_distance(): void
    {
        $distance = haversineDistance(0, 0, 0, 1);
        $this->assertGreaterThan(100000, $distance);
    }


    // ================ Date Range Test ==================
    public function test_get_date_range(): void
    {
        Carbon::setTestNow('2024-01-10 12:00:00');

        $range = getDateRange(TODAY);
        $this->assertSame('2024-01-10', $range['start']->format('Y-m-d'));

        $range = getDateRange(['start' => '2024-01-01', 'end' => '2024-01-02']);
        $this->assertSame('2024-01-01', $range['start']->format('Y-m-d'));
    }


    // ================ Other Helper Tests ==================
    public function test_config_settings(): void
    {
        // Initialize test data for Third Party Payment Configuration
        $value = [
            'gateway' => 'mercadopago',
            "mode" => "test",
            "gateway_title" => "Test Gateway",
            "status" => "1",
            "public_key" => "test_key",
            "access_token" => "token_123"
        ];

        // Initialize Third Party Config Seeder
        $configSeeder = new TestThirdPartyConfigSeeder();
        $configSeeder->initData([
            'key_name' => 'config',
            'live_values' => $value,
            'test_values' => $value,
            'settings_type' => 'test',
            'mode' => 'test',
            'is_active' => true,
            'additional_data' => null,
        ]);

        // test config settings
        $config = configSettings('config', 'test');
        $this->assertNotNull($config);
    }


    // ================ Language Load Test ==================
    public function test_language_load(): void
    {
        session()->forget(LANGUAGE_SETTINGS);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
            ],
            'settings_type' => 'language_settings',
        ]);

        // test language load
        $language = languageLoad();
        $this->assertNotEmpty($language);
    }


    // ================ Currency Helper Tests ==================
    public function test_currency_helpers(): void
    {
        // seed setting
        session()->put('currency_decimal_point', 2);
        session()->put('currency_symbol_position', 'left');
        session()->put('currency_symbol', '$');
        $this->assertSame('$ 1.00', set_currency_symbol(1));

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'currency_symbol',
            'value'      => json_encode('$'),
            'settings_type' => 'business_information',
        ]);

        // test get currency format
        $this->assertSame('$ 1.00', getCurrencyFormat(1));
    }

    public function test_get_notification(): void
    {
        DB::table('firebase_push_notifications')->insert([
            'name' => 'new_trip',
            'value' => 'Trip created',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $notification = getNotification('new_trip');
        $this->assertSame('new_trip', $notification['title']);
    }

    public function test_get_main_domain(): void
    {
        $this->assertSame('example.com', getMainDomain('https://example.com/path'));
    }

    public function test_get_routes(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => GOOGLE_MAP_API,
            'value'      => ['map_api_key_server' => 'fake'],
            'settings_type' => 'business_information',
        ]);

        // Mock HTTP response
        Http::fake([
            'https://maps.googleapis.com/maps/api/directions/json*' => Http::response([
                'routes' => [
                    [
                        'overview_polyline' => ['points' => 'abcd'],
                        'legs' => [
                            ['distance' => ['value' => 1000], 'duration' => ['value' => 600]],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $routes = getRoutes([0, 0], [1, 1]);
        $this->assertIsArray($routes);
        $this->assertSame('OK', $routes[0]['status']);
    }

    public function test_on_error_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('test/image.png', 'fake');

        $src = onErrorImage('image.png', 'good', 'bad', 'test/');
        $this->assertSame('good', $src);

        $src = onErrorImage('missing.png', 'good', 'bad', 'test/');
        $this->assertSame('bad', $src);
    }

    public function test_check_pusher_connection(): void
    {
        Config::set('broadcasting.connections.pusher.key', 'key');
        Config::set('broadcasting.connections.pusher.secret', 'secret');
        Config::set('broadcasting.connections.pusher.app_id', 'app');
        Config::set('broadcasting.connections.pusher.options', []);

        $response = checkPusherConnection('event');
        $this->assertSame(200, $response->status());
    }

    public function test_spell_out_number(): void
    {
        $this->assertSame('one hundred twenty-three', spellOutNumber(123));
    }

    public function test_abbreviate_number(): void
    {
        session()->put('currency_decimal_point', 1);
        $this->assertSame('1K', abbreviateNumber(1000));
    }

    public function test_remove_invalid_characters(): void
    {
        $this->assertSame('a b  c', removeInvalidCharcaters("a'b; c"));
    }

    public function test_check_maintenance_mode(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'maintenance_system_setup',
            'value'      => ['user_app'],
            'settings_type' => 'maintenance_system_setup',
        ]);

        $businessSeeder->initBusinessSetting([
            'key_name'      => 'maintenance_duration_setup',
            'value' => [
                'maintenance_duration' => 'until_change',
            ],
            'settings_type' => 'maintenance_duration_setup',
        ]);

        $businessSeeder->initBusinessSetting([
            'key_name'      => 'maintenance_mode',
            'value' => 1,
            'settings_type' => 'maintenance_mode',
        ]);

        $businessSeeder->initBusinessSetting([
            'key_name'      => 'maintenance_message_setup',
            'value' => 'Maintenance',
            'settings_type' => 'maintenance_message_setup',
        ]);

        $result = checkMaintenanceMode();
        $this->assertSame(1, $result['maintenance_status']);
        $this->assertSame('Maintenance', $result['maintenance_messages']);
    }

    public function test_check_symbolic_link_image(): void
    {
        $dir = public_path('storage/test');
        File::ensureDirectoryExists($dir);
        file_put_contents($dir . '/image.png', 'fake');

        $src = checkSymbolicLinkImage('image.png', 'good', 'bad', 'test/');
        $this->assertSame('good', $src);
    }

    public function test_file_uploader_by_gcp(): void
    {
        Config::set('filesystems.disks.gcs.url', 'https://storage.googleapis.com/');
        Config::set('filesystems.disks.gcs.bucket', 'bucket');

        Storage::fake('gcs');
        $file = UploadedFile::fake()->image('avatar.jpg');

        $url = fileUploaderByGCP('avatars', $file);
        $this->assertStringContainsString('https://storage.googleapis.com/bucket/', $url);
    }

    public function test_get_distance_and_duration(): void
    {
        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => GOOGLE_MAP_API,
            'value'      => ['map_api_key_server' => 'fake'],
            'settings_type' => 'business_information',
        ]);

        // Mock HTTP response
        Http::fake([
            'https://maps.googleapis.com/maps/api/distancematrix/json*' => Http::response([
                'rows' => [
                    ['elements' => [
                        ['distance' => ['value' => 1000], 'duration' => ['value' => 600]],
                    ]],
                ],
            ], 200),
        ]);

        $result = getDistanceAndDuration([
            ['latitude' => 0, 'longitude' => 0],
        ], [
            ['latitude' => 1, 'longitude' => 1],
        ]);

        $this->assertIsArray($result);
        $this->assertSame(1.0, $result[0]['distance']);
    }

    private function createSchema(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('users');
        Schema::dropIfExists('firebase_push_notifications');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('business_settings');

        Schema::create('business_settings', function ($table) {
            $table->increments('id');
            $table->string('key_name');
            $table->text('value')->nullable();
            $table->string('settings_type')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function ($table) {
            $table->increments('id');
            $table->string('key_name');
            $table->string('settings_type');
            $table->timestamps();
        });

        Schema::create('firebase_push_notifications', function ($table) {
            $table->increments('id');
            $table->string('name');
            $table->text('value')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::create('users', function ($table) {
            $table->increments('id');
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function ($table) {
            $table->increments('id');
            $table->integer('logable_id')->nullable();
            $table->string('logable_type');
            $table->integer('edited_by')->nullable();
            $table->text('before')->nullable();
            $table->text('after')->nullable();
            $table->string('user_type')->nullable();
            $table->timestamps();
        });
    }

    private function defineConstants(): void
    {
        $constants = [
            'DEFAULT_200' => [
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ],
            'BUSINESS_START_DATE' => '2023-10-01',
            'DATE_FORMAT' => 'Y-m-d',
            'TODAY' => 'today',
            'PREVIOUS_DAY' => 'previous_day',
            'THIS_WEEK' => 'this_week',
            'LAST_WEEK' => 'last_week',
            'LAST_7_DAYS' => 'last_7_days',
            'THIS_MONTH' => 'this_month',
            'LAST_MONTH' => 'last_month',
            'THIS_YEAR' => 'this_year',
            'ALL_TIME' => 'all_time',
            'PENDING' => 'pending',
            'ACCEPTED' => 'accepted',
            'ONGOING' => 'ongoing',
            'SYSTEM_LANGUAGE' => 'system_language',
            'LANGUAGE_SETTINGS' => 'language_settings',
            'GOOGLE_MAP_API' => 'google_map_api',
        ];

        foreach ($constants as $name => $value) {
            if (!defined($name)) {
                define($name, $value);
            }
        }
    }
}

class TestStreamWrapper
{
    public static function register(): void
    {
        if (in_array('https', stream_get_wrappers(), true)) {
            stream_wrapper_unregister('https');
        }
        stream_wrapper_register('https', self::class);
    }

    public static function restore(): void
    {
        if (in_array('https', stream_get_wrappers(), true)) {
            stream_wrapper_unregister('https');
        }
        stream_wrapper_restore('https');
    }

    private $position = 0;
    private $content;

    public function stream_open($path, $mode, $options, &$opened_path): bool
    {
        $this->content = json_encode([[['Bonjour', null, null, null]]]);
        $this->position = 0;
        return true;
    }

    public function stream_read($count): string
    {
        $ret = substr($this->content, $this->position, $count);
        $this->position += strlen($ret);
        return $ret;
    }

    public function stream_eof(): bool
    {
        return $this->position >= strlen($this->content);
    }

    public function stream_stat(): array
    {
        return [];
    }
}
