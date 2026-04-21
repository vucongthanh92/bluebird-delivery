<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseTest extends TestCase
{
    public function test_connect_db(): void
    {
        $conn = DB::connection()->getDatabaseName();
        $this->assertNotNull($conn, 'Database connection failed.');
        $this->assertTrue(Schema::hasTable('users'), "Table 'users' not found.");
    }
}
