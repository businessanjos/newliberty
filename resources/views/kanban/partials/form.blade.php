<div class="form-group{{ $errors->has('title') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="title">{{ __('Título do quadro') }}</label>
    <input type="text" name="title" id="title"
        class="form-control form-control-alternative{{ $errors->has('title') ? ' is-invalid' : '' }}"
        placeholder="{{ __('Título do quadro aqui...') }}" value="{{ $kanban->title ?? '' }}" required autofocus>
    @if ($errors->has('title'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('title') }}</strong>
        </span>
    @endif
</div>

<div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
    <label class="form-control-label" for="description">{{ __('Descrição do quadro') }}</label>
    <input type="text" name="description" id="description"
        class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}"
        placeholder="{{ __('Descrição do quadro aqui...') }}" value="{{ $kanban->description ?? '' }}" required autofocus>
    @if ($errors->has('description'))
        <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('description') }}</strong>
        </span>
    @endif
</div>

<input type="hidden" name="user_id" value="{{ $kanban->user_id ?? auth()->user()->id }}">