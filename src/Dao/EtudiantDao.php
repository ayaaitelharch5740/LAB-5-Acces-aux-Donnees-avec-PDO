<?php
declare(strict_types=1);

namespace App\Dao;

use PDO;
use PDOException;
use App\Entity\Etudiant;
use App\Database\DBConnection;
use App\Log\Logger;

class EtudiantDao
{
    /** @var Logger */
    private $log;

    public function __construct(Logger $logger)
    {
        $this->log = $logger;
    }

    public function insert(Etudiant $etudiant): int
    {
        $query = 'INSERT INTO etudiant(cne, nom, prenom, email, filiere_id) 
                  VALUES(:cne, :nom, :prenom, :email, :filiere_id)';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $statement->bindValue(':cne', $etudiant->getCne(), PDO::PARAM_STR);
            $statement->bindValue(':nom', $etudiant->getNom(), PDO::PARAM_STR);
            $statement->bindValue(':prenom', $etudiant->getPrenom(), PDO::PARAM_STR);
            $statement->bindValue(':email', $etudiant->getEmail(), PDO::PARAM_STR);
            $statement->bindValue(':filiere_id', $etudiant->getFiliereId(), PDO::PARAM_INT);

            $statement->execute();

            $newId = (int) $connection->lastInsertId();
            $etudiant->setId($newId);

            return $newId;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query,
                    'cne' => $etudiant->getCne(),
                    'email' => $etudiant->getEmail()
                ]
            );

            throw $exception;
        }
    }

    public function update(Etudiant $etudiant): bool
    {
        $query = 'UPDATE etudiant 
                  SET cne = :cne, nom = :nom, prenom = :prenom, email = :email, filiere_id = :filiere_id 
                  WHERE id = :id';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $identifier = $etudiant->getId();
            $cneValue   = $etudiant->getCne();
            $nomValue   = $etudiant->getNom();
            $prenomVal  = $etudiant->getPrenom();
            $emailVal   = $etudiant->getEmail();
            $filiereRef = $etudiant->getFiliereId();

            $statement->bindParam(':id', $identifier, PDO::PARAM_INT);
            $statement->bindParam(':cne', $cneValue, PDO::PARAM_STR);
            $statement->bindParam(':nom', $nomValue, PDO::PARAM_STR);
            $statement->bindParam(':prenom', $prenomVal, PDO::PARAM_STR);
            $statement->bindParam(':email', $emailVal, PDO::PARAM_STR);
            $statement->bindParam(':filiere_id', $filiereRef, PDO::PARAM_INT);

            $statement->execute();

            return $statement->rowCount() > 0;

        } catch (PDOException $exception) {

            $this->log->error(
                $exception->getMessage(),
                [
                    'location' => __METHOD__,
                    'query' => $query,
                    'id' => $etudiant->getId()
                ]
            );

            throw $exception;
        }
    }

    public function delete(int $identifier): bool
    {
        $query = 'DELETE FROM etudiant WHERE id = :id';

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

    public function findById(int $identifier): ?Etudiant
    {
        $query = 'SELECT id, cne, nom, prenom, email, filiere_id 
                  FROM etudiant 
                  WHERE id = :id';

        try {
            $connection = DBConnection::get();
            $statement = $connection->prepare($query);

            $statement->bindValue(':id', $identifier, PDO::PARAM_INT);
            $statement->execute();

            $result = $statement->fetch();

            if (!$result) {
                return null;
            }

            return new Etudiant(
                (int)$result['id'],
                (string)$result['cne'],
                (string)$result['nom'],
                (string)$result['prenom'],
                (string)$result['email'],
                (int)$result['filiere_id']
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
        $query = 'SELECT id, cne, nom, prenom, email, filiere_id 
                  FROM etudiant 
                  ORDER BY id ASC';

        try {
            $connection = DBConnection::get();
            $statement = $connection->query($query);

            $rows = $statement->fetchAll();

            $students = [];

            foreach ($rows as $row) {
                $students[] = new Etudiant(
                    (int)$row['id'],
                    (string)$row['cne'],
                    (string)$row['nom'],
                    (string)$row['prenom'],
                    (string)$row['email'],
                    (int)$row['filiere_id']
                );
            }

            return $students;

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