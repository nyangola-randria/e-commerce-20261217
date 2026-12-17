<?php 

namespace app\models;

use Flight;

class ProductModel {
    public function getProduits() {

		$produits = [
			[ 'id' => 1, 'name' => 'Stylo', 'prix' =>  20000,'img' => '/assets/images/1.jpg' ],
			[ 'id' => 2, 'name' => 'Gourde', 'prix' =>  160000,'img' => '/assets/images/2.jpg' ],
			[ 'id' => 3, 'name' => 'Papeterie Noel', 'prix' =>  35000,'img' => '/assets/images/3.jpg' ],
		];
        return $produits;
    }

    public function getProduit($id) {
		$produits = [
			[ 'id' => 1, 'name' => 'Stylo', 'prix' =>  20000,'img' => '/assets/images/1.jpg' ],
			[ 'id' => 2, 'name' => 'Gourde', 'prix' =>  160000,'img' => '/assets/images/2.jpg' ],
			[ 'id' => 3, 'name' => 'Papeterie Noel', 'prix' =>  35000,'img' => '/assets/images/3.jpg' ],
		];
        return $produits[$id];
    }
}

?>