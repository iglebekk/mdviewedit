# Mdviewedit

Two Blade components for displaying Markdown and editing it in WYSIWYG or raw Markdown mode. The editor submits Markdown as a normal form field.

## Install

```bash
composer require iglebekk/mdviewedit
php artisan vendor:publish --tag=mdviewedit-assets --no-interaction
```

Publish assets again with `--force` after upgrading the package. The host application does not need npm or Tiptap.

## Use

```blade
<x-mdviewedit::viewer :markdown="$content" />
<x-mdviewedit::editor name="content" :value="$content" required />
```

Place the editor inside a form. The editor accepts `name`, `value`, `id`, `rows`, `placeholder`, and `required`. It starts in WYSIWYG mode for ordinary Markdown. Headings, bold, italic, lists, quotes, code blocks, and links are editable there. Markdown containing tables, images, raw HTML, horizontal rules, task lists, or strikethrough stays in raw mode to avoid losing those structures. Other unusual Markdown syntax may be normalized after a WYSIWYG edit; use raw mode for such documents.

The viewer strips raw HTML and unsafe links before rendering. It accepts a `markdown` prop. Translate button text by publishing the package translations with `php artisan vendor:publish --tag=mdviewedit-translations --no-interaction`.

## Develop

```bash
composer install --no-interaction
npm install
npm run build
composer test
```
