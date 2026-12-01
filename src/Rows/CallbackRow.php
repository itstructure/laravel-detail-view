<?php

namespace Itstructure\DetailView\Rows;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CallbackRow.
 * @package Itstructure\DetailView\Rows
 */
class CallbackRow extends BaseRow
{
    /**
     * @param Model $model
     * @return mixed
     */
    public function getValue(Model $model)
    {
        return call_user_func($this->value, $model) ?? '';
    }

    /**
     * The callback gets the same array or object, which is set in the "model" option.
     * @param array|object $data
     * @return mixed
     */
    protected function getDataValue($data)
    {
        return call_user_func($this->value, $data) ?? '';
    }
}
