<?php

namespace Pageflow\Core\modules\templates\visuals\partials;

use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\view\TemplateData;
use Pageflow\Core\view\views\Panel;
use Pageflow\Core\view\views\TextField;

class PartialEditor extends Panel {

    private Partial $partial;

    public function __construct(Partial $partial) {
        parent::__construct('partial_editor_panel_title', 'partial_editor_panel');
        $this->partial = $partial;
    }

    public function getPanelContentTemplate(): string {
        return "templates/templates/partials/partial_editor.tpl";
    }

    public function loadPanelContent(TemplateData $data): void {
        $id = $this->partial->getId();
        $data->assign("id", $id);

        $nameField = new TextField("partial_{$id}_name_field", $this->getTextResource("partial_editor_name_field"), $this->partial->getName(), true, false, null);
        $data->assign("name_field", $nameField->render());
        $identifierField = new TextField("partial_{$id}_identifier_field", $this->getTextResource("partial_editor_identifier_field"), $this->partial->getIdentifier(), true, false, null);
        $data->assign("identifier_field", $identifierField->render());
    }

}
