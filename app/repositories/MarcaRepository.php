<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Marca;
use PDO;

class MarcaRepository
{

    private PDO $connection;


    function __construct()
    {
        $this->connection = ConnectionFactory::getConnection();
    }

    public function getMarcas(): array
    {

        $stm = $this->connection->prepare("SELECT * FROM marcas");
        $stm->execute();

        $marcas = $stm->fetchAll();

        return $marcas;
    }

    public function getMarca(int $id)
    {

        $stm = $this->connection->prepare("SELECT * FROM marcas WHERE id = :id");
        $stm->bindValue('id', $id);

        $stm->execute();

        $marca = $stm->fetch();

        return $marca;
    }

    public function saveMarca(Marca $marca)
    {

        $sql = "INSERT INTO marcas (nome, tipo, natureza, classe_nice, descricao, titular, data_deposito, status, imagem, observacoes) " .
       "VALUES(:nome, :tipo, :natureza, :classe_nice, :descricao, :titular, :data_deposito, :status, :imagem, :observacoes)";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome', $marca->getNome());
        $stmt->bindValue(':tipo', $marca->getTipo());
        $stmt->bindValue(':natureza', $marca->getNatureza());
        $stmt->bindValue(':classe_nice', $marca->getClasseNice());
        $stmt->bindValue(':descricao', $marca->getDescricao());
        $stmt->bindValue(':titular', $marca->getTitular());
        $stmt->bindValue(':data_deposito', $marca->getDataDeposito());
        $stmt->bindValue(':status', $marca->getStatus());
        $stmt->bindValue(':imagem', $marca->getImagem());
        $stmt->bindValue(':observacoes', $marca->getObservacoes());

        return $stmt->execute();
    }

    public function updateMarca(Marca $marca)
    {
        $sql = "UPDATE marcas SET nome = :nome, tipo = :tipo, natureza = :natureza, classe_nice = :classe_nice, descricao = :descricao, titular = :titular, data_deposito = :data_deposito, status = :status, imagem = :imagem, observacoes = :observacoes
        WHERE id = :id";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $marca->getId());
        $stmt->bindValue(':nome', $marca->getNome());
        $stmt->bindValue(':tipo', $marca->getTipo());
        $stmt->bindValue(':natureza', $marca->getNatureza());
        $stmt->bindValue(':classe_nice', $marca->getClasseNice());
        $stmt->bindValue(':descricao', $marca->getDescricao());
        $stmt->bindValue(':titular', $marca->getTitular());
        $stmt->bindValue(':data_deposito', $marca->getDataDeposito());
        $stmt->bindValue(':status', $marca->getStatus());
        $stmt->bindValue(':imagem', $marca->getImagem());
        $stmt->bindValue(':observacoes', $marca->getObservacoes());

        return $stmt->execute();
    }

    public function deleteMarca(int $id)
    {
        $stmt = $this->connection->prepare("DELETE FROM marcas WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
