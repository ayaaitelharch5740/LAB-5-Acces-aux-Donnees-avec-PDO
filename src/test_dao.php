<?php
declare(strict_types=1);

// Autoload simple (si Composer n'est pas utilisé)
spl_autoload_register(function(string $className){

    $namespacePrefix = 'App\\';
    $baseDirectory = __DIR__ . '/';
    $prefixLength = strlen($namespacePrefix);

    if (strncmp($className, $namespacePrefix, $prefixLength) !== 0) {
        return;
    }

    $relativeClass = substr($className, $prefixLength);
    $filePath = $baseDirectory . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($filePath)) {
        require $filePath;
    }
});

use App\Log\Logger;
use App\Database\DBConnection;
use App\Dao\FiliereDao;
use App\Dao\EtudiantDao;
use App\Entity\Filiere;
use App\Entity\Etudiant;

$log = new Logger(__DIR__ . '/PhpProject5/logs/pdo_errors.log');

DBConnection::init($log);

$filiereRepository = new FiliereDao($log);
$etudiantRepository = new EtudiantDao($log);

function show(string $title, $data): void
{
    if (is_scalar($data)) {
        $value = $data;
    } else {
        $value = json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    echo "[TEST] {$title} => {$value}" . PHP_EOL;
}

/* -------------------------
   CRUD FILIERE
-------------------------- */

$filiere = new Filiere(null, 'PHY', 'Physique');
echo "<br>";
$filiereId = $filiereRepository->insert($filiere);
show('Filiere inserted id', $filiereId);
echo "<br>";
$retrievedFiliere = $filiereRepository->findById($filiereId);
show(
    'Filiere findById',
    $retrievedFiliere ? $retrievedFiliere->getCode().' / '.$retrievedFiliere->getLibelle() : 'null'
);
echo "<br>";
$allFilieres = $filiereRepository->findAll();
show('Filiere total count', count($allFilieres));
echo "<br>";
$filiere->setLibelle('Physique Fondamentale');
show('Filiere updated', $filiereRepository->update($filiere));
echo "<br>";
show('Filiere deleted', $filiereRepository->delete($filiereId));
echo "<br>";

/* -------------------------
   CRUD ETUDIANT
-------------------------- */

$filiereInfo = $filiereRepository->findById(1);

if (!$filiereInfo) {
    $tmpFiliere = new Filiere(null, 'INFO', 'Informatique');
    $filiereRepository->insert($tmpFiliere);
    $filiereInfo = $tmpFiliere;
}

$student = new Etudiant(
    null,
    'CNE9000',
    'Martin',
    'Bob',
    'bob.martin@example.com',
    (int)$filiereInfo->getId()
);
echo "<br>";
$studentId = $etudiantRepository->insert($student);
show('Etudiant inserted id', $studentId);
echo "<br>";
$retrievedStudent = $etudiantRepository->findById($studentId);
show('Etudiant findById', $retrievedStudent ? $retrievedStudent->getEmail() : 'null');
echo "<br>";
$allStudents = $etudiantRepository->findAll();
show('Etudiant total count', count($allStudents));
echo "<br>";
$student->setNom('Martin-Updated');
show('Etudiant updated', $etudiantRepository->update($student));
echo "<br>";
show('Etudiant deleted', $etudiantRepository->delete($studentId));
echo "<br>";

/* -------------------------
   TEST ERREUR (email dupliqué)
-------------------------- */

try {

    $testStudent = new Etudiant(
        null,
        'CNE8001',
        'Dup',
        'A',
        'alice@example.com',
        (int)$filiereInfo->getId()
    );

    $etudiantRepository->insert($testStudent);
echo "<br>";
    show('Duplicate email test', 'unexpected success');

} catch (\PDOException $exception) {
echo "<br>";
    show('Duplicate email test', 'OK (exception)');
}


/* -------------------------
   DEMO TRANSACTION
-------------------------- */

$pdo = DBConnection::get();

try {

    $pdo->beginTransaction();

    $transactionFiliere = new Filiere(null, 'CHEM', 'Chimie');
    $filiereRepository->insert($transactionFiliere);

    $transactionStudent = new Etudiant(
        null,
        'CNE7000',
        'Chem',
        'Tx',
        'chem.unique@example.com',
        (int)$transactionFiliere->getId()
    );

    $etudiantRepository->insert($transactionStudent);

    $pdo->commit();
echo "<br>";
    show('Transaction', 'COMMIT');
echo "<br>";
} catch (\PDOException $exception) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
echo "<br>";
    show('Transaction', 'ROLLBACK: '.$exception->getMessage());
    echo "<br>";
}