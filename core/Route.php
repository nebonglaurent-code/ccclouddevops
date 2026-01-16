<?php
class Route
{
    public function run()
    {
        $page = $_GET['page'] ?? 'Accueil' ;

        $nomController = ucfirst(page) . 'Controller';
        $fichierController = "../app/controllers/$nomController.php";

        if(file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $nomController;
            $controller->index();
        }else{
            echo "Page non trouvée";
        }
    }   
}

?>