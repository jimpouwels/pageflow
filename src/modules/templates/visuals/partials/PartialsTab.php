<?php

namespace Pageflow\Core\modules\templates\visuals\partials;

use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\modules\templates\PartialRequestHandler;
use Pageflow\Core\view\views\Visual;

class PartialsTab extends Visual {

    private ?Partial $currentPartial;

    public function __construct(PartialRequestHandler $requestHandler) {
        parent::__construct();
        $this->currentPartial = $requestHandler->getCurrentPartial();
    }

    public function getTemplateFilename(): string {
        return "templates/templates/partials/partial_tab.tpl";
    }

    public function load(): void {
        $this->assign("current_partial_id", $this->currentPartial?->getId());
        $this->assign("partials_list", (new PartialsList($this->currentPartial))->render());
        $this->assign("partial_editor", $this->currentPartial ? (new PartialEditor($this->currentPartial))->render() : "");
        $this->assign("partial_code_editor", $this->currentPartial ? (new PartialCodeEditor($this->currentPartial))->render() : "");
    }

}
