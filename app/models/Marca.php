<?php 

namespace app\models;

use DateTimeImmutable;

class Marca {

    private int $id;
    private string $nome;
    private ?string $tipo;
    private ?string $natureza;
    private ?string $classeNice;
    private ?string $descricao;
    private ?string $titular;
    private ?string $dataDeposito;
    private ?string $status;
    private ?string $imagem;
    private ?string $observacoes;
    private DateTimeImmutable $criadoEm;

    

    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of tipo
     */
    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     */
    public function setTipo(?string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get the value of natureza
     */
    public function getNatureza(): ?string
    {
        return $this->natureza;
    }

    /**
     * Set the value of natureza
     */
    public function setNatureza(?string $natureza): self
    {
        $this->natureza = $natureza;

        return $this;
    }

    /**
     * Get the value of classeNice
     */
    public function getClasseNice(): ?string
    {
        return $this->classeNice;
    }

    /**
     * Set the value of classeNice
     */
    public function setClasseNice(?string $classeNice): self
    {
        $this->classeNice = $classeNice;

        return $this;
    }

    /**
     * Get the value of descricao
     */
    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    /**
     * Set the value of descricao
     */
    public function setDescricao(?string $descricao): self
    {
        $this->descricao = $descricao;

        return $this;
    }

    /**
     * Get the value of titular
     */
    public function getTitular(): ?string
    {
        return $this->titular;
    }

    /**
     * Set the value of titular
     */
    public function setTitular(?string $titular): self
    {
        $this->titular = $titular;

        return $this;
    }

    /**
     * Get the value of dataDeposito
     */
    public function getDataDeposito(): ?string
    {
        return $this->dataDeposito;
    }

    /**
     * Set the value of dataDeposito
     */
    public function setDataDeposito(?string $dataDeposito): self
    {
        $this->dataDeposito = $dataDeposito;

        return $this;
    }

    /**
     * Get the value of status
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * Set the value of status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get the value of imagem
     */
    public function getImagem(): ?string
    {
        return $this->imagem;
    }

    /**
     * Set the value of imagem
     */
    public function setImagem(?string $imagem): self
    {
        $this->imagem = $imagem;

        return $this;
    }

    /**
     * Get the value of observacoes
     */
    public function getObservacoes(): ?string
    {
        return $this->observacoes;
    }

    /**
     * Set the value of observacoes
     */
    public function setObservacoes(?string $observacoes): self
    {
        $this->observacoes = $observacoes;

        return $this;
    }

    /**
     * Get the value of criadoEm
     */
    public function getCriadoEm(): DateTimeImmutable
    {
        return $this->criadoEm;
    }

    /**
     * Set the value of criadoEm
     */
    public function setCriadoEm(DateTimeImmutable $criadoEm): self
    {
        $this->criadoEm = $criadoEm;

        return $this;
    }
}