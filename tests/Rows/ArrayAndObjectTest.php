<?php

namespace Itstructure\DetailView\Tests\Rows;

use Exception;
use Itstructure\DetailView\Tests\TestCase;

/**
 * The "model" option can be an array or an object, not only an Eloquent model.
 *
 * @package Itstructure\DetailView\Tests\Rows
 */
class ArrayAndObjectTest extends TestCase
{
    public function test_array(): void
    {
        $html = $this->compact(detail_view([
            'model' => ['name' => 'Apple', 'price' => 10, 'address' => ['city' => 'Minsk'], 'empty' => null],
            'rowFields' => [
                'name',
                'price',
                ['label' => 'City', 'attribute' => 'address.city'],
                'empty',
                'missing',
            ],
        ]));

        $this->assertHtmlContains('<tr><td>Name</td><td>Apple</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>Price</td><td>10</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>City</td><td>Minsk</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>Empty</td><td></td></tr>', $html);
        $this->assertHtmlContains('<tr><td>Missing</td><td></td></tr>', $html);
    }

    public function test_object(): void
    {
        $data = new \stdClass();
        $data->name = 'Apple';
        $data->address = new \stdClass();
        $data->address->city = 'Minsk';

        $html = $this->compact(detail_view([
            'model' => $data,
            'rowFields' => ['name', ['label' => 'City', 'attribute' => 'address.city']],
        ]));

        $this->assertHtmlContains('<tr><td>Name</td><td>Apple</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>City</td><td>Minsk</td></tr>', $html);
    }

    public function test_callback_gets_the_same_array(): void
    {
        $html = $this->compact(detail_view([
            'model' => ['first' => 'John', 'last' => 'Smith'],
            'rowFields' => [
                [
                    'label' => 'Full name',
                    'value' => function ($data) {
                        return $data['first'] . ' ' . $data['last'];
                    },
                ],
            ],
        ]));

        $this->assertHtmlContains('<tr><td>Full name</td><td>John Smith</td></tr>', $html);
    }

    public function test_array_values_are_escaped(): void
    {
        $html = detail_view(['model' => ['name' => 'Tom & Jerry <script>alert(1)</script>'], 'rowFields' => ['name']]);

        $this->assertHtmlContains('<td>Tom &amp; Jerry alert(1)</td>', $html);
        $this->assertHtmlNotContains('<script>', $html);
    }

    public function test_formatters_with_array(): void
    {
        $html = detail_view([
            'model' => ['site' => 'https://example.com', 'logo' => '/logo.png'],
            'rowFields' => [
                ['attribute' => 'site', 'format' => 'url'],
                ['attribute' => 'logo', 'format' => 'image'],
            ],
        ]);

        $this->assertHtmlContains('<a href="https://example.com"  >https://example.com</a>', $html);
        $this->assertHtmlContains('<img src="/logo.png"  />', $html);
    }

    /**
     * An old custom row class supports only models: a clear error for an array.
     */
    public function test_custom_row_class_with_array(): void
    {
        try {
            detail_view(['model' => ['name' => 'Apple'], 'rowFields' => [['class' => UppercaseRow::class, 'attribute' => 'name']]]);
            $this->fail('An exception was expected');
        } catch (Exception $e) {
            $this->assertHtmlContains('supports only Eloquent models', $e->getMessage());
        }
    }
}
