<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\CreatesApplication;

abstract class UnitTestCase extends BaseTestCase
{
    use CreatesApplication;
    use WithFaker;
}
