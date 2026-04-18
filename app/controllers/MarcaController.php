<?php

namespace app\controllers;

use DateTimeImmutable;
use app\core\Controller;
use app\models\Marca;
use app\services\MarcaService;

class MarcaController extends Controller
{
    private MarcaService $service;

    public function __construct()
    {
        $this->service = new MarcaService();
    }

    public function listarTodos()
    {

        $data['lista'] = $this->service->getMarcas();
        $this->view('marcas/marcas_list', $data);
    }

    public function verMarca()
    {

        if (!isset($_GET['id'])) {
            $this->redirect(URL_BASE . '/marcas');
        }

        $id = $_GET['id'];

        $data['marca'] = $this->service->getMarca($id);

        $this->view('marcas/marcas_show', $data);
    }

    public function criar()
    {
        $this->autenticacaoRequired();

        $this->view('marcas/marcas_create', []);
    }

    public function salvar()
    {
        $this->adminRequired();

        $nome = $_POST['nome'];
        $tipo = $_POST['tipo'];
        $natureza = $_POST['natureza'];
        $classeNice = $_POST['classe_nice'];
        $descricao = $_POST['descricao'];
        $titular = $_POST['titular'];
        $dataDeposito = $_POST['data_deposito'];
        $status = $_POST['status'];
        $imagem = $_POST['imagem'] ?? '';
        $observacoes = $_POST['observacoes'];

        $marca = new Marca();

        $marca->setNome($nome);
        $marca->setTipo($tipo);
        $marca->setNatureza($natureza);
        $marca->setClasseNice($classeNice);
        $marca->setDescricao($descricao);
        $marca->setTitular($titular);
        $marca->setDataDeposito($dataDeposito);
        $marca->setStatus($status);
        $marca->setImagem($imagem);
        $marca->setObservacoes($observacoes);

        $this->service->saveMarca($marca);

        $this->redirect(URL_BASE . '/marcas');
    }

    public function editar()
    {
        $this->adminRequired();

        $id = (int)$_GET['id'];
        $data['marca'] = $this->service->getMarca($id);

        $this->view('marcas/marcas_edit', $data);
    }

    public function atualizar()
    {
        $this->adminRequired();

        $id = (int)$_POST['id'];

        $marca = new Marca();
        $marca->setId($id);
        $marca->setNome($_POST['nome']);
        $marca->setTipo($_POST['tipo']);
        $marca->setNatureza($_POST['natureza']);
        $marca->setClasseNice($_POST['classe_nice']);
        $marca->setDescricao($_POST['descricao']);
        $marca->setTitular($_POST['titular']);
        $marca->setDataDeposito($_POST['data_deposito']);
        $marca->setStatus($_POST['status']);
        $marca->setImagem($_POST['imagem'] ?? '');
        $marca->setObservacoes($_POST['observacoes']);

        $this->service->updateMarca($marca);
        $this->redirect(URL_BASE . '/marcas');
    }

    public function excluir()
    {
        $this->adminRequired();

        $id = (int)$_GET['id'];

        $this->service->deleteMarca($id);
        $this->redirect(URL_BASE . '/marcas');
    }
}
