<?php

namespace app\services;

use app\repositories\UserRepository;

class Validator
{
    public static function containsUpper(string $str): bool
    {
        return preg_match('/[A-Z]/', $str) === 1;
    }

    public static function containsLower(string $str): bool
    {
        return preg_match('/[a-z]/', $str) === 1;
    }

    public static function containsNum(string $str): bool
    {
        return preg_match('/[0-9]/', $str) === 1;
    }

    public static function containsSpecChar(string $str): bool
    {
        return preg_match('/[^a-zA-Z0-9]/', $str) === 1;
    }

    public static function validateRegister(array $input, UserRepository $repo = null)
    {
        $errors = [
            'nom' => '',
            'email' => '',
            'password' => '',
        ];

        $values = [
            'nom' => trim((string)($input['nom'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
        ];

        $password = (string)($input['password'] ?? '');

        if (mb_strlen($values['nom']) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";

        if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
        elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL))
            $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";

        if (strlen($password) < 8)
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un caractère spécial.";

        if ($repo && $errors['email'] === '' && $repo->emailExists($values['email'])) {
            $errors['email'] = "Cet email est déjà utilisé.";
        }

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }

        return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
    }

    public static function validateLogin(array $input, UserRepository $repo = null)
    {
        $errors = [
            'email' => '',
            'password' => ''
        ];

        $values = [
            'email' => trim((string) ($input['email'] ?? ''))
        ];

        $password = (string) ($input['password'] ?? '');

        if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
        elseif ($repo && !$repo->emailExists($values['email'])) 
            $errors['email'] = "Vérifiez l'email.";

        if (strlen($password) < 8)
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un caractère spécial.";


        // verify identity
        if ($repo && $errors['password'] === '') {
            $result = $repo->getUserByEMail($values['email']);

            if ($result) {
                if (!password_verify($password, $result['mot_de_passe'])) {
                    $errors['password'] = "Vérifiez le mot de passe.";
                }
            } else {
                $errors['email'] = "Vérifiez l'email.";
            }
        }

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }

        return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
    }

    public static function validatePassword(string $password) 
    {
        $errors = [
            'password' => ''
        ];

        $values = [
            'password' => $password
        ];

        if (strlen($password) < 8)
            $errors = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors = "Le mot de passe doit contenir au moins un caractère spécial.";

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }

        return ['ok' => $ok ,'errors' => $errors, 'values' => $values];
    }
}
