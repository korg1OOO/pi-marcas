<?php 

namespace app\services;

use app\models\Marca;
use app\repositories\MarcaRepository;

class MarcaService {

    private MarcaRepository $repository;

    public function __construct(){

        $this->repository = new MarcaRepository();

    }

    public function getMarcas(){
        return $this->repository->getMarcas();
    
    }

    public function getMarca(int $id){
        return $this->repository->getMarca($id);
    }

    public function saveMarca(Marca $marca){
        if (empty($marca->getNome())) {
            return false;
        }

        if (strlen($marca->getNome()) > 255) {
            return false;
        }

        if (strlen($marca->getTipo()) > 50) {
            return false;
        }

        if (strlen($marca->getNatureza()) > 50) {
            return false;
        }

        if (strlen($marca->getClasseNice()) > 10) {
            return false;
        }

        if (strlen($marca->getTitular()) > 255) {
            return false;
        }

        if (strlen($marca->getStatus()) > 50) {
            return false;
        }

        if (strlen($marca->getImagem()) > 255) {
            return false;
        }

        if (!empty($marca->getDataDeposito()) && !strtotime($marca->getDataDeposito())) {
            return false;
        }

        if (!empty($marca->getClasseNice()) && !is_numeric($marca->getClasseNice())) { // LEMBRAR QUE ESSE E O DEBAIXO SÃO PQ CLASSE DE NICE É NÚMEROS DE 1 A 45
            return false;
        }

        if (!empty($marca->getClasseNice())) {
            $classe = (int)$marca->getClasseNice();
            if ($classe < 1 || $classe > 45) {
                return false;
            }
        }

        if ($this->marcaJaExiste($marca->getNome())) { // AQUI MINHA REGRA DE NEGÓCIO (NÃO PODE CADASTRAR MARCAS COM NOMES IGUAIS)
            return false;
        }

        return $this->repository->saveMarca($marca);
    }

    public function updateMarca(Marca $marca)
    {
        if ($this->marcaJaExiste($marca->getNome(), $marca->getId())) { // MINHA RN NA EDIÇÃO TAMBÉM
            return false;
        }

        return $this->repository->updateMarca($marca);
    }

    public function deleteMarca(int $id)
    {
        return $this->repository->deleteMarca($id);
    }

    private function marcaJaExiste(string $nome, int $idExcluir)
    {
        $marcas = $this->getMarcas();
        foreach ($marcas as $m) {
            if (strtolower($m['nome']) === strtolower($nome)) {
                return true;
            }
        }
        return false;
    }

}