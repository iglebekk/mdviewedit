<?php

namespace Iglebekk\Mdviewedit\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Util\HtmlFilter;
use Spatie\LaravelMarkdown\MarkdownRenderer;

class Viewer extends Component
{
    public string $html;

    public function __construct(?string $markdown = null)
    {
        $this->html = trim((string) $markdown) === '' ? '' : (new MarkdownRenderer(
            commonmarkOptions: [
                'html_input' => HtmlFilter::STRIP,
                'allow_unsafe_links' => false,
            ],
            highlightCode: false,
            cacheStoreName: false,
            renderAnchors: false,
            extensions: [new GithubFlavoredMarkdownExtension],
        ))
            ->toHtml($markdown);
    }

    public function render(): View
    {
        return view('mdviewedit::components.viewer');
    }
}
