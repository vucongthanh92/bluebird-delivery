<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\OtpVerification;
use Modules\UserManagement\Repositories\OtpVerificationRepository;
use Tests\Unit\UnitTestCase;
use TypeError;

class OtpVerificationRepositoryTest extends UnitTestCase
{
    public function test_store_destroy_and_update_type_error(): void
    {
        $verification = Mockery::mock(OtpVerification::class)->makePartial();
        $verification->shouldReceive('save')->once();

        /** @var OtpVerificationRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(OtpVerificationRepository::class, [$verification])->makePartial();
        $stored = $repo->store([
            'phone_or_email' => '123',
            'otp' => '0000',
            'expires_at' => now(),
        ]);

        $this->assertSame($verification, $stored);

        $victim = Mockery::mock(OtpVerification::class)->makePartial();
        $victim->shouldReceive('delete')->once();
        $repo->shouldReceive('getBy')->once()->andReturn($victim);

        $this->assertSame($victim, $repo->destroy('1'));

        $this->expectException(TypeError::class);
        $repo->update([], '1');
    }
}
