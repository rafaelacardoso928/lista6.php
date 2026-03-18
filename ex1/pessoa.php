<?php

class Pessoa
{
    public $nome;

    public function apresentar()
    {
        return "Olá, meu nome é <strong>{$this->nome}</strong>";
    }
}
