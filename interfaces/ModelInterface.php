<?php

declare(strict_types=1);

namespace app\interfaces;

interface ModelInterface
{
    public function getId();
    public function getPrimaryKey($asArray = false);
    public function save($runValidation = true, $attributeNames = null);
    public function delete();
}
