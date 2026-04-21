<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Mockery;
use Modules\PromotionManagement\Service\CustomerDiscountSetupService;
use Modules\PromotionManagement\Service\CustomerLevelDiscountSetupService;
use Modules\PromotionManagement\Service\VehicleCategoryDiscountSetupService;
use Modules\PromotionManagement\Service\ZoneDiscountSetupService;
use Modules\PromotionManagement\Repository\CustomerDiscountSetupRepositoryInterface;
use Modules\PromotionManagement\Repository\CustomerLevelDiscountSetupRepositoryInterface;
use Modules\PromotionManagement\Repository\VehicleCategoryDiscountSetupRepositoryInterface;
use Modules\PromotionManagement\Repository\ZoneDiscountSetupRepositoryInterface;

class SimpleDiscountServicesTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER DISCOUNT SETUP SERVICE - INSTANTIATION
     * ==========================================
     * 01. Test CustomerDiscountSetupService can be instantiated
     * ==========================================
     */
    public function test_customer_discount_setup_service_instantiation()
    {
        $repo    = Mockery::mock(CustomerDiscountSetupRepositoryInterface::class);
        $service = new CustomerDiscountSetupService($repo);
        $this->assertInstanceOf(CustomerDiscountSetupService::class, $service);
    }

    /**
     * ==========================================
     * CUSTOMER DISCOUNT SETUP SERVICE - findOne
     * ==========================================
     * 02. Test CustomerDiscountSetupService findOne delegates to repo
     * ==========================================
     */
    public function test_customer_discount_setup_find_one_delegates()
    {
        $repo = Mockery::mock(CustomerDiscountSetupRepositoryInterface::class);
        $repo->shouldReceive('findOne')->once()->andReturn(null);
        $service = new CustomerDiscountSetupService($repo);
        $this->assertNull($service->findOne(1));
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL DISCOUNT SETUP SERVICE - INSTANTIATION
     * ==========================================
     * 03. Test CustomerLevelDiscountSetupService can be instantiated
     * ==========================================
     */
    public function test_customer_level_discount_setup_service_instantiation()
    {
        $repo    = Mockery::mock(CustomerLevelDiscountSetupRepositoryInterface::class);
        $service = new CustomerLevelDiscountSetupService($repo);
        $this->assertInstanceOf(CustomerLevelDiscountSetupService::class, $service);
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL DISCOUNT SETUP SERVICE - findOne
     * ==========================================
     * 04. Test CustomerLevelDiscountSetupService findOne delegates to repo
     * ==========================================
     */
    public function test_customer_level_discount_setup_find_one_delegates()
    {
        $repo = Mockery::mock(CustomerLevelDiscountSetupRepositoryInterface::class);
        $repo->shouldReceive('findOne')->once()->andReturn(null);
        $service = new CustomerLevelDiscountSetupService($repo);
        $this->assertNull($service->findOne(1));
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY DISCOUNT SETUP SERVICE - INSTANTIATION
     * ==========================================
     * 05. Test VehicleCategoryDiscountSetupService can be instantiated
     * ==========================================
     */
    public function test_vehicle_category_discount_setup_service_instantiation()
    {
        $repo    = Mockery::mock(VehicleCategoryDiscountSetupRepositoryInterface::class);
        $service = new VehicleCategoryDiscountSetupService($repo);
        $this->assertInstanceOf(VehicleCategoryDiscountSetupService::class, $service);
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY DISCOUNT SETUP SERVICE - findOne
     * ==========================================
     * 06. Test VehicleCategoryDiscountSetupService findOne delegates to repo
     * ==========================================
     */
    public function test_vehicle_category_discount_setup_find_one_delegates()
    {
        $repo = Mockery::mock(VehicleCategoryDiscountSetupRepositoryInterface::class);
        $repo->shouldReceive('findOne')->once()->andReturn(null);
        $service = new VehicleCategoryDiscountSetupService($repo);
        $this->assertNull($service->findOne(1));
    }

    /**
     * ==========================================
     * ZONE DISCOUNT SETUP SERVICE - INSTANTIATION
     * ==========================================
     * 07. Test ZoneDiscountSetupService can be instantiated
     * ==========================================
     */
    public function test_zone_discount_setup_service_instantiation()
    {
        $repo    = Mockery::mock(ZoneDiscountSetupRepositoryInterface::class);
        $service = new ZoneDiscountSetupService($repo);
        $this->assertInstanceOf(ZoneDiscountSetupService::class, $service);
    }

    /**
     * ==========================================
     * ZONE DISCOUNT SETUP SERVICE - findOne
     * ==========================================
     * 08. Test ZoneDiscountSetupService findOne delegates to repo
     * ==========================================
     */
    public function test_zone_discount_setup_find_one_delegates()
    {
        $repo = Mockery::mock(ZoneDiscountSetupRepositoryInterface::class);
        $repo->shouldReceive('findOne')->once()->andReturn(null);
        $service = new ZoneDiscountSetupService($repo);
        $this->assertNull($service->findOne(1));
    }
}
