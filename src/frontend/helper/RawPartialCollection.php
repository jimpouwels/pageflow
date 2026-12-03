<?php

namespace Pageflow\Core\frontend\helper;

use ArrayAccess;
use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\modules\templates\service\TemplateService;

/**
 * {$partial.raw.identifier}: the code of a partial, unprocessed.
 */
class RawPartialCollection implements ArrayAccess {

    private TemplateService $templateService;

    public function __construct(TemplateService $templateService) {
        $this->templateService = $templateService;
    }

    public static function find(TemplateService $templateService, string $identifier): ?Partial {
        $partial = $templateService->getPartialByIdentifier($identifier);
        return $partial && trim($partial->getCode() ?? '') !== '' ? $partial : null;
    }

    public function offsetExists(mixed $offset): bool {
        return self::find($this->templateService, (string)$offset) !== null;
    }

    public function offsetGet(mixed $offset): mixed {
        return self::find($this->templateService, (string)$offset)?->getCode() ?? '';
    }

    public function offsetSet(mixed $offset, mixed $value): void {}

    public function offsetUnset(mixed $offset): void {}

}
