@once('mdviewedit-style')
    <link rel="stylesheet" href="{{ asset('vendor/mdviewedit/app.css') }}">
@endonce

<div {{ $attributes->class('mdv-viewer') }}>{!! $html !!}</div>
