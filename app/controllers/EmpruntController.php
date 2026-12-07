<?php

namespace app\controllers;

include_once __DIR__ . '/../includes/utils.php';

use flight\Engine;
use app\models\EmpruntModel;
use app\models\NotificationModel;
use app\models\LivreModel;
use app\services\EmpruntValidator;

class EmpruntController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $model = new EmpruntModel($this->app->db());
        $emprunts = $model->findByUtilisateurId($_SESSION['user']['id']);

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/emprunts/index', ['emprunts' => $emprunts]);
    }

    public function showForm($livreId = null)
    {
        $livreModel = new LivreModel($this->app->db());
        $livres = $livreModel->findAllDisponibles();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($livreId) {
            $livre = $livreModel->findById($livreId);
            if (!$livre || !$livreModel->isDisponible($livreId)) {
                $this->app->response()->status(404);
                $this->app->render('errors/404');
                return;
            }

            $this->app->render($_SESSION['user']['role'] . '/emprunts/form', [
                'livres' => $livres,
                'values'=> ['livre_id' => $livreId, 'duree_jours' => ''],
                'errors' => ['livre_id' => '', 'duree_jours' => ''],
                'success' => false
            ]);
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/emprunts/form', [
            'livres' => $livres,
            'values'=> ['livre_id' => '', 'duree_jours' => ''],
            'errors' => ['livre_id' => '', 'duree_jours' => ''],
            'success' => false
        ]);
    }

    public function save()
    {
        $model = new EmpruntModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'livre_id' => $request->data->livre_id,
            'duree_jours' => $request->data->duree_jours,
        ];

        $res = EmpruntValidator::validate($input);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $role = $_SESSION['user']['role'];
        if ($res['ok']) {
            $data = [
                'livre_id' => $input['livre_id'],
                'utilisateur_id' => $_SESSION['user']['id'],
                'date_emprunt' => date('Y-m-d'),
                'date_retour_prevue' => date('Y-m-d', strtotime('+' . $input['duree_jours'] . ' days')),
            ];
            $model->insert($data);

            setFlash('success', 'Emprunt effectué avec succès.');
            $this->app->redirect($role . '/emprunts');
            return;
        }

        $this->app->render($role . '/emprunts/form', [
            'livres' => (new LivreModel($this->app->db()))->findAllDisponibles(),
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function retourner($id)
    {
        $model = new EmpruntModel($this->app->db());
        $emprunt = $model->findById($id);

        if (!$emprunt) {
            $this->app->response()->status(404);
            $this->app->render('errors/404');
            return;
        }

        $data = [
            'id' => $id,
            'date_retour' => date('Y-m-d'),
        ];
        $model->updateRetour($data);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $role = $_SESSION['user']['role'];
        setFlash('success', 'Livre retourné avec succès.');
        $this->app->redirect($role . '/emprunts');
    }

    public function signaler($id) 
    {
        $model = new EmpruntModel($this->app->db());
        $emprunt = $model->findById($id);

        if (!$emprunt) {
            $this->app->response()->status(404);
            $this->app->render('errors/404');
            return;
        }

        $dateActuelle= new \DateTime();
        $datePrevue = new \DateTime($emprunt['date_retour_prevue']);

        $dureeRetard = $dateActuelle->diff($datePrevue)->days;
        $message = "L'emprunt du livre ({$emprunt['livre_titre']}) est en retard de {$dureeRetard} jours. Veuillez le retourner au plus vite.";

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $data['expediteur_id'] = $_SESSION['user']['id'];
        $data['recepteur_id'] = $emprunt['utilisateur_id'];
        $data['message'] = $message;

        $notificationModel = new NotificationModel($this->app->db());
        $notificationModel->insert($data);

        $role = $_SESSION['user']['role'];
        
        setFlash('success', 'Signalement envoyé à ' . $emprunt['utilisateur_nom']);
        $this->app->redirect($role . '/livres/' . $emprunt['livre_id']);
    }
}