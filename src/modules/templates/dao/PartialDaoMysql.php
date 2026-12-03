<?php

namespace Pageflow\Core\modules\templates\dao;

use Pageflow\Core\database\MysqlConnector;
use Pageflow\Core\modules\templates\model\Partial;

class PartialDaoMysql implements PartialDao {

    private static ?PartialDaoMysql $instance = null;
    private MysqlConnector $mysqlConnector;

    private function __construct() {
        $this->mysqlConnector = MysqlConnector::getInstance();
    }

    public static function getInstance(): PartialDaoMysql {
        if (!self::$instance) {
            self::$instance = new PartialDaoMysql();
        }
        return self::$instance;
    }

    public function getPartials(): array {
        $statement = $this->mysqlConnector->prepareStatement("SELECT * FROM partials ORDER BY name ASC");
        $result = $this->mysqlConnector->executeStatement($statement);

        $partials = array();
        while ($row = $result->fetch_assoc()) {
            $partials[] = Partial::constructFromRecord($row);
        }
        return $partials;
    }

    public function getPartial(int $id): ?Partial {
        $statement = $this->mysqlConnector->prepareStatement("SELECT * FROM partials WHERE id = ?");
        $statement->bind_param("i", $id);
        $result = $this->mysqlConnector->executeStatement($statement);
        while ($row = $result->fetch_assoc()) {
            return Partial::constructFromRecord($row);
        }
        return null;
    }

    public function getPartialByIdentifier(string $identifier): ?Partial {
        $statement = $this->mysqlConnector->prepareStatement("SELECT * FROM partials WHERE identifier = ?");
        $statement->bind_param("s", $identifier);
        $result = $this->mysqlConnector->executeStatement($statement);
        while ($row = $result->fetch_assoc()) {
            return Partial::constructFromRecord($row);
        }
        return null;
    }

    public function storePartial(Partial $partial): void {
        $statement = $this->mysqlConnector->prepareStatement("INSERT INTO partials (`name`, `identifier`, `code`) VALUES (?, ?, ?)");
        $name = $partial->getName();
        $identifier = $partial->getIdentifier();
        $code = $partial->getCode();
        $statement->bind_param("sss", $name, $identifier, $code);
        $this->mysqlConnector->executeStatement($statement);
        $partial->setId($this->mysqlConnector->getInsertId());
    }

    public function updatePartial(Partial $partial): void {
        $statement = $this->mysqlConnector->prepareStatement("UPDATE partials SET `name` = ?, `identifier` = ?, `code` = ? WHERE id = ?");
        $name = $partial->getName();
        $identifier = $partial->getIdentifier();
        $code = $partial->getCode();
        $id = $partial->getId();
        $statement->bind_param("sssi", $name, $identifier, $code, $id);
        $this->mysqlConnector->executeStatement($statement);
    }

    public function deletePartial(Partial $partial): void {
        $statement = $this->mysqlConnector->prepareStatement("DELETE FROM partials WHERE id = ?");
        $id = $partial->getId();
        $statement->bind_param("i", $id);
        $this->mysqlConnector->executeStatement($statement);
    }

}
