<?php

use app\controllers\ApiExampleController;
use app\controllers\ProduitController;

use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/',[ ProduitController::class, 'afficherAccueil']);

	$router->group('/products', function() use ($router) {
		$router->get('/@id:[0-3]', [ ProduitController::class, 'afficherProduit' ]);
	});

	/*
		$router->get('/', function() use ($app) {
		$app->render('welcome',['message' => 'Ceci est mon message']);
		//echo '<img src="assets/images/1.jpg" width="300" alt="Produit 1">';
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	*/

	
}, [ SecurityHeadersMiddleware::class ]);