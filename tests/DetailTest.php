<?php

namespace Itstructure\DetailView\Tests;

use Exception;
use Itstructure\DetailView\Detail;
use Itstructure\DetailView\Tests\Rows\UppercaseRow;

/**
 * @package Itstructure\DetailView\Tests
 */
class DetailTest extends TestCase
{
    public function test_string_rows(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view(['model' => $item, 'rowFields' => ['name', 'price', 'title']]));

        $this->assertHtmlContains('<tr><td>Name</td><td>Apple</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>Price</td><td>10</td></tr>', $html);
        // An accessor
        $this->assertHtmlContains('<tr><td>Title</td><td>APPLE</td></tr>', $html);
    }

    public function test_null_value_is_empty(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view(['model' => $item, 'rowFields' => ['description']]));

        $this->assertHtmlContains('<tr><td>Description</td><td></td></tr>', $html);
    }

    public function test_title_and_head(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view(['model' => $item, 'title' => 'Item <i>card</i>', 'rowFields' => ['name']]));

        // The title is set by a developer, so it can contain html
        $this->assertHtmlContains('<h2>Item <i>card</i></h2>', $html);
        $this->assertHtmlContains('<thead><tr><th>Title</th><th>Value</th></tr></thead>', $html);
    }

    public function test_no_title_and_no_head(): void
    {
        $item = $this->createItem();

        $html = detail_view(['model' => $item, 'showHead' => false, 'rowFields' => ['name']]);

        $this->assertHtmlNotContains('<h2', $html);
        $this->assertHtmlNotContains('<thead', $html);
    }

    public function test_column_heads_config(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view([
            'model' => $item,
            'captionColumnConfig' => ['label' => 'Field', 'htmlAttributes' => ['width' => '30%']],
            'valueColumnConfig' => ['label' => 'Data', 'htmlAttributes' => ['class' => ['text-end']]],
            'rowFields' => ['name'],
        ]));

        $this->assertHtmlContains('<th  width="30%">Field</th>', $html);
        $this->assertHtmlContains('<th  class="text-end">Data</th>', $html);
    }

    public function test_table_and_row_html_attributes(): void
    {
        $item = $this->createItem();

        $html = detail_view([
            'model' => $item,
            'htmlAttributes' => ['class' => ['table', 'table-bordered'], 'data' => ['id' => 'card']],
            'rowFields' => [
                ['attribute' => 'name', 'htmlAttributes' => ['class' => ['fw-bold']]],
            ],
        ]);

        $this->assertHtmlContains('<table  class="table table-bordered" data-id="card">', $html);
        $this->assertHtmlContains('<tr  class="fw-bold">', $html);
    }

    public function test_row_label_and_callback_value(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view([
            'model' => $item,
            'rowFields' => [
                ['label' => 'Product name', 'attribute' => 'name'],
                [
                    'label' => 'Price with tax',
                    'value' => function ($model) {
                        return $model->price * 2;
                    },
                ],
            ],
        ]));

        $this->assertHtmlContains('<tr><td>Product name</td><td>Apple</td></tr>', $html);
        $this->assertHtmlContains('<tr><td>Price with tax</td><td>20</td></tr>', $html);
    }

    public function test_label_is_escaped(): void
    {
        $item = $this->createItem();

        $html = detail_view(['model' => $item, 'rowFields' => [['label' => '<b>Name</b>', 'attribute' => 'name']]]);

        $this->assertHtmlContains('&lt;b&gt;Name&lt;/b&gt;', $html);
    }

    /**
     * A callback row without a label and an attribute gave a deprecation ucfirst(null) on PHP 8.1+.
     */
    public function test_callback_row_without_label_and_attribute(): void
    {
        $item = $this->createItem();

        $errors = [];
        set_error_handler(function ($number, $message) use (&$errors) {
            $errors[] = $message;
            return true;
        });
        try {
            $html = $this->compact(detail_view([
                'model' => $item,
                'rowFields' => [
                    [
                        'value' => function ($model) {
                            return 'Fresh';
                        },
                    ],
                ],
            ]));
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $errors);
        $this->assertHtmlContains('<tr><td></td><td>Fresh</td></tr>', $html);
    }

    public function test_second_render_does_not_duplicate_rows(): void
    {
        $item = $this->createItem();
        $detail = new Detail(['model' => $item, 'rowFields' => ['name', 'price']]);

        $first = $detail->render();
        $second = $detail->render();

        $this->assertSame($first, $second);
        $this->assertSame(2, substr_count($second, '<td>Name</td>') + substr_count($second, '<td>Price</td>'));
    }

    public function test_custom_row_class(): void
    {
        $item = $this->createItem();

        $html = $this->compact(detail_view([
            'model' => $item,
            'rowFields' => [
                ['class' => UppercaseRow::class, 'attribute' => 'name'],
            ],
        ]));

        $this->assertHtmlContains('<tr><td>Name</td><td>APPLE</td></tr>', $html);
    }

    public function test_formatter_array_without_existing_class(): void
    {
        $item = $this->createItem();

        try {
            detail_view(['model' => $item, 'rowFields' => [['attribute' => 'name', 'format' => ['class' => 'Not\Existing\Formatter']]]]);
            $this->fail('An exception was expected');
        } catch (Exception $e) {
            $this->assertHtmlContains('Incorrect formatter', $e->getMessage());
        }
    }

    public function test_empty_model(): void
    {
        try {
            detail_view(['model' => null, 'rowFields' => ['name']]);
            $this->fail('An exception was expected');
        } catch (Exception $e) {
            $this->assertHtmlContains('must be an Eloquent model, an array or an object', $e->getMessage());
        }
    }
}
