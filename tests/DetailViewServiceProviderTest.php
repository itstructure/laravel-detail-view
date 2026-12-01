<?php

namespace Itstructure\DetailView\Tests;

use Illuminate\Support\Facades\{Artisan, Blade, File};

/**
 * @package Itstructure\DetailView\Tests
 */
class DetailViewServiceProviderTest extends TestCase
{
    public function test_blade_directive_is_registered(): void
    {
        $this->assertSame('<?php echo detail_view($config); ?>', Blade::compileString('@detailView($config)'));
    }

    public function test_translations_are_loaded(): void
    {
        $this->assertSame('Title', trans('detail_view::detail.title'));
        $this->assertSame('Value', trans('detail_view::detail.value'));
    }

    public function test_publish_views(): void
    {
        $directory = resource_path('views/vendor/detail_view');
        File::deleteDirectory($directory);

        try {
            Artisan::call('detail_view:publish', ['--only' => 'views']);
            $this->assertTrue(File::exists($directory . '/detail.blade.php'));
        } finally {
            File::deleteDirectory($directory);
        }
    }

    public function test_publish_with_wrong_part(): void
    {
        $directory = resource_path('views/vendor/detail_view');
        File::deleteDirectory($directory);

        Artisan::call('detail_view:publish', ['--only' => 'wrong']);

        $this->assertFalse(File::exists($directory));
    }
}
