<?php

namespace Pageflow\Core\modules\templates\visuals\partials;

use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\view\TemplateData;
use Pageflow\Core\view\views\Panel;
use Pageflow\Core\view\views\TextArea;

class PartialCodeEditor extends Panel {

    private Partial $partial;

    public function __construct(Partial $partial) {
        parent::__construct('templates.code_editor.panel_title', 'template_content_panel');
        $this->partial = $partial;
    }

    public function getPanelContentTemplate(): string {
        return "templates/templates/templates/template_code_editor.tpl";
    }

    public function loadPanelContent(TemplateData $data): void {
        $textArea = new TextArea("partial_{$this->partial->getId()}_code_field", $this->getTextResource('template.code_editor.label'), $this->partial->getCode(), false, false, 'code_editor');
        $data->assign('code_editor', $textArea->render());
    }

}
