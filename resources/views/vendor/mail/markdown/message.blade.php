{{-- resources/views/vendor/mail/markdown/message.blade.php --}}
@component('mail::layout')
    {{ $header ?? '' }}

    {{ $slot }}

    {{ $footer ?? '' }}
@endcomponent
