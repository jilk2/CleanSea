<tr>
<td class="footer">
<table class="footer-inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="footer-cell">
<p class="footer-links">
<a href="{{ route('home') }}" target="_blank" rel="noopener">About us</a>
&nbsp;&nbsp;·&nbsp;&nbsp;
<a href="{{ route('updates.index') }}" target="_blank" rel="noopener">Updates</a>
&nbsp;&nbsp;·&nbsp;&nbsp;
<a href="{{ route('faq') }}" target="_blank" rel="noopener">Support</a>
</p>
</td>
</tr>
</table>
</td>
</tr>
<tr>
<td class="footer-bar">
<table class="footer-inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="footer-bar-cell" align="center">
{{ Illuminate\Mail\Markdown::parse($slot) }}
</td>
</tr>
</table>
</td>
</tr>
