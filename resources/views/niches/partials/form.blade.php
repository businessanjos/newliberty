<div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="name">{{ __('Nome do Nicho') }}</label>
    <input type="text" name="name" id="name"
        class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
        placeholder="{{ __('Nome do nicho aqui...') }}" value="{{ $niche->name ?? '' }}" required autofocus>
    @if ($errors->has('name'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('name') }}</strong>
        </span>
    @endif
</div>

<div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="name">{{ __('Instruções da IA') }}</label>
    <textarea class="form-control form-control-alternative{{ $errors->has('prompt') ? ' is-invalid' : '' }}"
        name="prompt" id="prompt" cols="30" rows="10" required placeholder="{{ __('As instruções da IA aqui...') }}..."
        class="form-control form-control-alternative">{{ $niche->prompt ?? $prompt }}</textarea>
    @if ($errors->has('name'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('name') }}</strong>
        </span>
    @else
        <span class="text-danger">
            <strong>Importante: não mexer nos campos que forem parecidos com __CAMPO__!</strong>
        </span>
    @endif
</div>

<div class="form-group{{ $errors->has('personalities') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="personalities">{{ __('Personalidades') }}</label>
    <select class="form-control js-example-basic-multiple form-control-alternative{{ $errors->has('openai_model_id') ? ' is-invalid' : '' }}" name="personalities[]" id="personalities" multiple>
        @foreach ($personalities as $personality)
        <option value="{{ $personality->id }}"
            {{ in_array($personality->id, $selectedPersonalities ?? []) ? 'selected' : '' }}>
            {{ $personality->name }}
        </option>
        @endforeach
    </select>
    @if ($errors->has('personalities'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('personalities') }}</strong>
        </span>
    @endif
</div>

<div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="name">Instruções da IA na mensagem de Follow Up</label>
    <textarea class="form-control form-control-alternative{{ $errors->has('prompt_follow_up') ? ' is-invalid' : '' }}"
        name="prompt_follow_up" id="prompt_follow_up" cols="30" rows="10" required placeholder="{{ __('As instruções da IA aqui...') }}..."
        class="form-control form-control-alternative">{{ $niche->prompt_follow_up ?? $prompt_follow_up }}</textarea>
    @if ($errors->has('name'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('name') }}</strong>
        </span>
    @else
        <span class="text-danger">
            <strong>Importante: não mexer nos campos que forem parecidos com __CAMPO__!</strong>
        </span>
    @endif
</div>
@push('scripts')

    <script>
        $(document).ready(function() {
            $('#personalities').select2({
                placeholder: "Selecione uma ou mais opções"
            });
        });
    </script>
    
@endpush
