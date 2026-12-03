<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Seed the demo roles, users and documents for every feature test.
     */
    protected bool $seed = true;
}
