<?php

namespace Tests\Unit\ParcelManagement\Service;

use Tests\TestCase;
use Mockery;
use Modules\ParcelManagement\Service\ParcelUserInformationService;
use Modules\ParcelManagement\Repository\ParcelUserInformationRepositoryInterface;

class ParcelUserInformationServiceTest extends TestCase
{
    public function test_service_can_be_instantiated(): void
    {
        $repo = Mockery::mock(ParcelUserInformationRepositoryInterface::class);
        $service = new ParcelUserInformationService($repo);

        $this->assertInstanceOf(ParcelUserInformationService::class, $service);
    }
}
