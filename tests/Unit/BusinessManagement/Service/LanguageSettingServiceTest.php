<?php

namespace Modules\BusinessManagement\Service;

if (!function_exists(__NAMESPACE__ . '\paginationLimit')) {
    function paginationLimit(): int
    {
        return 10;
    }
}

if (!function_exists(__NAMESPACE__ . '\removeInvalidCharcaters')) {
    function removeInvalidCharcaters(string $text): string
    {
        return preg_replace('/[^A-Za-z0-9_ ]/', '', $text) ?? $text;
    }
}

if (!function_exists(__NAMESPACE__ . '\getLanguageCode')) {
    function getLanguageCode(string $lang): string
    {
        return $lang;
    }
}

if (!function_exists(__NAMESPACE__ . '\autoTranslator')) {
    function autoTranslator(string $text, string $from, string $to): string
    {
        return "translated_{$to}_" . str_replace(' ', '_', strtolower($text));
    }
}

if (!function_exists(__NAMESPACE__ . '\route')) {
    function route(string $name, array $params = []): string
    {
        return '/test/' . $name . '/' . ($params[0] ?? '');
    }
}

namespace Tests\Unit\BusinessManagement\Service;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Mockery;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Modules\BusinessManagement\Repository\BusinessSettingRepositoryInterface;
use Modules\BusinessManagement\Service\LanguageSettingService;
use Tests\TestCase;

class LanguageSettingServiceTest extends TestCase
{
    private function makeLanguageModel(int $id, array $value): BusinessSetting
    {
        $model = new BusinessSetting();
        $model->id = $id;
        $model->value = $value;

        return $model;
    }

    private function langDir(string $code): string
    {
        return base_path('resources/lang/' . $code);
    }

    private function langFile(string $code): string
    {
        return $this->langDir($code) . '/lang.php';
    }

    private function newMessagesFile(string $code): string
    {
        return $this->langDir($code) . '/new-messages.php';
    }

    private function createLanguageFile(string $code, array $data): void
    {
        if (!File::isDirectory($this->langDir($code))) {
            File::makeDirectory($this->langDir($code), 0777, true);
        }
        $content = "<?php return " . var_export($data, true) . ";";
        file_put_contents($this->langFile($code), $content);
    }

    private function cleanupLanguage(string $code): void
    {
        if (File::isDirectory($this->langDir($code))) {
            File::deleteDirectory($this->langDir($code));
        }
    }

    public function test_service_constructs(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);
        $this->assertInstanceOf(LanguageSettingService::class, $service);
    }

    public function test_store_language_creates_language_file_and_updates_setting(): void
    {
        $code = 'ut_lang_store';
        $this->cleanupLanguage($code);
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('commit')->once();

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeLanguageModel(
            1,
            [
                ['id' => 1, 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true],
            ],
        ));
        $repo->shouldReceive('update')->once()->withArgs(function ($id, $payload) use ($code) {
            return $id === 1
                && $payload['key_name'] === SYSTEM_LANGUAGE
                && count($payload['value']) === 2
                && $payload['value'][1]['code'] === $code;
        });

        $service = new LanguageSettingService($repo);
        $service->storeLanguage(['code' => $code, 'direction' => 'ltr']);

        $this->assertFileExists($this->langFile($code));
        $this->cleanupLanguage($code);
    }

    public function test_update_language_updates_direction_for_selected_code(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeLanguageModel(
            1,
            [
                ['id' => 1, 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true],
                ['id' => 2, 'code' => 'bn', 'direction' => 'ltr', 'status' => 1, 'default' => false],
            ],
        ));
        $repo->shouldReceive('update')->once()->withArgs(function ($id, $payload) {
            return $id === 1 && $payload['value'][1]['direction'] === 'rtl';
        });

        $service = new LanguageSettingService($repo);
        $service->updateLanguage(['code' => 'bn', 'direction' => 'rtl']);
        $this->assertTrue(true);
    }

    public function test_delete_language_updates_setting_and_deletes_directory(): void
    {
        $code = 'ut_lang_delete';
        $this->createLanguageFile($code, ['hello' => 'Hello']);
        DB::shouldReceive('beginTransaction')->once();
        DB::shouldReceive('commit')->once();

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeLanguageModel(
            10,
            [
                ['id' => 1, 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true],
                ['id' => 2, 'code' => $code, 'direction' => 'ltr', 'status' => 1, 'default' => false],
            ],
        ));
        $repo->shouldReceive('update')->once()->withArgs(function ($id, $payload) use ($code) {
            $codes = array_column($payload['value'], 'code');
            return $id === 10 && !in_array($code, $codes, true);
        });

        $service = new LanguageSettingService($repo);
        $service->deleteLanguage($code);

        $this->assertDirectoryDoesNotExist($this->langDir($code));
    }

    public function test_change_language_status_toggles_target_language(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeLanguageModel(
            5,
            [
                ['id' => 1, 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true],
                ['id' => 2, 'code' => 'bn', 'direction' => 'ltr', 'status' => 0, 'default' => false],
            ],
        ));
        $repo->shouldReceive('update')->once()->withArgs(function ($id, $payload) {
            return $id === 5 && $payload['value'][1]['status'] === 1;
        });

        $service = new LanguageSettingService($repo);
        $service->changeLanguageStatus(['code' => 'bn']);
        $this->assertTrue(true);
    }

    public function test_change_language_default_status_sets_session_and_defaults(): void
    {
        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->once()->andReturn($this->makeLanguageModel(
            6,
            [
                ['id' => 1, 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true],
                ['id' => 2, 'code' => 'bn', 'direction' => 'rtl', 'status' => 1, 'default' => false],
            ],
        ));
        $repo->shouldReceive('update')->once()->withArgs(function ($id, $payload) {
            return $id === 6 && $payload['value'][1]['default'] === true && $payload['value'][0]['default'] === false;
        });

        $service = new LanguageSettingService($repo);
        $service->changeLanguageDefaultStatus(['code' => 'bn']);

        $this->assertSame('bn', session('locale'));
        $this->assertSame('rtl', session('direction'));
    }

    public function test_translate_returns_paginated_and_filtered_data(): void
    {
        $code = 'ut_lang_translate';
        $this->createLanguageFile($code, [
            'hello' => 'Hello world',
            'bye' => 'Bye',
        ]);

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);

        $result = $service->translate($code, ['search' => 'Hello']);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertSame(1, $result->total());
        $this->cleanupLanguage($code);
    }

    public function test_store_translate_updates_language_file_key(): void
    {
        $code = 'ut_lang_store_translate';
        $this->createLanguageFile($code, ['hello' => 'Hello']);

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);
        $service->storeTranslate(['key' => 'hello', 'value' => 'Bonjour'], $code);

        $data = include $this->langFile($code);
        $this->assertSame('Bonjour', $data['hello']);
        $this->cleanupLanguage($code);
    }

    public function test_auto_translate_returns_translated_value_and_updates_file(): void
    {
        $code = 'ut_lang_auto';
        $this->createLanguageFile($code, ['hello_key' => 'Hello']);

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);

        $translated = $service->autoTranslate(['key' => 'hello_key'], $code);
        $data = include $this->langFile($code);

        $this->assertSame('translated_' . $code . '_hello_key', $translated);
        $this->assertSame($translated, $data['hello_key']);
        $this->cleanupLanguage($code);
    }

    public function test_auto_translate_all_returns_status_two_when_queue_initialized(): void
    {
        $code = 'ut_lang_auto_all_init';
        $this->createLanguageFile($code, [
            'welcome_text' => 'Welcome',
            'bye_text' => 'Bye',
        ]);

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);
        $result = $service->autoTranslateAll(['translating_count' => 0], $code);

        $this->assertSame(2, $result['status']);
        $this->assertFileExists($this->newMessagesFile($code));
        $this->cleanupLanguage($code);
    }

    public function test_auto_translate_all_returns_status_one_when_translating_existing_queue(): void
    {
        $code = 'ut_lang_auto_all_run';
        $this->createLanguageFile($code, ['welcome_text' => 'Welcome']);
        $content = "<?php return " . var_export(['welcome_text' => 'Welcome'], true) . ";";
        file_put_contents($this->newMessagesFile($code), $content);

        $repo = Mockery::mock(BusinessSettingRepositoryInterface::class);
        $service = new LanguageSettingService($repo);
        $result = $service->autoTranslateAll(['translating_count' => 1], $code);

        $updated = include $this->langFile($code);
        $this->assertSame(1, $result['status']);
        $this->assertStringContainsString('translated_' . $code . '_welcome_text', $updated['welcome_text']);
        $this->cleanupLanguage($code);
    }
}
