<?php

namespace Pageflow\Core\modules\templates\dao;

use Pageflow\Core\modules\templates\model\Partial;

interface PartialDao {
    public function getPartials(): array;

    public function getPartial(int $id): ?Partial;

    public function getPartialByIdentifier(string $identifier): ?Partial;

    public function storePartial(Partial $partial): void;

    public function updatePartial(Partial $partial): void;

    public function deletePartial(Partial $partial): void;
}
