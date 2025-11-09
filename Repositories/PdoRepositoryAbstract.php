<?php
declare(strict_types=1);

namespace Repositories;

use App;
use PDO;
use ValueObjects\PdoDataMapVO;

class PdoRepositoryAbstract implements PdoRepositoryInterface
{
    private static PDO|null $dbConnect = null;

    /**
     * Имя таблицы БД, соотвествующей репозиторию
     *
     * @var string
     */
    public string $tableName {
        get {
            return $this->tableName;
        }
    }

    /**
     * PDO-соединение
     * @return PDO|null
     */
    public static function getDB(): ?PDO
    {
        if (null === self::$dbConnect){

            self::$dbConnect = new PDO(
                dsn: App::getEnvParam('DB_DSN')
                , username: App::getEnvParam('DB_USER_NAME')
                , password: App::getEnvParam('DB_PASSWORD')
            );

        }

        return self::$dbConnect;
    }

    /**
     * Поиск записи по id
     *
     * @param int $id
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = :id";
        $st = self::getDB()->prepare($sql);
        $st->bindParam(":id", $id);
        $st->execute();

        return $st->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Выполняет безопасную INSERT инструкцию в БД, на основании $dataMap
     *
     * @param PdoDataMapVO[] $dataMap
     * @return int|null
     * @throws \Exception
     */
    public function insertIntoTable(array $dataMap): ?int
    {
        if (!isset($dataMap[0])) {
            return null;
        }

        foreach ($dataMap as $dataMapVO) {

            if ( !($dataMapVO instanceof PdoDataMapVO) ) {
                throw new \Exception('При вставке записи в таблицу пришло описание dataMap, не соответствующее классу PdoDataMapVO');
            }

            if (isset($fieldsList)){
                $fieldsList .= ', ';
            } else {
                $fieldsList = '';
            }
            $fieldsList .= $dataMapVO->fieldName;

            if (isset($placeholdersList)){
                $placeholdersList .= ', ';
            } else {
                $placeholdersList = '';
            }
            $placeholdersList .= ':' . $dataMapVO->fieldName;

        }

        $sql = "INSERT INTO {$this->tableName} ({$fieldsList}) VALUES ({$placeholdersList})";

        $st = self::getDB()->prepare($sql);
        foreach ($dataMap as $dataMapVO) {
            $st->bindParam( ':' . $dataMapVO->fieldName, $dataMapVO->value, $dataMapVO->valueType);
        }

        if (!$st->execute()) {
            return null;
        }

        $id = $this->getDB()->lastInsertId();

        if (!isset($id)) {
            return null;
        }

        return (int) $id;

    }

    /**
     * Поиск записи по униклаьному коду
     *
     * @param string $code
     * @return array|null
     */
    public function findByCode(string $code): ?array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE code = :code";
        $st = self::getDB()->prepare($sql);
        $st->bindParam(":code", $code);
        $st->execute();

        $result = $st->fetch(PDO::FETCH_ASSOC);
        if ($result === false) {
            return null;
        }

        return $result;
    }

}