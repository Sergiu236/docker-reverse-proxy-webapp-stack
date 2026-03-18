<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Item;

class ItemController extends Controller
{
    private Item $itemModel;

    public function __construct()
    {
        $this->itemModel = new Item();
    }

    public function index(): void
    {
        $this->requireAuth();
        $serverIp = gethostbyname(gethostname());
        $items = $this->itemModel->allByUser((int) $_SESSION['user_id']);
        $this->view('items/index', compact('items', 'serverIp'));
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('items/create');
    }

    public function store(): void
    {
        $this->requireAuth();

        $name        = trim($_POST['name']        ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $this->view('items/create', ['error' => 'Name is required.']);
            return;
        }

        $this->itemModel->create([
            'user_id'     => (int) $_SESSION['user_id'],
            'name'        => $name,
            'description' => $description,
        ]);

        $this->redirect('/items');
    }

    public function edit(): void
    {
        $this->requireAuth();
        $id   = (int) ($_GET['id'] ?? 0);
        $item = $this->itemModel->findOwned($id, (int) $_SESSION['user_id']);

        if (!$item) {
            $this->redirect('/items');
        }

        $this->view('items/edit', compact('item'));
    }

    public function update(): void
    {
        $this->requireAuth();

        $id          = (int) ($_POST['id']          ?? 0);
        $name        = trim($_POST['name']           ?? '');
        $description = trim($_POST['description']    ?? '');

        $item = $this->itemModel->findOwned($id, (int) $_SESSION['user_id']);
        if (!$item) {
            $this->redirect('/items');
        }

        if (empty($name)) {
            $this->view('items/edit', ['item' => $item, 'error' => 'Name is required.']);
            return;
        }

        $this->itemModel->update($id, compact('name', 'description'));
        $this->redirect('/items');
    }

    public function destroy(): void
    {
        $this->requireAuth();

        $id   = (int) ($_POST['id'] ?? 0);
        $item = $this->itemModel->findOwned($id, (int) $_SESSION['user_id']);

        if ($item) {
            $this->itemModel->delete($id);
        }

        $this->redirect('/items');
    }
}
