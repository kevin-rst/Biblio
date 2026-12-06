<?php

use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', [HomeController::class, 'index']);
	
	$router->get('/login/@role', function($role) use ($app) {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		$_SESSION['user'] = [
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

	$router->get('/admin', [HomeController::class, 'admin'])->addMiddleware([AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);
	$router->get('/utilisateur', [HomeController::class, 'utilisateur'])->addMiddleware([AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

}, [ SecurityHeadersMiddleware::class ]);