<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller
{
    public function index() {
        $this->json(200, ['ok' => true, 'area' => 'admin']);
    }

    public function usersIndex() {
        $users = $this->model('UserModel')->getAll();
        $this->json(200, ['data' => $users]);
    }

    public function usersShow() {
        $id = $_GET['id'] ?? null;
        $user = $this->model('UserModel')->find($id);
        $user ? $this->json(200, ['data' => $user]) : $this->error(404, 'User not found!');
    }

    public function usersStore() {
        $body = $this->body();
        $ok = $this->model('UserModel')->create($body);
        $ok ? $this->json(201, ['created' => true]) : $this->error(400, 'Create failed');
    }

    public function usersUpdate() {
        $id = $_GET['id'] ?? null;
        $ok = $this->model('UserModel')->update($id, $this->body());
        $ok ? $this->json(200, ['updated' => true]) : $this->error(400, 'Update failed');
    }

    public function usersDestroy() {
        $id = $_GET['id'] ?? null;
        $ok = $this->model('UserModel')->delete($id);
        $ok ? $this->json(200, ['deleted' => true]) : $this->error(400, 'Delete failed');
    }
}
