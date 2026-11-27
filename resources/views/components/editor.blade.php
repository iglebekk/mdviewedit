@once('mdviewedit-style')
    <link rel="stylesheet" href="{{ asset('vendor/mdviewedit/app.css') }}">
@endonce
@once('mdviewedit-script')
    <script type="module" src="{{ asset('vendor/mdviewedit/app.js') }}"></script>
@endonce

<div {{ $attributes->class('mdv-editor') }} data-mdviewedit data-unsupported="{{ __('mdviewedit::editor.unsupported') }}"
    data-link-prompt="{{ __('mdviewedit::editor.link_prompt') }}"
    data-markdown-label="{{ __('mdviewedit::editor.markdown') }}"
    data-wysiwyg-label="{{ __('mdviewedit::editor.wysiwyg') }}"
    data-switch-to-markdown="{{ __('mdviewedit::editor.switch_to_markdown') }}"
    data-switch-to-wysiwyg="{{ __('mdviewedit::editor.switch_to_wysiwyg') }}">
    <div class="mdv-toolbar" data-mdv-toolbar role="toolbar" aria-label="{{ __('mdviewedit::editor.toolbar') }}" hidden>
        <div class="mdv-tools" data-mdv-tools>
            <button type="button" data-mdv-command="heading" data-mdv-level="1" aria-label="{{ __('mdviewedit::editor.heading_1') }}">H1</button>
            <button type="button" data-mdv-command="heading" data-mdv-level="2" aria-label="{{ __('mdviewedit::editor.heading_2') }}">H2</button>
            <button type="button" data-mdv-command="heading" data-mdv-level="3" aria-label="{{ __('mdviewedit::editor.heading_3') }}">H3</button>
            <button type="button" data-mdv-command="bold" aria-label="{{ __('mdviewedit::editor.bold') }}"><strong>B</strong></button>
            <button type="button" data-mdv-command="italic" aria-label="{{ __('mdviewedit::editor.italic') }}"><em>I</em></button>
            <button type="button" data-mdv-command="bulletList" aria-label="{{ __('mdviewedit::editor.bullet_list') }}">•</button>
            <button type="button" data-mdv-command="orderedList" aria-label="{{ __('mdviewedit::editor.ordered_list') }}">1.</button>
            <button type="button" data-mdv-command="blockquote" aria-label="{{ __('mdviewedit::editor.blockquote') }}">“</button>
            <button type="button" data-mdv-command="codeBlock" aria-label="{{ __('mdviewedit::editor.code_block') }}">{ }</button>
            <button type="button" data-mdv-command="link" aria-label="{{ __('mdviewedit::editor.link') }}">@</button>
        </div>
        <button type="button" class="mdv-mode" data-mdv-mode aria-label="{{ __('mdviewedit::editor.switch_to_markdown') }}">{{ __('mdviewedit::editor.markdown') }}</button>
    </div>
    <div class="mdv-rich mdv-viewer" data-mdv-rich role="textbox" aria-multiline="true" hidden
        aria-label="{{ __('mdviewedit::editor.rich_label') }}"></div>
    <textarea class="mdv-source" data-mdv-source name="{{ $name }}" id="{{ $resolvedId }}" rows="{{ $rows }}"
        placeholder="{{ $placeholder }}" @required($required) aria-label="{{ __('mdviewedit::editor.markdown_label') }}">{{ $resolvedValue }}</textarea>
    <p class="mdv-warning" data-mdv-warning role="status" hidden></p>
</div>
