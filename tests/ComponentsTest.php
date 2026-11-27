<?php

use Iglebekk\Mdviewedit\MdvieweditServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;

it('renders markdown safely through the viewer', function () {
    $html = Blade::render('<x-mdviewedit::viewer :markdown="$markdown" />', [
        'markdown' => "# Title\n\n**Safe** [link](https://example.com)\n\n[bad](javascript:alert(1))\n\n<script>alert(1)</script>",
    ]);

    expect($html)
        ->toContain('<h1>Title</h1>')
        ->toContain('<strong>Safe</strong>')
        ->toContain('href="https://example.com"')
        ->not->toContain('href="javascript:')
        ->not->toContain('<script>alert(1)</script>');
});

it('renders markdown tables through the viewer', function () {
    $html = Blade::render('<x-mdviewedit::viewer :markdown="$markdown" />', [
        'markdown' => "A | B\n---|---\n1 | 2",
    ]);

    expect($html)
        ->toContain('<table>')
        ->toContain('<th>A</th>')
        ->toContain('<td>2</td>');
});

it('renders tables safely when the host already configures GFM', function () {
    config()->set('markdown.extensions', [GithubFlavoredMarkdownExtension::class]);
    config()->set('markdown.commonmark_options.html_input', 'allow');

    $html = Blade::render('<x-mdviewedit::viewer :markdown="$markdown" />', [
        'markdown' => "A | B\n---|---\n1 | 2\n\n<script>alert(1)</script>",
    ]);

    expect($html)
        ->toContain('<table>')
        ->not->toContain('<script>');
});

it('renders a markdown form field with its initial value and controls', function () {
    $html = Blade::render('<x-mdviewedit::editor name="content" :value="$value" required />', [
        'value' => "# Hello\n\n**World**",
    ]);

    expect($html)
        ->toContain('name="content"')
        ->toContain('id="content"')
        ->toContain('required')
        ->toContain('# Hello')
        ->toContain('**World**')
        ->toContain('data-mdv-mode')
        ->toContain('Switch to Markdown')
        ->toContain('vendor/mdviewedit/app.js');
});

it('escapes markdown source in the editor', function () {
    $html = Blade::render('<x-mdviewedit::editor name="notes" :value="$value" />', [
        'value' => '</textarea><script>alert(1)</script>',
    ]);

    expect($html)
        ->not->toContain('</textarea><script>')
        ->toContain('&lt;/textarea&gt;');
});

it('restores old input for nested form field names', function () {
    $session = session()->driver();
    request()->setLaravelSession($session);
    $session->flashInput(['note' => ['body' => 'Edited draft']]);

    $html = Blade::render('<x-mdviewedit::editor name="note[body]" value="Stored draft" />');

    expect($html)
        ->toContain('name="note[body]"')
        ->toContain('Edited draft')
        ->not->toContain('>Stored draft</textarea>');
});

it('publishes built editor assets', function () {
    $paths = ServiceProvider::pathsToPublish(MdvieweditServiceProvider::class, 'mdviewedit-assets');

    expect($paths)->toHaveCount(1)
        ->and(array_values($paths))->toContain(public_path('vendor/mdviewedit'))
        ->and(file_exists(__DIR__.'/../resources/dist/app.js'))->toBeTrue()
        ->and(file_exists(__DIR__.'/../resources/dist/app.css'))->toBeTrue();
});
