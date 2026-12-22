@props(['dark' => false, 'onAcid' => false])
{{--
    Temporary CataLIMS wordmark for landing prototypes: text, an accent dot, and a rounded acid underline.
    Styles are inline so it renders without rebuilding Tailwind. Requires the "Sora" Google Font
    (loaded in the page head); falls back to Space Grotesk.
    `dark`   : white text for dark backgrounds.
    `onAcid` : for acid (lime) backgrounds, where the acid underline would disappear; it becomes midnight.
--}}
@php
    $text = $dark ? '#FFFFFF' : '#01047B';
    $dot = $dark ? '#DEF434' : '#0F7FC4';
    $underline = $onAcid ? '#01047B' : '#DEF434';
@endphp
<span {{ $attributes->merge(['class' => 'relative inline-flex items-baseline']) }}
      style="padding-bottom: 9px; font-family: 'Sora', 'Space Grotesk', system-ui, sans-serif; font-size: 27px; font-weight: 700; letter-spacing: -.04em; line-height: 1; color: {{ $text }};">
    CataLIMS<span aria-hidden="true" style="display: inline-block; width: 8px; height: 8px; margin-left: 3px; border-radius: 50%; background: {{ $dot }};"></span>
    <span aria-hidden="true" style="position: absolute; left: 1px; right: 11px; bottom: 0; height: 5px; border-radius: 999px; background: {{ $underline }};"></span>
</span>
