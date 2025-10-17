<?php

namespace App\Controller\Superadmin;

use App\Controller\BaseController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

abstract class SuperadminBaseController extends BaseController
{
    public function handleError(Mixed $error) {
        return '';
    }
}
