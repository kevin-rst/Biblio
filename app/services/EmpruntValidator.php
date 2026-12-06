<?php

namespace app\services;

class EmpruntValidator {
    public static function validate(array $input) {
        $errors = [
            'livre_id' => '',
            'duree_jours' => '',
        ];

        $values = [
            'livre_id' => $input['livre_id'] ?? null,
            'duree_jours' => $input['duree_jours'] ?? null,
        ];

        if (empty($values['livre_id'])) {
            $errors['livre_id'] = "Le livre est obligatoire.";
        }

        if (empty($values['duree_jours'])) {
            $errors['duree_jours'] = "La durée de l'emprunt est obligatoire.";
        } elseif (!is_numeric($values['duree_jours']) || $values['duree_jours'] <= 0) {
            $errors['duree_jours'] = "La durée de l'emprunt doit être un nombre positif.";
        } elseif ($values['duree_jours'] > 30) {
            $errors['duree_jours'] = "La durée de l'emprunt ne peut pas dépasser 30 jours.";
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