<?php

namespace Itstructure\DetailView\Tests\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @package Itstructure\DetailView\Tests\Models
 */
class Item extends Model
{
    protected $table = 'items';

    public $timestamps = false;

    /**
     * An accessor: must be shown like a usual attribute.
     * @return string
     */
    public function getTitleAttribute()
    {
        return strtoupper($this->name);
    }
}
