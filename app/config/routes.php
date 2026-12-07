<?php

use app\controllers\HomeController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\controllers\LivreController;
use app\controllers\EmpruntController;
use app\controllers\ProfilController;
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
		$app->redirect('/login');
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

		$router->group('/profil', function(Router $router) {
			$router->get('', [ProfilController::class, 'index']);
			$router->get('/showForm/@id', [ProfilController::class, 'showForm']);
			$router->post('/save', [ProfilController::class, 'save']);
			$router->get('/showMdpForm/@id', [ProfilController::class, 'showMdpForm']);
			$router->post('/saveMdp', [ProfilController::class, 'saveMdp']);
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

		$router->group('/profil', function(Router $router) {
			$router->get('', [ProfilController::class, 'index']);
			$router->get('/showForm/@id', [ProfilController::class, 'showForm']);
			$router->post('/save', [ProfilController::class, 'save']);
			$router->get('/showMdpForm/@id', [ProfilController::class, 'showMdpForm']);
			$router->post('/saveMdp', [ProfilController::class, 'saveMdp']);
		});

	}, [AuthMiddleware::class, new RoleMiddleware($app, ['utilisateur'])]);

}, [ SecurityHeadersMiddleware::class ]);