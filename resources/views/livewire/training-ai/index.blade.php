<div>
    <div class="accordion" id="aiTrainingAccordion">
        <div class="row">
            {{-- Mensagens de sucesso e erro --}}
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">
                        <strong>{{ session('success') }}</strong>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        <strong>{{ session('error') }}</strong>
                    </div>
                @endif
            </div>

            <div class="col-md-3 mb-4">
                <div class="card card-pipeline h-100 d-flex flex-column justify-content-between custom-card-flowbit-blue ai-card"
                    style="border-radius: 10px;  padding: 20px;">

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2" style="font-size: 20px; color: #a9b0ff;">
                            <i class="bi bi-robot"></i>
                        </div>
                        <div>
                            <small class="text-muted">Status</small><br>
                        </div>
                    </div>

                    <livewire:ia.assistant-status />

                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-pipeline card h-100 d-flex flex-column justify-content-between custom-card-flowbit-green campaign-card"
                    style="border-radius: 10px;  padding: 20px;">

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2" style="font-size: 20px; color: #44ff8a;">
                            <i class="ni ni-bullet-list-67"></i>
                        </div>
                        <div>
                            <small class="text-muted">Status</small><br>
                        </div>
                    </div>

                    <livewire:ia.campaign-status />

                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-pipeline card h-100 d-flex flex-column justify-content-between custom-card-flowbit-blue follow-up-card"
                    style="border-radius: 10px;  padding: 20px;">

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2" style="font-size: 20px; color: #4ac3ff;">
                            <i class="ni ni-time-alarm"></i>
                        </div>
                        <div>
                            <small class="text-muted">Status</small><br>
                        </div>
                    </div>
                    <livewire:ia.follow-up-active />
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-pipeline card h-100 d-flex flex-column justify-content-between custom-card-flowbit-green reminder-card"
                    style="border-radius: 10px;  padding: 20px;">

                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2 " style="font-size: 20px;">
                            <i class="ni ni-bell-55" style="color:#FA5D3E" /></i>
                        </div>
                        <div>
                            <small class="text-muted">Status</small><br>
                        </div>
                    </div>

                    <livewire:ia.reminder-status />

                </div>
            </div>
        </div>
        @foreach($items as $item)
        <div class="accordion-item">
            <h2 class="accordion-header mt-3" id="heading{{ $item['id'] }}">
                <button {{ $item['disabled'] ? 'disabled' : '' }}
                    class="custom-accordion-tag accordion-button collapsed bg-ryko-acordion w-100 d-flex
                    justify-content-between align-items-center text-{{ $item['color'] }}" style="height: 50px; border-radius: 10px; padding: 1%;"
                    type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $item['id'] }}"
                    aria-expanded="false" aria-controls="collapse{{ $item['id'] }}">
                    <span>{{ $item['id'] }}. {{ $item['title'] }}</span>
                </button>
            </h2>

            <div id="collapse{{ $item['id'] }}" class="accordion-collapse collapse accordion-ia-training"
                aria-labelledby="heading{{ $item['id'] }}" data-bs-parent="#aiTrainingAccordion">
                <div class="accordion-body">
                    @switch($item['id'])
                        @case(1)
                            <livewire:establishment.table />
                        @break

                        @case(2)
                            <form method="post" action="{{ route('ia.update', [$company->id]) }}" enctype="multipart/form-data"
                                autocomplete="off" class="card-body shadow-sm">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="mt-3 col-md-6 col-lg-6 col-sm-12 form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label required" for="name">Nome do
                                            assistente</label>
                                        <input type="text" name="name" id="name" value="{{ $company->ai_config['name'] ?? '' }}"
                                            class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                            placeholder="Nome do assistente..." value="" autofocus>
                                        @if ($errors->has('name'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="mt-3 col-md-6 col-lg-6 col-sm-12 form-group{{ $errors->has('methods') ? ' has-danger' : '' }}">
                                        <label class="form-control-label " for="methods">Métodos</label>
                                        <input type="text" name="methods" id="methods"
                                            value="{{ $company->ai_config['methods'] ?? '' }}"
                                            class="form-control form-control-alternative{{ $errors->has('methods') ? ' is-invalid' : '' }}"
                                            placeholder="Ex: Harmonização facial, botox, depilação a laser" autofocus>
                                        @if ($errors->has('methods'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('methods') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="col-md-12 form-group{{ $errors->has('price') ? ' has-danger' : '' }}">
                                        <label class="form-control-label " for="methods">Valor da consulta</label>
                                        <input type="text" name="price" id="price"
                                            value="{{ str_replace('.', ',', $company->ai_config['price'] ?? '') }}"
                                            class="form-control form-control-alternative{{ $errors->has('price') ? ' is-invalid' : '' }}"
                                            placeholder="Ex: R$ 100,00" autofocus>
                                        @if ($errors->has('price'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('price') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="col-md-12 form-group{{ $errors->has('treatment_price') ? ' has-danger' : '' }}">
                                        <label class="form-control-label " for="treatment_price">Valor do
                                            tratamento</label>
                                        <input type="text" name="treatment_price" id="treatment_price"
                                            value="{{ str_replace('.', ',', $company->ai_config['treatment_price'] ?? '') }}"
                                            class="form-control form-control-alternative{{ $errors->has('treatment_price') ? ' is-invalid' : '' }}"
                                            placeholder="Ex: R$ 100,00 à R$ 1200,00" autofocus>
                                        @if ($errors->has('treatment_price'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('treatment_price') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="col-md-6 col-lg-6 col-sm-12 form-group{{ $errors->has('doctor') ? ' has-danger' : '' }}">
                                        <label class="form-control-label " for="doctor"> {{ $company->niche->name == 'Automotivo' ? 'Vendedor(a)' : 'Doutor(a)' }} </label>
                                        <input type="text" name="doctor" id="doctor"
                                            value="{{ $company->ai_config['doctor'] ?? '' }}"
                                            class="form-control form-control-alternative{{ $errors->has('doctor') ? ' is-invalid' : '' }}"
                                            placeholder="Nome do doutor(a)" autofocus>
                                        @if ($errors->has('doctor'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('doctor') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <hr>

                                    <div class="col-md-6 col-lg-6 col-sm-12 form-group{{ $errors->has('company_name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label required" for="company_name">Nome da empresa</label>
                                        <input type="text" name="company_name" id="company_name" value="{{ $company->name ?? '' }}"
                                            class="form-control form-control-alternative{{ $errors->has('company_name') ? ' is-invalid' : '' }}"
                                            placeholder="Nome da empresa">
                                    </div>

                                    <div class="col-md-12 form-group{{ $errors->has('personality_id') ? ' has-danger' : '' }}">
                                        <label class="form-control-label required"
                                            for="personality_id">{{ __('Personalidades para o Nicho') }}</label>
                                        <select
                                            class="form-control form-control-alternative{{ $errors->has('personality_id') ? ' is-invalid' : '' }}"
                                            name="personality_id" id="personality_id"
                                            {{ $company->personality_id ? 'disabled' : '' }}>
                                            <option value="">Selecione</option>
                                            @foreach ($personalities as $personality)
                                            <option value="{{ $personality->id }}"
                                                {{ $company->personality_id == $personality->id ? 'selected' : '' }}>
                                                {{ $personality->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @if ($company->personality_id)
                                        <input type="hidden" name="personality_id" id="personality_id"
                                            value="{{ $company->personality_id }}">
                                        @endif
                                        @if ($errors->has('personality_id'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('personality_id') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="col-md-12 form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="description">Fale sobre a sua
                                            empresa</label>
                                        <textarea name="description" id="description"
                                            class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}"
                                            placeholder="Descreva um pouco sobre a sua empresa/produto..." autofocus cols="30"
                                            rows="3">{{ $company->ai_config['description'] ?? '' }}</textarea>
                                        @if ($errors->has('description'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="col-md-12 form-group{{ $errors->has('lead_profile') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="lead_profile">Perfil do lead</label>
                                        <textarea name="lead_profile" id="lead_profile"
                                            class="form-control form-control-alternative{{ $errors->has('lead_profile') ? ' is-invalid' : '' }}"
                                            placeholder="Descreva um pouco sobre o perfil do lead que deseja..." autofocus cols="20"
                                            rows="2">{{ $company->ai_config['lead_profile'] ?? '' }}</textarea>
                                        @if ($errors->has('lead_profile'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('lead_profile') }}</strong>
                                        </span>
                                        @endif
                                    </div>

                                    <div class="col-md-12 d-flex justify-content-end " >
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa-solid fa-floppy-disk"></i>{{ __('Save') }}
                                        </button>
                                    </div>

                                </div>
                            </form>
                        @break

                        @case(3)
                            <livewire:companies.question-table lazy />
                        @break

                        @case(4)
                            <livewire:companies.objection-table lazy />
                        @break

                    @endswitch
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@push('scripts')
<script>
    document.querySelectorAll('.accordion-button').forEach(button => {
        const chevron = button.querySelector('#chevron-training');
        const collapseId = button.getAttribute('data-bs-target');
        const collapseEl = document.querySelector(collapseId);

        collapseEl.addEventListener('shown.bs.collapse', () => {
            chevron.classList.add('rotated');
        });

        collapseEl.addEventListener('hidden.bs.collapse', () => {
            chevron.classList.remove('rotated');
        });
    });

	// Verifica se o tour já foi visto
    const tourSeen = localStorage.getItem('shepherd-tour-seen');
    const tourEstablishment = localStorage.getItem('shepherd-tour-established');
    const tourTraining = localStorage.getItem('shepherd-tour-training');
    const tourQuestions = localStorage.getItem('shepherd-tour-questions');
    const tourObjections = localStorage.getItem('shepherd-tour-objections');

    if (!tourSeen) {
        const tour = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-white',
                scrollTo: { behavior: 'smooth', block: 'center' }
            }
        });

        tour.addStep({
            title: 'Status do Assistente',
            text: 'Aqui você visualiza se a IA está ativa e pode ativá-la ou desativá-la a qualquer momento.',
            attachTo: {
                element: '.ai-card',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Próximo',
                    action: tour.next
                }
            ]
        });

        tour.addStep({
            title: 'Atendente IA',
            text: 'Quando ativado, ao encaminhar uma mensagem manualmente, a IA continuará o atendimento. Quando desativado, você assume a conversa..',
            attachTo: {
                element: '.campaign-card',
                on: 'top'
            },
            buttons: [
                {
                    text: 'Voltar',
                    action: tour.back
                },
                {
                    text: 'Próximo',
                    action: tour.next
                }
            ]
        });

        tour.addStep({
            title: 'Follow Up',
            text: 'Quando ativado, a Liberty realiza o recontato automático com o lead. Quando desativado, o recontato não é realizado.',
            attachTo: {
                element: '.follow-up-card',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Voltar',
                    action: tour.back
                },
                {
                    text: 'Próximo',
                    action: tour.next
                }
            ]
        });

        tour.addStep({
            title: 'Disparar Lembretes',
            text: 'Aqui você define se deseja enviar lembretes e confirmações aos leads antes dos compromissos.',
            attachTo: {
                element: '.reminder-card',
                on: 'top'
            },
            buttons: [
                {
                    text: 'Voltar',
                    action: tour.back
                },
                {
                    text: 'Finalizar',
                    action: tour.complete
                }
            ]
        });

        // Quando finalizar salva no localStorage
        tour.on('complete', () => {
            localStorage.setItem('shepherd-tour-seen', 'true');
        });

        tour.start();
    }  

    if (tourSeen && !tourEstablishment) {
        const tourEstablishment = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-white',
                scrollTo: { behavior: 'smooth', block: 'center' }
            }
        });

        tourEstablishment.addStep({
            title: '1. Estabelecimento',
            text: 'Aqui você cadastra seus estabelecimentos, realiza a integração e configura sua agenda do Google.',
            attachTo: {
                element: '#heading1',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Finalizar',
                    action: tourEstablishment.complete
                }
            ]
        });

        tourEstablishment.on('complete', () => {
            localStorage.setItem('shepherd-tour-established', 'true');

            const collapseElement = document.getElementById('collapse1');

            if (collapseElement) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, {
                    toggle: true
                });
            }
        });

        tourEstablishment.start();

    }
    
    if (tourEstablishment && !tourTraining) {
        const tourTraining = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-white',
                scrollTo: { behavior: 'smooth', block: 'center' }
            }
        });

        tourTraining.addStep({
            title: '2.  Dados da empresa/ produto',
            text: 'Aqui você define os dados da empresa ou produto, como nome do atendente, métodos oferecidos, valor da consulta, entre outras informações.',
            attachTo: {
                element: '#heading2',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Finalizar',
                    action: tourTraining.complete
                }
            ]
        });

        tourTraining.on('complete', () => {
            localStorage.setItem('shepherd-tour-training', 'true');

            const collapseElement = document.getElementById('collapse2');

            if (collapseElement) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, {
                    toggle: true
                });
            }
        });

        tourTraining.start();


    }

    if (tourTraining && !tourQuestions) {
        const tourQuestions = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-white',
                scrollTo: { behavior: 'smooth', block: 'center' }
            }
        });

        tourQuestions.addStep({
            title: '3. Duvidas',
            text: 'Aqui você cadastra dúvidas frequentes e suas respostas, para que a IA identifique perguntas semelhantes e responda automaticamente.',
            attachTo: {
                element: '#heading3',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Finalizar',
                    action: tourQuestions.complete
                }
            ]
        });

        tourQuestions.on('complete', () => {
            localStorage.setItem('shepherd-tour-questions', 'true');

            const collapseElement = document.getElementById('collapse3');

            if (collapseElement) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, {
                    toggle: true
                });
            }
        });

        tourQuestions.start();
        
    }

    if (tourQuestions && !tourObjections) {
        const tourObjections = new Shepherd.Tour({
            defaultStepOptions: {
                cancelIcon: { enabled: true },
                classes: 'shadow-md bg-white',
                scrollTo: { behavior: 'smooth', block: 'center' }
            }
        });

        tourObjections.addStep({
            title: '4. Objeções',
            text: 'Aqui você cadastra objeções frequentes e suas respostas, para que a IA as identifique e responda automaticamente.',
            attachTo: {
                element: '#heading4',
                on: 'bottom'
            },
            buttons: [
                {
                    text: 'Finalizar',
                    action: tourObjections.complete
                }
            ]
        });

        tourObjections.on('complete', () => {
            localStorage.setItem('shepherd-tour-objections', 'true');

            const collapseElement = document.getElementById('collapse4');

            if (collapseElement) {
                const bsCollapse = new bootstrap.Collapse(collapseElement, {
                    toggle: true
                });
            }
        });

        tourObjections.start();

    }
</script>
@endpush
