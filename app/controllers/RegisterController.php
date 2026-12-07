<?php

namespace app\controllers;

include_once __DIR__ . '/../includes/utils.php';

use app\repositories\UserRolesRepository;
use flight\Engine;
use app\services\Validator;
use app\repositories\UserRepository;
use app\services\UserService;
use app\repositories\RoleRepository;

class RegisterController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function showRegister()
    {
        $this->app->render('auth/register', [
            'values' => ['nom' => '', 'email' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function postRegister()
    {
        $pdo = $this->app->db();
        $repo = new UserRepository($pdo);
        $roleRepo = new RoleRepository($pdo);
        $service = new UserService($repo);

        $req = $this->app->request();

        $input = [
            'nom' => $req->data->nom,
            'email' => $req->data->email,
            'password' => $req->data->password,
        ];

        $res = Validator::validateRegister($input, $repo);

        if ($res['ok']) {
            $role = $roleRepo->getRoleByLibelle('utilisateur')['id'];
            $service->register($res['values'], (string)$input['password'], $role);

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $user = $repo->getUser($res['values']['nom']);
            $_SESSION['user']['id'] = $user['id'];
            $_SESSION['user']['role'] = 'utilisateur';

            setFlash('success', 'Inscription réussie.');
            $this->app->redirect('/utilisateur');
            return;
        }

        $this->app->render('auth/register', [
            'values' => $res['values'],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }

}