<?php

namespace App\Controller\Superadmin;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthController extends SuperadminBaseController
{
    #[Route('/superadmin/login', name: 'app_superadmin_login')]
    public function index(): Response
    {
        return $this->render('superadmin/auth/login.html.twig', [
            'controller_name' => 'AuthController',
        ]);
    }
}
