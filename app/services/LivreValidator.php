<?php

namespace app\services;

use app\models\LivreModel;

class LivreValidator {
    public static function validate(array $input, LivreModel $livreModel = null) 
    {
        $errors = [
            'titre' => '',
            'description' => '',
            'auteur' => '',
            'date_publication' => ''
        ];

        $values = [
            'id' => $input['id'] ?? null,
            'titre' => trim((string)$input['titre'] ?? ''),
            'description' => trim((string)$input['description'] ?? ''),
            'auteur' => trim((string)$input['auteur'] ?? ''),
            'date_publication' => $input['date_publication'] ?? ''
        ];

        if (empty($values['titre'])) {
            $errors['titre'] = 'Le titre est requis.';
        } elseif (mb_strlen($values['titre']) < 3) {
            $errors['titre'] = 'Le titre doit contenir au moins 3 caractères.';
        }

        if (empty($values['description'])) {
            $errors['description'] = 'La description est requise.';
        } elseif (mb_strlen($values['description']) < 10) {
            $errors['description'] = 'La description doit contenir au moins 10 caractères.';
        }

        if (empty($values['auteur'])) {
            $errors['auteur'] = 'L\'auteur est requis.';
        } elseif (mb_strlen($values['auteur']) < 3) {
            $errors['auteur'] = 'L\'auteur doit contenir au moins 3 caractères.';
        }

        if (empty($values['date_publication'])) {
            $errors['date_publication'] = 'La date de publication est requise.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $values['date_publication'])) {
            $errors['date_publication'] = 'La date de publication doit être au format YYYY-MM-DD.';
        } elseif (strtotime($values['date_publication']) > time()) {
            $errors['date_publication'] = 'La date de publication ne peut pas être dans le futur.';
        }

        if ($livreModel && $errors['titre'] === '' ) {
            if ($values['id']) {
                $existingLivre = $livreModel->findById($values['id']);
                if ($existingLivre && $existingLivre['titre'] !== $values['titre'] && $livreModel->titreExists($values['titre'])) {
                    $errors['titre'] = 'Un livre avec ce titre existe déjà.';
                }
            } elseif ($livreModel->titreExists($values['titre'])) {
                $errors['titre'] = 'Un livre avec ce titre existe déjà.';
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
}