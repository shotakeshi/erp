@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<span class="brand-name">{{ $slot }}</span>
<span class="brand-tagline">{{ __('mail.layout.tagline', ['app' => config('app.name')]) }}</span>
</a>
</td>
</tr>
