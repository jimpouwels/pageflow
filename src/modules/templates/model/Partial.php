<?php

namespace Pageflow\Core\modules\templates\model;

use Pageflow\Core\core\model\Entity;

class Partial extends Entity {

    private string $name = '';
    private string $identifier = '';
    private ?string $code = null;

    public static function constructFromRecord(array $row): Partial {
        $partial = new Partial();
        $partial->initFromDb($row);
        return $partial;
    }

    protected function initFromDb(array $row): void {
        $this->setName($row['name']);
        $this->setIdentifier($row['identifier']);
        $this->setCode($row['code']);
        parent::initFromDb($row);
    }

    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function getIdentifier(): string {
        return $this->identifier;
    }

    public function setIdentifier(string $identifier): void {
        $this->identifier = $identifier;
    }

    public function getCode(): ?string {
        return $this->code;
    }

    public function setCode(?string $code): void {
        $this->code = $code;
    }

}
