<?php

namespace Pageflow\Core\modules\templates\visuals\partials;

use Pageflow\Core\modules\templates\dao\PartialDao;
use Pageflow\Core\modules\templates\dao\PartialDaoMysql;
use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\view\TemplateData;
use Pageflow\Core\view\views\Panel;

class PartialsList extends Panel {

    private PartialDao $partialDao;
    private ?Partial $currentPartial;

    public function __construct(?Partial $currentPartial = null) {
        parent::__construct('partials_list_title', 'partial_list_panel');
        $this->partialDao = PartialDaoMysql::getInstance();
        $this->currentPartial = $currentPartial;
    }

    public function getPanelContentTemplate(): string {
        return "templates/templates/partials/partial_list.tpl";
    }

    public function loadPanelContent(TemplateData $data): void {
        $partials = array();
        foreach ($this->partialDao->getPartials() as $partial) {
            $partials[] = array(
                "id" => $partial->getId(),
                "name" => $partial->getName(),
                "is_active" => $this->currentPartial && $this->currentPartial->getId() === $partial->getId()
            );
        }
        $data->assign("partials", $partials);
    }

}
