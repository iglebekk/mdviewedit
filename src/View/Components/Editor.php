<?php

namespace Iglebekk\Mdviewedit\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Editor extends Component
{
    public string $resolvedId;

    public string $resolvedValue;

    public function __construct(
        public string $name,
        public ?string $value = null,
        public ?string $id = null,
        public int $rows = 8,
        public ?string $placeholder = null,
        public bool $required = false,
    ) {
        $this->resolvedId = $id ?? str_replace(['[', ']', '.'], ['_', '', '_'], $name);
        $this->resolvedValue = (string) old(str_replace(['[', ']'], ['.', ''], $name), $value ?? '');
    }

    public function render(): View
    {
        return view('mdviewedit::components.editor');
    }
}
