<?php

namespace Itstructure\DetailView\Formatters;

use Itstructure\DetailView\Helpers\HtmlHelper;

/**
 * Class ImageFormatter.
 * @package Itstructure\DetailView\Formatters
 */
class ImageFormatter extends BaseFormatter
{
    /**
     * Format value as image.
     * @param $value
     * @return mixed|string
     */
    public function format($value)
    {
        return '<img src="' . HtmlHelper::encode((string)$value, $this->charset) . '" ' . $this->buildHtmlAttributes() . ' />';
    }
}
