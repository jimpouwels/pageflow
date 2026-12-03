<?php

namespace Pageflow\Core\modules\templates\model;

use Pageflow\Core\core\model\Entity;
use Pageflow\Core\modules\templates\dao\TemplateDaoMysql;

class Template extends Entity {

    private string $name;
    private ?string $code;
    private ?int $scopeId;
    private array $templateVarDefs = array();

    public static function constructFromRecord(array $row): Template {
        $template = new Template();
        $template->initFromDb($row);
        return $template;
    }

    protected function initFromDb(array $row): void {
        $this->setName($row['name']);
        $this->setCode($row['code']);
        $this->setScopeId($row['scope_id']);
        parent::initFromDb($row);
        $this->setTemplateVarDefs(TemplateDaoMysql::getInstance()->getTemplateVarDefs($this));
    }

    public function getTemplateVarDefs(): array {
        return $this->templateVarDefs;
    }

    public function setTemplateVarDefs(array $templateVarDefs): void {
        $this->templateVarDefs = $templateVarDefs;
    }

    public function getCode(): ?string {
        return $this->code;
    }

    public function getTemplateVarDef(string $varName): TemplateVarDef {
        return array_filter($this->templateVarDefs, fn($templateVarDef) => $varName == $templateVarDef->getName())[0];
    }

    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function setCode(?string $code): void {
        $this->code = $code;
    }

    public function getScopeId(): ?int {
        return $this->scopeId;
    }

    public function setScopeId(?int $scopeId): void {
        $this->scopeId = $scopeId;
    }

    public function addTemplateVarDef(TemplateVarDef $templateVarDef): void {
        $this->templateVarDefs[] = $templateVarDef;
    }

    public function deleteTemplateVarDef(TemplateVarDef $templateVarDefToDelete): void {
        $this->templateVarDefs = array_filter($this->templateVarDefs, fn($templateVarDef) => $templateVarDef->getId() !== $templateVarDefToDelete->getId());
    }

}