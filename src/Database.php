<?php

namespace App;

use PDO;
use PDOException;

/**
 * Classe de ligação à base de dados usando o padrão Singleton.
 */
class Database
{
    private static ?Database $_instance = null;
    private PDO $connection;

    /**
     * O construtor é privado para prevenir a criação de instâncias diretas.
     */
    private function __construct()
    {
        // Carrega a configuração da base de dados
        $config = require __DIR__ . '/../config/database.php';

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $config['user'], $config['password'], $options);
        } catch (PDOException $e) {
            // Numa aplicação real, este erro deveria ser registado e uma mensagem genérica apresentada.
            // Por simplicidade, vamos apenas lançar a exceção.
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    /**
     * Obtém a instância única da classe Database.
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Retorna o objeto de ligação PDO.
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Previne a clonagem da instância.
     */
    private function __clone()
    {
    }

    /**
     * Previne a desserialização da instância.
     */
    public function __wakeup()
    {
    }
}
