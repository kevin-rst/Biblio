<?php

namespace app\controllers;

use flight\Engine;
use app\models\LivreModel;
use app\models\EmpruntModel;

class LivreController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index() 
    {
        $model = new LivreModel($this->app->db());
        $livres = $model->findAll();

        foreach ($livres as &$livre) {
            $livre['is_disponible'] = $model->isDisponible($livre['id']);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/livres/index', ['livres' => $livres]);
    }

    public function show($id) 
    {
        $model = new LivreModel($this->app->db());
        $empruntModel = new EmpruntModel($this->app->db());

        $livre = $model->findById($id);
        
        $emprunts = $empruntModel->findByIdLivre($id);

        if (!$livre) {
            $this->app->response()->status(404);
            $this->app->render('errors/404');
            return;
        }
        
        $livre['is_disponible'] = $model->isDisponible($id);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/livres/detail', ['livre' => $livre, 'emprunts' => $emprunts]);
    }
}