<?php
namespace App\Controllers;
use App\Models\AutoModel;

class AutosController {
    private $model;

    public function __construct() {
        $this->model = new AutoModel();
    }

    public function index() {
        $autos = $this->model->obtenerTodos();
        $title = 'Lista de Autos';
        $css_specific = 'autos';
        $content = '../app/Views/Autos/index.php';
        require '../app/Views/layout.php';
    }

    public function crear() {
        $title = 'Crear Autos';
        $css_specific = 'autos';
        $content = '../app/Views/Autos/crear.php';
        require '../app/Views/layout.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/autos');
    }

    public function editar($id) {
        $autos = $this->model->obtenerPorId($id);
        $css_specific = 'autos';
        $content = '../app/Views/Autos/editar.php';
        require  '../app/Views/layout.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/autos');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/autos');
    }
}
