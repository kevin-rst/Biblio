<?php

use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\controllers\LivreController;
use app\controllers\EmpruntController;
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
			$router->post('', [LivreController::class, 'save']);
			$router->get('/showForm', [LivreController::class, 'showForm']);
			$router->get('/showForm/@id', [LivreController::class, 'showForm']);
			$router->get('/@id', [LivreController::class, 'show']);
			$router->get('/signaler/@empruntId', [EmpruntController::class, 'signaler']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['admin'])]);

	$router->group('/utilisateur', function(Router $router) use ($app) {
		
		$router->get('', [HomeController::class, 'utilisateur']);

		$router->group('/livres', function(Router $router) {
			$router->get('', [LivreController::class, 'index']);
			$router->get('/@id', [LivreController::class, 'show']);
		});

		$router->group('/emprunts', function(Router $router) {
			$router->get('', [EmpruntController::class, 'index']);
			$router->post('', [EmpruntController::class, 'save']);
			$router->get('/showForm', [EmpruntController::class, 'showForm']);
			$router->get('/showForm/@livreId', [EmpruntController::class, 'showForm']);
			$router->get('/retourner/@id', [EmpruntController::class, 'retourner']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

}, [ SecurityHeadersMiddleware::class ]);