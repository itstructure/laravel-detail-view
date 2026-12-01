<?php

namespace Itstructure\DetailView\Rows;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Itstructure\DetailView\Formatters\{HtmlFormatter, ImageFormatter, TextFormatter, UrlFormatter};
use Itstructure\DetailView\Interfaces\Formatable;
use Itstructure\DetailView\Traits\{Configurable, Attributable};

/**
 * Class BaseRow
 * @package Itstructure\DetailView\Rows
 */
abstract class BaseRow
{
    use Configurable, Attributable;

    const
        FORMATTER_HTML = 'html',
        FORMATTER_IMAGE = 'image',
        FORMATTER_TEXT = 'text',
        FORMATTER_URL = 'url',

        FORMATTER_DEFINITIONS = [
            self::FORMATTER_HTML => HtmlFormatter::class,
            self::FORMATTER_IMAGE => ImageFormatter::class,
            self::FORMATTER_TEXT => TextFormatter::class,
            self::FORMATTER_URL => UrlFormatter::class,
        ];

    /**
     * @var string
     */
    protected $label;

    /**
     * @var string
     */
    protected $attribute;

    /**
     * @var mixed
     */
    protected $value;

    /**
     * @var string|Formatable
     */
    protected $format;

    /**
     * BaseRow constructor.
     * @param array $config
     */
    public function __construct(array $config)
    {
        $this->loadConfig($config);
        $this->buildFormatter();
    }

    /**
     * Value for an Eloquent model.
     * @param Model $model
     * @return mixed
     */
    abstract public function getValue(Model $model);

    /**
     * Render row attribute value.
     * @param Model|array|object $model
     * @return mixed
     */
    public function render($model)
    {
        return $this->formatTo($this->getRowValue($model));
    }

    /**
     * Value for an Eloquent model, an array or an object.
     * @param Model|array|object $model
     * @throws Exception
     * @return mixed
     */
    public function getRowValue($model)
    {
        if ($model instanceof Model) {
            return $this->getValue($model);
        }

        if (is_array($model) || is_object($model)) {
            return $this->getDataValue($model);
        }

        throw new Exception('The "model" option must be an Eloquent model, an array or an object.');
    }

    /**
     * Value for an array or an object (not an Eloquent model).
     * Override this method in a custom row class to show arrays and objects with it.
     * @param array|object $data
     * @throws Exception
     * @return mixed
     */
    protected function getDataValue($data)
    {
        throw new Exception('The row class ' . static::class . ' supports only Eloquent models.');
    }

    /**
     * Format value with formatter.
     * @param $value
     * @return mixed
     */
    public function formatTo($value)
    {
        return $this->format->format($value);
    }

    /**
     * Get title for detail head.
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label ?? ucfirst((string)$this->attribute);
    }

    /**
     * Get attribute.
     * @return string|null
     */
    public function getAttribute()
    {
        return $this->attribute;
    }

    /**
     * @param Formatable $formatter
     */
    protected function setFormatter(Formatable $formatter): void
    {
        $this->format = $formatter;
    }

    /**
     * @throws Exception
     * @return void
     */
    protected function buildFormatter(): void
    {
        if (is_null($this->format)) {
            $class = self::FORMATTER_DEFINITIONS[self::FORMATTER_TEXT];
            $this->format = new $class;

        } else if (is_string($this->format)) {
            $class = self::FORMATTER_DEFINITIONS[$this->format] ?? self::FORMATTER_DEFINITIONS[self::FORMATTER_TEXT];
            $this->format = new $class;

        } else if (is_array($this->format)) {
            if (!isset($this->format['class']) || !class_exists($this->format['class'])) {
                throw new Exception('Incorrect formatter: set an existing class in the "class" key of the "format" array.');
            }
            $this->setFormatter(new $this->format['class']($this->format));

        } else if (!is_object($this->format) || !($this->format instanceof Formatable)) {
            throw new Exception('Incorrect formatter.');
        }
    }
}
