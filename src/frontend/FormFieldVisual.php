<?php

namespace Pageflow\Core\frontend;

use Pageflow\Core\frontend\handlers\FormStatus;
use Pageflow\Core\modules\articles\model\Article;
use Pageflow\Core\modules\pages\model\Page;
use Pageflow\Core\modules\webforms\model\Webform;
use Pageflow\Core\modules\webforms\model\WebformField;
use const Pageflow\CMS_ROOT;

abstract class FormFieldVisual extends FormItemVisual {

    public function __construct(Page $page, ?Article $article, Webform $webform, WebformField $webformField) {
        parent::__construct($page, $article, $webform, $webformField);
    }

    public function loadFormItem(): void {
        $mandatory = false;
        if ($this->getFormItem() instanceof WebformField) {
            $mandatory = $this->getFormItem()->getMandatory();
        }
        $this->assign('value', FormStatus::getFieldValue($this->getFormItem()->getName()));
        $this->assign('mandatory', $mandatory);

        $this->loadFormField();
        $this->assign('form_field_html', $this->renderPresentableTemplate());
    }

    // The field's own template is wrapped by form-field.tpl, which in turn is wrapped by form-item.tpl
    protected function renderFormItemHtml(): string {
        return $this->fetch(CMS_ROOT . "/frontend/templates/form-field.tpl");
    }

    abstract function loadFormField(): void;
}