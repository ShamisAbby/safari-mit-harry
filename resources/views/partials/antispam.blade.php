{{-- Spam protection: honeypot + render timestamp (checked by App\Http\Middleware\BlockSpam) --}}
<div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
    <label for="website_{{ $antispamId = uniqid() }}">Website (bitte leer lassen)</label>
    <input type="text" name="website" id="website_{{ $antispamId }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
