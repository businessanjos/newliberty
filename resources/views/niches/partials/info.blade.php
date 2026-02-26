<div class="pl-lg-4">
    <form id="company-form" method="post" action="{{ route('admin.companies.update', $company) }}" autocomplete="off"
        enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <div class="col-md-12">
                <input type="hidden" id="rid" value="{{ $company->id }}" />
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
                            'ftype' => 'input',
                            'name' => 'Descrição da empresa',
                            'id' => 'description',
                            'placeholder' => 'Descrição da empresa',
                            'required' => true,
                            'value' => $company->description,
                        ],
                        [
                            'ftype' => 'input',
                            'name' => 'Endereço da empresa',
                            'id' => 'address',
                            'placeholder' => 'Endereço da empresa',
                            'required' => true,
                            'value' => $company->address,
                        ],
                        [
                            'ftype' => 'input',
                            'name' => 'Telefone da empresa',
                            'id' => 'phone',
                            'placeholder' => 'Telefone da empresa',
                            'required' => true,
                            'value' => $company->phone,
                        ],
                        [
                            'ftype' => 'select',
                            'name' => 'Nicho da empresa',
                            'id' => 'niche',
                            'placeholder' => 'Nicho da empresa',
                            'required' => true,
                            'data' => [],
                            'value' => $company->niche_id,
                        ],
                    ],
                ])

                @if (auth()->user()->hasRole('admin'))
                    <br />
                    <div class="form-group">
                        <label class="form-control-label" for="item_price">{{ __('Is Featured') }}</label>
                        <br>
                        <label class="custom-toggle">
                            <input type="checkbox" name="is_featured" <?php if ($company->is_featured == 1) {
                                echo 'checked';
                            } ?>>
                            <span class="custom-toggle-slider rounded-circle"></span>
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
