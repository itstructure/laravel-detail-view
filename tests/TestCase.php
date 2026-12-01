<?php

namespace Itstructure\DetailView\Tests;

use Illuminate\Database\Schema\Blueprint;
use Itstructure\DetailView\DetailViewServiceProvider;
use Itstructure\DetailView\Tests\Models\Item;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

/**
 * Base test case.
 *
 * The package supports PHP 7.1+ and Laravel 5.5+, so the tests must run there too:
 * no syntax newer than PHP 7.1 and only PHPUnit assertions that exist in PHPUnit 6.5 ... 12.
 *
 * @package Itstructure\DetailView\Tests
 */
abstract class TestCase extends OrchestraTestCase
{
    /**
     * @param \Illuminate\Foundation\Application $app
     * @return array
     */
    protected function getPackageProviders($app)
    {
        return [DetailViewServiceProvider::class];
    }

    /**
     * @param \Illuminate\Foundation\Application $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('database.default', 'detailview');
        $app['config']->set('database.connections.detailview', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    /**
     * Create the "items" table and one item.
     * @param array $attributes
     * @return Item
     */
    protected function createItem(array $attributes = []): Item
    {
        $this->app['db']->connection()->getSchemaBuilder()->create('items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('price')->nullable();
            $table->string('description')->nullable();
        });

        $item = new Item();
        $item->forceFill(array_merge(['name' => 'Apple', 'price' => 10, 'description' => null], $attributes))->save();

        return $item;
    }

    /**
     * assertStringContainsString() does not exist in PHPUnit 6.5 / 7.0.
     * @param string $needle
     * @param string $haystack
     * @return void
     */
    protected function assertHtmlContains(string $needle, string $haystack): void
    {
        $this->assertTrue(strpos($haystack, $needle) !== false, 'Failed asserting that the HTML contains: ' . $needle . "\nHTML: " . $haystack);
    }

    /**
     * @param string $needle
     * @param string $haystack
     * @return void
     */
    protected function assertHtmlNotContains(string $needle, string $haystack): void
    {
        $this->assertTrue(strpos($haystack, $needle) === false, 'Failed asserting that the HTML does not contain: ' . $needle . "\nHTML: " . $haystack);
    }

    /**
     * The HTML without line breaks and indents, to check it simply.
     * A tag without attributes "<tr >" becomes "<tr>".
     * @param string $html
     * @return string
     */
    protected function compact(string $html): string
    {
        $html = preg_replace('/>\s+</', '><', trim($html));

        return preg_replace('/<(\w+)\s+>/', '<$1>', $html);
    }
}
