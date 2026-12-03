<?php

namespace Pageflow\Core\modules\templates;

use Pageflow\Core\core\form\FormException;
use Pageflow\Core\modules\templates\dao\PartialDao;
use Pageflow\Core\modules\templates\dao\PartialDaoMysql;
use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\request_handlers\HttpRequestHandler;

class PartialRequestHandler extends HttpRequestHandler {

    private static string $PARTIAL_ID_GET = "partial";
    private static string $PARTIAL_ID_POST = "partial_id";

    private PartialDao $partialDao;
    private ?Partial $currentPartial = null;

    public function __construct() {
        $this->partialDao = PartialDaoMysql::getInstance();
    }

    public function handleGet(): void {
        if (!empty($_GET[self::$PARTIAL_ID_GET])) {
            $this->currentPartial = $this->partialDao->getPartial(intval($_GET[self::$PARTIAL_ID_GET]));
        }
    }

    public function handlePost(): void {
        $this->currentPartial = $this->getPartialFromPostRequest();
        if ($this->isAction("add_partial")) {
            $this->addPartial();
        } else if ($this->isAction("update_partial") && $this->currentPartial) {
            $this->updatePartial();
        } else if ($this->isAction("delete_partial") && $this->currentPartial) {
            $this->deletePartial();
        }
    }

    public function getCurrentPartial(): ?Partial {
        return $this->currentPartial;
    }

    private function addPartial(): void {
        $partial = new Partial();
        $partial->setName($this->getTextResource('partials_new_name'));
        $partial->setIdentifier(uniqid('partial_'));
        $this->partialDao->storePartial($partial);
        $this->redirectTo($this->getBackendBaseUrl() . "&partial=" . $partial->getId());
    }

    private function updatePartial(): void {
        $partialForm = new PartialForm($this->currentPartial);
        try {
            $partialForm->loadFields();
            $this->partialDao->updatePartial($this->currentPartial);
            $this->sendSuccessMessage($this->getTextResource('message_partial_successfully_saved'));
        } catch (FormException $e) {
            $this->sendErrorMessage($this->getTextResource('message_partial_not_saved'));
        }
    }

    private function deletePartial(): void {
        $this->partialDao->deletePartial($this->currentPartial);
        $this->sendSuccessMessage($this->getTextResource('message_partial_successfully_deleted'));
        $this->redirectTo($this->getBackendBaseUrl());
    }

    private function getPartialFromPostRequest(): ?Partial {
        if (isset($_POST[self::$PARTIAL_ID_POST])) {
            return $this->partialDao->getPartial(intval($_POST[self::$PARTIAL_ID_POST]));
        }
        return null;
    }

    private function isAction(string $action): bool {
        return isset($_POST["action"]) && $_POST["action"] == $action;
    }

}
