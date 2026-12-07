<?php

namespace app\controllers;

include_once __DIR__ . '/../includes/utils.php';

use flight\Engine;
use app\models\UtilisateurModel;
use app\models\NotificationModel;
use app\services\Validator;

class ProfilController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function index() 
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $utilisateurModel = new UtilisateurModel($this->app->db());
        $notificationModel = new NotificationModel($this->app->db());

        $utilisateur = $utilisateurModel->findById($_SESSION['user']['id']);
        $notifications = $notificationModel->findByRecepteurId($_SESSION['user']['id']); 

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profils/index', [
            'utilisateur' => $utilisateur,
            'notifications' => $notifications
        ]);
    }

    public function showForm($id) 
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $utilisateurModel = new UtilisateurModel($this->app->db());
        $utilisateur = $utilisateurModel->findById($id);

        if (!$utilisateur) {
            $this->app->response()->status(404);
            $this->app->render('errors/404');
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profils/form', [
            'values' => ['id' => $utilisateur['id'], 'nom' => $utilisateur['nom'], 'email' => $utilisateur['email'], 'confirm_password' => ''],
            'errors' => ['nom' => '', 'email' => '', 'confirm_password' => ''],
            'success' => false
        ]);
    }

    public function showMdpForm($id)
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $utilisateurModel = new UtilisateurModel($this->app->db());
        $utilisateur = $utilisateurModel->findById($id);

        if (!$utilisateur) {
            $this->app->response()->status(404);
            $this->app->render('errors/404');
            return;
        }

        $role = $_SESSION['user']['role'];
        $this->app->render($role . '/profils/mdp_form', [
            'values' => ['id' => $utilisateur['id'], 'current_password' => '', 'new_password' => '', 'confirm_new_password' => ''],
            'errors' => ['current_password' => '', 'new_password' => '', 'confirm_new_password' => ''],
            'success' => false
        ]);
    }

    public function save()
    {
        $utilisateurModel = new UtilisateurModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'nom' => $request->data->nom,
            'email' => $request->data->email,
            'confirm_password' => $request->data->confirm_password
        ];

        $res = Validator::validateProfil($input, $utilisateurModel);
        
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            $utilisateurModel->updateProfil($res['values']);

            setFlash('success', 'Profil modifié avec succès.');
            $this->app->redirect($role . '/profil');
            return;
        }

        $this->app->render($role . '/profils/form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }

    public function saveMdp()
    {
        $utilisateurModel = new UtilisateurModel($this->app->db());

        $request = $this->app->request();
        $input = [
            'id' => $request->data->id,
            'current_password' => $request->data->current_password,
            'new_password' => $request->data->new_password,
            'confirm_new_password' => $request->data->confirm_new_password
        ];

        $res = Validator::validateMdp($input, $utilisateurModel);
        
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $role = $_SESSION['user']['role'];

        if ($res['ok']) {
            $utilisateurModel->updatePassword($res['values']['id'], password_hash($res['values']['new_password'], PASSWORD_DEFAULT));

            setFlash('success', 'Mot de passe changé avec succès.');
            $this->app->redirect($role . '/profil');
            return;
        }

        $this->app->render($role . '/profils/mdp_form', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false
        ]);
    }
}