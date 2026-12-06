<?php

use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\controllers\LivreController;
use flight\Engine;
use flight\net\Router;
use app\controllers\RegisterController;
use app\controllers\LoginController;

/** 
 * @var Router $router
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->redirect('/register');
	});

	$router->get('/register', [ RegisterController::class, 'showRegister' ]);
	$router->post('/register', [ RegisterController::class, 'postRegister' ]);

	$router->get('/login', [ LoginController::class, 'showLogin' ]);
	$router->post('/login', [ LoginController::class, 'postLogin' ]);

	$router->get('/reset', [ LoginController::class, 'showMailForm' ]);
	$router->post('/reset', [ LoginController::class, 'reset' ]);

	$router->post('/resetMdp', [ LoginController::class, 'resetMdp' ]);
	$router->get('/resetMdp', [ LoginController::class, 'showMdpForm' ]);

	$router->get('/logout', [ LoginController::class, 'logout' ]);

	$router->group('/frontoffice', function() use ($router, $app) {
		$router->get('/', function() use ($app) {
			$app->render('frontoffice/index');
		});
	});
	
	$router->get('/login/@role', function($role) use ($app) {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		$_SESSION['user'] = [
			'id' => $role === 'admin' ? 1 : 2,
			'email' => 'user@gmail.com',
			'role' => $role
		];

		if ($role == 'admin') {
			return $app->redirect('/admin');
		} elseif ($role == 'utilisateur') {
			return $app->redirect('/utilisateur');
		} else {
			return $app->redirect('/');
		}
	});

	$router->get('/logout', function() use ($app) {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		session_destroy();
		return $app->redirect('/');
	});

	$router->group('/admin', function(Router $router) use ($app) {

		$router->get('', [HomeController::class, 'admin']);

		$router->group('/livres', function(Router $router) {
			$router->get('', [LivreController::class, 'index']);
			$router->get('/@id', [LivreController::class, 'show']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->group('/utilisateur', function(Router $router) use ($app) {
		
		$router->get('', [HomeController::class, 'utilisateur']);

		$router->group('/livres', function(Router $router) {
			$router->get('', [LivreController::class, 'index']);
			$router->get('/@id', [LivreController::class, 'show']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

}, [ SecurityHeadersMiddleware::class ]);