<?php
declare(strict_types=1);

namespace App\Dao;

use PDO;
use PDOException;
use App\Entity\Filiere;
use App\Database\DBConnection;
use App\Log\Logger;

class FiliereDao
{
    /** @var Logger */
    private $log;

    public function __construct(Logger $logger)
    {
        $this->log = $logger;
    }

    public function insert(Filiere $filiere): int
    {
        $query = 'INSERT INTO filiere(code, libelle) VALUES(:code, :libelle)';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $statement->bindValue(':code', $filiere->getCode(), PDO::PARAM_STR);
            $statement->bindValue(':libelle', $filiere->getLibelle(), PDO::PARAM_STR);

            $statement->execute();

            $generatedId = (int) $connection->lastInsertId();
            $filiere->setId($generatedId);

            return $generatedId;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query
                ]
            );

            throw $exception;
        }
    }

    public function update(Filiere $filiere): bool
    {
        $query = 'UPDATE filiere SET code = :code, libelle = :libelle WHERE id = :id';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $identifier = $filiere->getId();
            $codeValue  = $filiere->getCode();
            $labelValue = $filiere->getLibelle();

            $statement->bindParam(':id', $identifier, PDO::PARAM_INT);
            $statement->bindParam(':code', $codeValue, PDO::PARAM_STR);
            $statement->bindParam(':libelle', $labelValue, PDO::PARAM_STR);

            $statement->execute();

            return $statement->rowCount() > 0;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query,
                    'id' => $filiere->getId()
                ]
            );

            throw $exception;
        }
    }

    public function delete(int $identifier): bool
    {
        $query = 'DELETE FROM filiere WHERE id = :id';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $statement->bindValue(':id', $identifier, PDO::PARAM_INT);
            $statement->execute();

            return $statement->rowCount() > 0;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query,
                    'id' => $identifier
                ]
            );

            throw $exception;
        }
    }

    public function findById(int $identifier): ?Filiere
    {
        $query = 'SELECT id, code, libelle FROM filiere WHERE id = :id';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $statement->bindValue(':id', $identifier, PDO::PARAM_INT);
            $statement->execute();

            $result = $statement->fetch();

            if (!$result) {
                return null;
            }

            return new Filiere(
                (int)$result['id'],
                (string)$result['code'],
                (string)$result['libelle']
            );

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query,
                    'id' => $identifier
                ]
            );

            throw $exception;
        }
    }

    public function findAll(): array
    {
        $query = 'SELECT id, code, libelle FROM filiere ORDER BY id ASC';

        try {
            $connection = DBConnection::get();
            $statement = $connection->query($query);

            $data = $statement->fetchAll();

            $filieres = [];

            foreach ($data as $row) {
                $filieres[] = new Filiere(
                    (int)$row['id'],
                    (string)$row['code'],
                    (string)$row['libelle']
                );
            }

            return $filieres;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query
                ]
            );

            throw $exception;
        }
    }
}