<?php 
require_once '../core/Controller.php';

class AccueilController extends Controller
{
    public function index()
    {
        $view = 'Accueil';
        $this->render($view);
    }
}
?>