<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $session;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        // تشغيل الـ Session
        $this->session = service('session');

        // استثناء صفحات تسجيل الدخول
        $currentController = service('router')->controllerName();

        if ($currentController !== 'App\Controllers\AuthController') {

            // التحقق من تسجيل الدخول
            if (!$this->session->get('isLoggedIn')) {
                return redirect()->to('/login');
                
            }
        }
    }
}