<?php
// app/Controllers/AuthController.php

require_once ROOT_PATH . '/app/Core/Controller.php';
require_once ROOT_PATH . '/app/Models/UserModel.php';

class AuthController extends Controller {

    public function index() {
        $this->login();
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirectByRole($_SESSION['role']);
        }

        $error = '';

        if ($this->isPost()) {
            $email    = $this->post('email');
            $password = $this->post('password');

            if (empty($email) || empty($password) || empty($this->post('role'))) {
                $error = 'Veuillez remplir tous les champs.';
            } else {
                $selectedRole = $this->post('role');
                $model = new UserModel();
                $user  = $model->findByEmail($email);

                if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
                    if ($user['role'] !== $selectedRole) {
                        $error = 'Le rôle sélectionné ne correspond pas à ce compte.';
                    } else {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['nom']     = $user['nom'];
                        $_SESSION['prenom']  = $user['prenom'];
                        $_SESSION['role']    = $user['role'];
                        $this->redirectByRole($user['role']);
                    }
                } else {
                    $error = 'Email ou mot de passe incorrect.';
                }
            }
        }

        $this->render('auth/login', ['error' => $error], 'auth');
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php?page=auth&action=login');
        exit();
    }

    public function clearNotifications() {
        if (isset($_SESSION['user_id'])) {
            require_once ROOT_PATH . '/app/Models/NotificationModel.php';
            $notifModel = new NotificationModel();
            $notifModel->markAsRead($_SESSION['user_id'], $_SESSION['role']);
        }
        $this->redirectByRole($_SESSION['role']);
    }

    private function redirectByRole($role) {
        switch ($role) {
            case 'Stagiaire':
                $this->redirect('page=stagiaire&action=dashboard');
                break;
            case 'Encadrant':
                $this->redirect('page=encadrant&action=dashboard');
                break;
            case 'RH':
                $this->redirect('page=rh&action=dashboard');
                break;
            default:
                $this->redirect('page=auth&action=login');
        }
    }
}
