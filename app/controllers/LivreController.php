<?php

namespace app\controllers;

include_once __DIR__ . '/../includes/utils.php';

use flight\Engine;
use app\models\LivreModel;
use app\models\EmpruntModel;
use app\services\LivreValidator;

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

    public function showForm($id = null) 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($id) {
            $model = new LivreModel($this->app->db());
            $livre = $model->findById($id);

            if (!$livre) {
                $this->app->response()->status(404);
                $this->app->render('errors/404');
                return;
            }

            $this->app->render($_SESSION['user']['role'] . '/livres/form', [
                'values' => $livre,
                'errors' => ['titre' => '', 'description' => '', 'auteur' => '', 'date_publication' => ''],
                'success' => false,
            ]);
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/livres/form', [
            'values' => ['id' => '', 'titre' => '', 'description' => '', 'auteur' => '', 'date_publication' => date('Y-m-d')],
            'errors' => ['titre' => '', 'description' => '', 'auteur' => '', 'date_publication' => ''],
            'success' => false,
        ]);
    }

    public function save()
    {
        $model = new LivreModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'titre' => $request->data->titre,
            'description' => $request->data->description,
            'auteur' => $request->data->auteur,
            'date_publication' => $request->data->date_publication,
        ];

        $res = LivreValidator::validate($input);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            if ($res['values']['id']) {
                $model->update($res['values']);
                setFlash('success', 'Livre modifié avec succès.');
            } else {
                $model->insert($res['values']);
                setFlash('success', 'Livre enregistré avec succès.');
            }
            
            $this->app->redirect('/' . $role . '/livres');
            return;
        }

        $this->app->render($role . '/livres/form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }
}