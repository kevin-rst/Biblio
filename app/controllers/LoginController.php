<?php

namespace app\controllers;

include_once __DIR__ . '/../includes/utils.php';

use flight\Engine;
use app\services\Validator;
use app\repositories\UserRepository;
use app\repositories\RoleRepository;

class LoginController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function showLogin() 
    {
        $this->app->render('auth/login', [
            'values' => ['email' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function postLogin()
    {
        $pdo = $this->app->db();
        $repo = new UserRepository($pdo);
        $roleRepo = new RoleRepository($pdo);

        $req = $this->app->request();

        $input = [
            'email' => $req->data->email,
            'password' => $req->data->password,
        ];

        $res = Validator::validateLogin($input, $repo);

        if ($res['ok']) {
            $role = $roleRepo->getRoleByLibelle('utilisateur')['id'];

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $user = $repo->getUserByEmail($res['values']['email']);
            $_SESSION['user']['id'] = $user['id'];
            
            if ($user['role_id'] == $role) {
                $url = '/utilisateur';
                $_SESSION['user']['role'] = 'utilisateur';
            } else {
                $url = '/admin';
                $_SESSION['user']['role'] = 'admin';
            }

            setFlash('success', 'Connexion réussie.');
            $this->app->redirect($url);
            return;
        }

        $this->app->render('auth/login', [
            'values' => ['email' => $input['email']],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }

    public function logout() {
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		session_destroy();

        setFlash('success', 'Déconnexion réussie.');
		$this->app->redirect('/');
	}

    public function showMailForm() {
        $this->app->render('auth/mail_form', [
            'values' => ['email' => ''],
            'errors' => ['email' => ''],
            'success' => false,
        ]);
    }

    public function reset() {
        $pdo = $this->app->db();
        $repo = new UserRepository($pdo);

        $req = $this->app->request();
        $email = trim((string) ($req->data->email ?? ''));

        if ($email === '') {
            $errors = ['email' => "L'email est obligatoire."];
            $values = ['email' => ''];
        } elseif (!$repo->emailExists($email)) {
            $errors = ['email' => "Vérifiez l'email."];
            $values = ['email' => $email];
        } else {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['reset_email'] = $email;
            $this->app->redirect('/resetMdp');
            return;
        }

        $this->app->render('auth/mail_form', [
            'values' => $values,
            'errors' => $errors,
            'success' => false,
        ]);
    }

    public function showMdpForm() {
        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => ['password' => ''],
            'success' => false,
        ]);
    }

    public function resetMdp() {
        $pdo = $this->app->db();
        $repo = new UserRepository($pdo);

        $req = $this->app->request();
        $password = (string) ($req->data->password ?? '');

        $res = Validator::validatePassword($password);

        if ($res['ok']) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            if (!isset($_SESSION['reset_email'])) {
                $this->app->redirect('/reset');
                return;
            }
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $repo->updatePassword($_SESSION['reset_email'], $passwordHash);

            session_destroy();
            setFlash('success', 'Mot de passe changé avec succès.');
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('auth/mdp_form', [
            'values' => ['password' => ''],
            'errors' => $res['errors'],
            'success' => false,
        ]);
    }
}