<?php

namespace Tests\Feature;

use Illuminate\Support\Str;
use Tests\TestCase;

class MbSplitFallbackTest extends TestCase
{
    public function test_mb_split_works_even_when_the_php_build_lacks_it(): void
    {
        $this->assertSame(['a', 'b', 'c'], mb_split('\s+', 'a  b c'));
        $this->assertSame('FooBarBaz', Str::studly('foo bar-baz'));
    }

    public function test_welcome_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('ECO BABOY');
    }
}
