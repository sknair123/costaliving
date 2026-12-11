@php
    $number = preg_replace('/\D/', '', (string) config('costa.whatsapp_number'));
    $href = $number ? 'https://wa.me/'.$number.'?text='.rawurlencode(config('costa.whatsapp_message')) : route('contact');
@endphp
<a href="{{ $href }}" @if($number) target="_blank" rel="noopener" @endif {{ $attributes }}>{{ $slot }}</a>
