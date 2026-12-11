<?php
// Administration des comptes et des rôles (administrateur).

class AdministrationController
{
    private $utilisateurs;

    public function __construct($utilisateurs)
    {
        $this->utilisateurs = $utilisateurs;
    }

    public function comptes()
    {
        Flight::render('administration/comptes.php', [
            'titre' => 'Comptes utilisateurs',
            'comptes' => $this->utilisateurs->comptes(),
            'erreur' => lire_message('erreur'),
            'succes' => lire_message('flash'),
        ]);
    }

    public function role($id)
    {
        exiger_csrf();
        $role = $_POST['role'] ?? '';
        $ancien = $this->utilisateurs->parId($id)['role'] ?? null;

        if ($id == $_SESSION['utilisateur']['id']) {
            $_SESSION['erreur'] = 'Tu ne peux pas modifier ton propre rôle.';
        } elseif (!$this->utilisateurs->changerRole($id, $role)) {
            $_SESSION['erreur'] = 'Le rôle n’a pas été modifié. Vérifie le compte et le rôle choisi.';
        } else {
            journaliser('role_modifie', ($ancien ?? '?') . ' → ' . $role, 'utilisateur', $id);
            $_SESSION['flash'] = 'Rôle du compte mis à jour.';
        }
        Flight::redirect('/administration/comptes');
    }
}
