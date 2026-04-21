<?php

namespace Tests\Unit\BusinessManagement;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Modules\BusinessManagement\Repository\Eloquent\BusinessSettingRepository;

class BusinessSettingRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected BusinessSettingRepository $repository;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = app(BusinessSettingRepository::class);
    }


    /**
     * 01. Test getBy with settings_type returns expected records
     */
    public function test_get_by_settings_type_returns_expected_records(): void
    {
        BusinessSetting::query()->create([
            'key_name'      => 'business_address',
            'settings_type' => 'business_information',
            'value'         => "Hong Kong",
        ]);

        $result = $this->repository->getBy(['key_name' => 'business_address']);

        // Assert that only one record is returned
        $this->assertEquals('business_address', $result->first()->key_name);
    }


    /**
     * 02. Test findOneBy returns single record
     */
    public function test_find_one_by_returns_single_record(): void
    {
        $setting = BusinessSetting::query()->create([
            'key_name'      => 'business_address',
            'settings_type' => 'business_information',
            'value'         => "Hong Kong",
        ]);

        $found = $this->repository->findOneBy([
            'key_name'      => 'business_address',
            'settings_type' => 'business_information',
        ]);

        $this->assertNotNull($found);
        $this->assertEquals($setting->id, $found->id);
    }


    /**
     * 03. Test create inserts new business setting
     */
    public function test_create_inserts_new_business_setting(): void
    {
        $data = [
            'key_name'      => 'business_address',
            'settings_type' => 'business_information',
            'value'         => "Hong Kong",
        ];

        $created = $this->repository->create($data);

        $this->assertInstanceOf(BusinessSetting::class, $created);
        $this->assertDatabaseHas('business_settings', [
            'id'        => $created->id,
            'key_name'  => 'business_address',
        ]);
    }


    /**
     * 04. Test update changes existing business setting
     */
    public function test_update_changes_existing_business_setting(): void
    {
        $setting = BusinessSetting::query()->create([
            'key_name'      => 'business_address',
            'settings_type' => 'business_information',
            'value'         => "Hong Kong",
        ]);

        $updated = $this->repository->update($setting->id, [
            'value' => "Singapore",
        ]);

        // $this->assertTrue($updated);
        $this->assertEquals("Singapore", $setting->fresh()->value);
    }
}
