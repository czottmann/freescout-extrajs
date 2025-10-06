<form class="form-horizontal margin-top" method="POST" action="">
    {{ csrf_field() }}

    <div class="form-group{{ $errors->has('settings.extrajs.custom_code') ? ' has-error' : '' }}">
        <label for="custom_code" class="col-sm-2 control-label">{{ __('Custom JavaScript Code') }}</label>

        <div class="col-sm-10">
            <textarea
                id="custom_code"
                class="form-control extrajs-textarea"
                name="settings[extrajs.custom_code]"
                rows="15"
                placeholder="console.log('Hello from Extra JS');"
            >{{ old('settings.extrajs.custom_code', $settings['extrajs.custom_code'] ?? '') }}</textarea>

            @if ($errors->has('settings.extrajs.custom_code'))
                <span class="help-block">
                    <strong>{{ $errors->first('settings.extrajs.custom_code') }}</strong>
                </span>
            @endif

            <p class="help-block">
                {{ __('Enter JavaScript code to be injected into all pages (except settings pages and modules list page). The code will be wrapped in a <script> tag.') }}
            </p>
        </div>
    </div>

    <div class="form-group margin-top margin-bottom">
        <div class="col-sm-10 col-sm-offset-2">
            <button type="submit" class="btn btn-primary">
                {{ __('Save') }}
            </button>
        </div>
    </div>
</form>

<style>
.extrajs-textarea {
    font-family: monospace;
    font-size: 1em;
    height: calc(80vh - 16em) !important;
}
</style>
