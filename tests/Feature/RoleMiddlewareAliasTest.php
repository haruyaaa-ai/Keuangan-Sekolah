<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoleMiddlewareAliasTest extends TestCase
{
    public function test_role_middleware_alias_is_registered(): void
    {
        $this->app['router']->middleware('role:admin')->get('/_role-test', function () {
            return 'ok';
        });

        $response = $this->get('/_role-test');

        $response->assertRedirectContains('/login');
    }
}
