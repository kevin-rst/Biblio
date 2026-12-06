# GESTION DE BIBLIOTHEQUE

## FONCTIONNALITÉS ET INTERFACES

Role (Admin, Utilisateur)

- Admin:

  - Menu:
    - Dashboard
      - Graphe des livres les plus empruntés
      - Graphe de contribution des utilisateurs à l'emprunt des livres
    - Utilisateurs
      - Liste des utilisateurs
        - Informations
        - Actions
          - Bannir (rendre l'utilisateur inactif)
            - Seul un utilisateur qui n'est pas actuellement en processus d'emprunt peut être banni
    - Livres
      - Liste de tous les livres
        - Informations du livre
        - Actions
          - Voir
          - Modifier (on ne peut pas modifier le propriétaire)
          - Supprimer (suppression logique)
            - Seul un livre disponible peut être supprimé
      - Fiche d'un livre
        - Informations
        - Actions
          - Modifier (on ne peut pas modifier le propriétaire)
          - Supprimer (suppression logique)
            - Seul un livre disponible peut être supprimé
        - Historique d'emprunt du livre
      - Corbeille
        - Liste des livres supprimés logiquement
          - Informations
          - Actions
            - Restaurer
            - Supprimer définitevement
      - Formulaire de publication
        - Le propriétaire est l'utilisateur connecté (admin dans ce cas)
    - Emprunts
      - Liste des livres en cours d'emprunt
        - Informations
        - Si la date de retour prévue est dépassée
          - Badge "En retard"
          - Bouton "Signaler"
            - Envoyer une notification à l'emprunteur
    - Profil
      - Informations personnelles et préférences
      - Changement d'informations et préférences
- Utilisateur:

  - Menu:

    - Livres

      - Liste de tous les livres
        - Informations du livre
        - Badge "Disponible" / "En cours d'emprunt"
        - Actions
          - Voir
          - Si disponible
            - Bouton "Emprunter"
              - Redirection vers formulaire d'emprunt
      - Fiche d'un livre
        - Informations
        - Badge "Disponible" / "En cours d'emprunt"
        - Actions
          - Si disponible
            - Bouton "Emprunter"
              - Redirection vers formulaire d'emprunt
    - Emprunts

      - Liste des livres actuellement en emprunt par l'utilisateur
        - Informations
        - Si la date de retour prévue est dépassée
          - Badge "En retard"
        - Boutton retourner
      - Formulaire d'emprunt
        - Choix du livre (disponible uniquement)
        - Durée d'emprunt (jour)
    - Profil

      - Informations personnelles et préférences
      - Changement d'informations et préférences
      - Notifications

## TABLES ET RELATIONS

- Role

  - id
  - libelle (admin, utilisateur)
- Utilisateur

  - id
  - nom
  - email
  - mot de passe (hash)
  - actif
  - date d'arrivée
  - role (FK -> Role)
- Livre

  - id
  - titre
  - description
  - auteur
  - date de publication
  - est_supprime
- Historique_suppression

  - id
  - livre (FK -> Livre)
  - utilisateur (FK -> Utilisateur)
  - date heure
- Emprunt

  - id
  - livre (FK -> Livre)
  - date d'emprunt
  - date prévue de retour
  - date de retour
  - user_id (FK -> utilisateur)
- Notification

  - id
  - expéditeur (FK -> Utilisateur [role:admin])
  - récepteur (FK -> Utilisateur [role:utilisateur])
  - date d'envoi
