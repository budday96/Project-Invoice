<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;
    protected $helpers = ['app'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // ⏱️ session timeout 1 jam (3600 detik)
        if (session()->get('logged_in')) {

            $lastActivity = session()->get('last_activity');

            if ($lastActivity && (time() - $lastActivity > 3600)) {
                session()->destroy();
                return redirect()->to('/login')->with('error', 'Session habis, silakan login kembali');
            }

            // update waktu aktivitas
            session()->set('last_activity', time());
        }

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }
}
