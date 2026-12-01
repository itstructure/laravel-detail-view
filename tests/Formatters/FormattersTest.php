<?php

namespace Itstructure\DetailView\Tests\Formatters;

use Itstructure\DetailView\Formatters\{HtmlFormatter, ImageFormatter, TextFormatter, UrlFormatter};
use Itstructure\DetailView\Tests\TestCase;

/**
 * @package Itstructure\DetailView\Tests\Formatters
 */
class FormattersTest extends TestCase
{
    public function test_text_strips_tags_and_escapes(): void
    {
        $formatter = new TextFormatter();

        $this->assertSame('Tom &amp; Jerry bold', $formatter->format('Tom & Jerry <b>bold</b>'));
        // An already escaped entity is not escaped twice
        $this->assertSame('Tom &amp; Jerry', $formatter->format('Tom &amp; Jerry'));
        $this->assertSame('5 &gt; 3', $formatter->format('5 > 3'));
        $this->assertSame('', $formatter->format(null));
        $this->assertSame('10', $formatter->format(10));
    }

    public function test_text_with_allowable_tags(): void
    {
        $formatter = new TextFormatter(['allowableTags' => '<b>']);

        $this->assertSame('<b>bold</b> text', $formatter->format('<b>bold</b> <i>text</i>'));
    }

    public function test_url(): void
    {
        $this->assertSame('<a href="https://example.com"  >https://example.com</a>', (new UrlFormatter())->format('https://example.com'));
    }

    public function test_url_with_title_and_attributes(): void
    {
        $formatter = new UrlFormatter(['title' => 'Open', 'htmlAttributes' => ['target' => '_blank']]);

        $this->assertSame('<a href="https://example.com"  target="_blank" >Open</a>', $formatter->format('https://example.com'));
    }

    public function test_url_is_escaped(): void
    {
        $html = (new UrlFormatter())->format('https://example.com/?a=1&b="><script>');

        $this->assertHtmlNotContains('"><script>', $html);
        $this->assertHtmlContains('href="https://example.com/?a=1&amp;b=&quot;&gt;&lt;script&gt;"', $html);
    }

    public function test_image(): void
    {
        $formatter = new ImageFormatter(['htmlAttributes' => ['width' => 100]]);

        $this->assertSame('<img src="/a.png"  width="100" />', $formatter->format('/a.png'));
        $this->assertHtmlContains('src="/a.png&quot; onerror=&quot;alert(1)"', $formatter->format('/a.png" onerror="alert(1)'));
    }

    public function test_html_is_not_changed(): void
    {
        $this->assertSame('<b>bold</b>', (new HtmlFormatter())->format('<b>bold</b>'));
    }

    public function test_formatters_in_detail(): void
    {
        $item = $this->createItem(['description' => '<b>Fresh</b> & tasty']);

        $html = detail_view([
            'model' => $item,
            'rowFields' => [
                ['attribute' => 'description'],
                ['label' => 'Html', 'attribute' => 'description', 'format' => 'html'],
                [
                    'label' => 'Link',
                    'value' => function () {
                        return 'https://example.com';
                    },
                    'format' => ['class' => UrlFormatter::class, 'title' => 'Open', 'htmlAttributes' => ['target' => '_blank']],
                ],
            ],
        ]);

        $this->assertHtmlContains('<td>Fresh &amp; tasty</td>', $html);
        $this->assertHtmlContains('<td><b>Fresh</b> & tasty</td>', $html);
        $this->assertHtmlContains('<td><a href="https://example.com"  target="_blank" >Open</a></td>', $html);
    }
}
