<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $database = config('database.connections.mysql.database');
        if (! str_ends_with((string) $database, '_test')) {
            throw new RuntimeException("CẢNH BÁO AN TOÀN: Test chỉ được chạy trên database kết thúc bằng '_test'. Database hiện tại: {$database}");
        }
    }
}
