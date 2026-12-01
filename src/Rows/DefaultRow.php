<?php

namespace Itstructure\DetailView\Rows;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DefaultRow
 * @package Itstructure\DetailView\Rows
 */
class DefaultRow extends BaseRow
{
    /**
     * @param Model $model
     * @return mixed
     */
    public function getValue(Model $model)
    {
        return $model->{$this->attribute} ?? '';
    }

    /**
     * Value of an array key or an object property. A dot notation can be used: "address.city".
     * @param array|object $data
     * @return mixed
     */
    protected function getDataValue($data)
    {
        return data_get($data, $this->attribute) ?? '';
    }
}
