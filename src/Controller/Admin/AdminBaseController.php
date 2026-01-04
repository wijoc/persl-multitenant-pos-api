<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

abstract class AdminBaseController extends AbstractController
{
    /**
     * Consistent admin template rendering
     */
    protected function renderAdmin(string $template, array $params = [], ?Response $response = null
    ): Response {
        return $this->render('admin/' . $template, $params, $response);
    }

    protected function success(string $message): void
    {
        $this->addFlash('success', $message);
    }

    protected function error(string $message): void
    {
        $this->addFlash('error', $message);
    }

    /**
     * Very light authorization shortcut
     */
    protected function denyUnlessAdmin(): void
    {
        // $this->denyAccessUnlessGranted('ROLE_ADMIN');
    }
}
