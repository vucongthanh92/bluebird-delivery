<?php

namespace Tests\Unit\ParcelManagement\Service;

use Tests\TestCase;
use Mockery;
use Modules\ParcelManagement\Service\ParcelInformationService;
use Modules\ParcelManagement\Repository\ParcelInformationRepositoryInterface;

class ParcelInformationServiceTest extends TestCase
{
    public function test_service_can_be_instantiated(): void
    {
        $repo = Mockery::mock(ParcelInformationRepositoryInterface::class);
        $service = new ParcelInformationService($repo);

        $this->assertInstanceOf(ParcelInformationService::class, $service);
    }
}
