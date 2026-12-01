<?php

namespace Itstructure\DetailView\Tests\Rows;

use Illuminate\Database\Eloquent\Model;
use Itstructure\DetailView\Rows\BaseRow;

/**
 * A custom row, made as in old versions: only for Eloquent models.
 *
 * @package Itstructure\DetailView\Tests\Rows
 */
class UppercaseRow extends BaseRow
{
    /**
     * @param Model $model
     * @return mixed
     */
    public function getValue(Model $model)
    {
        return strtoupper($model->{$this->attribute});
    }
}
