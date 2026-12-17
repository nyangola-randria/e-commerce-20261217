<?php

namespace app\controllers;

use app\models\ProductModel;
use flight\Engine;

class ProduitController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function getProduits() {
		// You could actually pull data from the database if you had one set up
		// $users = $this->app->db()->fetchAll("SELECT * FROM users");
		$produits = [
			[ 'id' => 1, 'name' => 'Stylo', 'prix' =>  20000,'img' => '/assets/images/1.jpg' ],
			[ 'id' => 2, 'name' => 'Gourde', 'prix' =>  160000,'img' => '/assets/images/2.jpg' ],
			[ 'id' => 3, 'name' => 'Papeterie Noel', 'prix' =>  35000,'img' => '/assets/images/3.jpg' ],
		];

		// You actually could overwrite the json() method if you just wanted to
		// to ->json($users); and it would auto set pretty print for you.
		// https://flightphp.com/learn#overriding
		$this->app->json($produits, 200, true, 'utf-8', JSON_PRETTY_PRINT);
	}

    public function afficherAccueil() {
		$productModel = new ProductModel();
		$produits = $productModel->getProduits();
		$this->app->render('welcome', [ 'produits' => $produits ]);
    }

	public function getProduit($id) {
		// You could actually pull data from the database if you had one set up
		// $user = $this->app->db()->fetchRow("SELECT * FROM users WHERE id = ?", [ $id ]);
		$produits = [
			[ 'id' => 1, 'name' => 'Stylo', 'prix' =>  20000,'img' => '/assets/images/1.jpg' ],
			[ 'id' => 2, 'name' => 'Gourde', 'prix' =>  160000,'img' => '/assets/images/2.jpg' ],
			[ 'id' => 3, 'name' => 'Papeterie Noel', 'prix' =>  35000,'img' => '/assets/images/3.jpg' ],
		];

        // Note perso : array_filter(tableau, critère_true_ou_false) parcourt le tableau et garde uniquement les éléments où le critère vaut true
		$products_filtered = array_filter($produits, function($data) use ($id) {
			return $data['id'] === (int) $id;
		});
		if($products_filtered) {
			$produit = array_pop($products_filtered);
		}
		$this->app->json($produit, 200, true, 'utf-8', JSON_PRETTY_PRINT);
	}

    public function afficherProduit($id){
		
		$productModel = new ProductModel();
		$produits = $productModel->getProduits();

		$products_filtered = array_filter($produits, function($data) use ($id) {
			return $data['id'] === (int) $id;
		});

		$produit = null;
		if($products_filtered) {
			$produit = array_pop($products_filtered);
		}
		$this->app->render('produit', [ 'produit' => $produit ]);

    }

}