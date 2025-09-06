<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://drive.google.com/uc?id=1jIJM-EMPh3-G3H_7rqDcS975j9O6zEQ-" style="width: 200% ;height: 275%;" class="logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
