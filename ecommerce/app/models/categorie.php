
<?php 

namespace app\models;

use Flight;

class CategorieModel {
    public function liste_categories() {
        Flight::db()->query('SELECT * FROM categorie')->fetchAll();
        Flight::render('home', ['categories' => $cats]);
    }
}

?>