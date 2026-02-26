<div class="pl-lg-4">
    <form id="company-form" method="post" action="{{ route('admin.companies.update', $company) }}" autocomplete="off"
        enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-md-12">
                <input type="hidden" id="rid" value="{{ $company->id }}" />
                @if ($company->cancel_reason)
                    <div class="alert alert-danger" role="alert">
                        Motivo de cancelamento: {{ $company->cancel_reason }} 
                    </div>
                @endif
                @include('partials.fields', [
                    'fields' => [
                        [
                            'ftype' => 'input',
                            'name' => 'Nome da empresa',
                            'id' => 'name',
                            'placeholder' => 'Nome da empresa',
                            'required' => true,
                            'value' => $company->name,
                        ],
                      
                        [
                            'ftype' => 'textarea',
                            'name' => 'Prompt da empresa (WhatsApp)',
                            'id' => 'ai_prompt',
                            'placeholder' => 'Prompt da empresa',
                            'required' => true,
                            'rows' => 30,
                            'value' => $company->ai_prompt,
                        ],
                        [
                            'ftype' => 'textarea',
                            'name' => 'Prompt da empresa (Instagram)',
                            'id' => 'ai_prompt_instagram',
                            'placeholder' => 'Prompt da empresa (Instagram)',
                            'required' => true,
                            'rows' => 30,
                            'value' => $company->ai_prompt_instagram,
                        ],
                    ],
                ])
                        <label for="personality_id">Personalidade</label>
                        <select class="form-control form-control-alternative{{ $errors->has('personality_id') ? ' is-invalid' : '' }}" name="personality_id" id="personality_id" >
                            <option value="">Selecione</option>
                            @foreach ($personalities as $personality)
                            <option value="{{ $personality->id }}" {{ $company->personality_id == $personality->id ? 'selected' : '' }}>
                                {{ $personality->name }}
                            </option>
                            @endforeach
                        </select>
                        <span class="text-danger">
                            <strong>Importante: não mexer nos campos que forem parecidos com __CAMPO__!</strong>
                        </span>

                @if (auth()->user()->hasRole('admin'))
                    <br />
                    <div class="form-group">
                        <label class="form-control-label" for="item_price">{{ __('Is Featured') }}</label>
                        <br>
                        <label class="custom-toggle">
                            <input type="checkbox" name="is_featured" <?php if ($company->is_featured == 1) {
                                echo 'checked';
                            } ?>>
                            <span class="custom-toggle-slider {{ $company->is_featured == 1 ? 'custom-toggle-slider-success' : 'custom-toggle-slider-danger' }} rounded-circle"></span>
                        </label>
                    </div>
                    <br />
                @endif

                <br />
                <div class="row">
                    <?php
                    $images = [];
                    if (config('settings.show_company_logo')) {
                        $images = [['name' => 'company_logo', 'label' => __('Company Image'), 'value' => $company->logom, 'style' => 'width: 295px; height: 200px;', 'help' => 'JPEG 590 x 400 recomended'], ['name' => 'company_cover', 'label' => __('Company Cover Image'), 'value' => $company->coverm, 'style' => 'width: 200px; height: 100px;', 'help' => 'JPEG 2000 x 1000 recomended']];
                    }
                    ?>
                    @foreach ($images as $image)
                        <div class="col-md-6">
                            @include('partials.images', $image)
                        </div>
                    @endforeach

                </div>



            </div>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-success mt-4">{{ __('Save') }}</button>
        </div>
    </form>
</div>
