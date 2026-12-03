<?php

namespace Pageflow\Core\modules\templates;

use Pageflow\Core\core\form\Form;
use Pageflow\Core\core\form\FormException;
use Pageflow\Core\frontend\helper\PartialCollection;
use Pageflow\Core\modules\templates\dao\PartialDao;
use Pageflow\Core\modules\templates\dao\PartialDaoMysql;
use Pageflow\Core\modules\templates\model\Partial;

class PartialForm extends Form {

    private Partial $partial;
    private PartialDao $partialDao;

    public function __construct(Partial $partial) {
        $this->partial = $partial;
        $this->partialDao = PartialDaoMysql::getInstance();
    }

    public function loadFields(): void {
        $id = $this->partial->getId();
        $this->partial->setName($this->getMandatoryFieldValue("partial_{$id}_name_field"));
        $this->partial->setCode($this->getFieldValue("partial_{$id}_code_field"));

        $identifierField = "partial_{$id}_identifier_field";
        $identifier = $this->getMandatoryFieldValue($identifierField);
        if ($identifier === PartialCollection::RAW) {
            $this->raiseError($identifierField, "partials_error_identifier_reserved");
        } else if ($identifier) {
            $existing = $this->partialDao->getPartialByIdentifier($identifier);
            if ($existing && $existing->getId() !== $this->partial->getId()) {
                $this->raiseError($identifierField, "partials_error_identifier_in_use");
            }
            $this->partial->setIdentifier($identifier);
        }

        if ($this->hasErrors()) {
            throw new FormException();
        }
    }

}
