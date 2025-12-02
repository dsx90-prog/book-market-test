<?php

namespace app\dto\base;

use app\interfaces\ModelInterface;

final class Save
{
    public function __construct(
        public bool $save,
        public ModelInterface $model
    ) {
    }
}