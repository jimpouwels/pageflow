<?php

namespace Pageflow\Core\frontend\helper;

use ArrayAccess;
use Closure;
use Pageflow\Core\modules\templates\model\Partial;
use Pageflow\Core\modules\templates\service\TemplateService;

/**
 * Exposes the CMS partials to templates as {$partial.identifier}.
 * A partial is rendered on access, with the variables of the template it is used in.
 * {$partial.raw.identifier} outputs the code as it is, without processing it as Smarty (for JavaScript/CSS with braces).
 */
class PartialCollection implements ArrayAccess {

    public const RAW = 'raw';

    private TemplateService $templateService;
    private Closure $render;
    private array $rendering = array();

    public function __construct(TemplateService $templateService, Closure $render) {
        $this->templateService = $templateService;
        $this->render = $render;
    }

    public function offsetExists(mixed $offset): bool {
        return $offset === self::RAW || $this->findPartial($offset) !== null;
    }

    public function offsetGet(mixed $offset): mixed {
        $identifier = (string)$offset;
        if ($identifier === self::RAW) {
            return new RawPartialCollection($this->templateService);
        }
        $partial = $this->findPartial($identifier);
        if ($partial === null || isset($this->rendering[$identifier])) {
            return '';
        }
        // A partial that (indirectly) uses itself would never finish rendering
        $this->rendering[$identifier] = true;
        try {
            return ($this->render)($partial->getCode());
        } finally {
            unset($this->rendering[$identifier]);
        }
    }

    public function offsetSet(mixed $offset, mixed $value): void {}

    public function offsetUnset(mixed $offset): void {}

    private function findPartial(mixed $identifier): ?Partial {
        return RawPartialCollection::find($this->templateService, (string)$identifier);
    }

}
