<?php

namespace App\Tests\Controller\Superadmin;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/superadmin/auth');

        self::assertResponseIsSuccessful();
    }
}
