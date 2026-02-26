@extends('layouts.app')

@section('content')
<div>
    <div class="header pb-6 "">
    </div>
</div>
<div class="container fluid">

</div>
<div x-data="{ step: 1 }" class="max-w-2xl mx-auto p-6  rounded shadow">
    <template x-if="step === 1">
        <div>
            <h2 class="text-xl font-bold mb-4">👋 Bem-vindo!</h2>
            <p>Vamos lhe mostrar como configurar sua conta em poucos passos.</p>
            <button @click="step++" class="mt-4 px-4 py-2 bg-blue-600 text-primary rounded">Começar</button>
        </div>
    </template>

    <template x-if="step === 2">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Cadastre seu estabelecimento (Clique em adicionar um estabelecimento) </h2>
            <div class="mt-3 mb-3">
                <a href="{{ route('ai-training.index') }}">
                    <img style="height: 400px; width: auto; cursor: pointer;" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial03.png') }}" />
                </a>
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded" style="">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 3">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Nessa tela insira as informações do Estabelecimento (nome, endereço, chave pix ou link e o tipo de atendimento)</h2>
            <div class="mt-3 mb-3">
                <a href="{{ route('ai-training.index') }}">
                    <img style="height: 500px; width: auto;" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial04.png') }}"  />
                </a>
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 4">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Cadastro feito, o próximo passo é sincronizar a agenda do Google, vamos lá! Clique no botão configurar agenda.</h2>
            <div class="mt-3 mb-3">
                <img style="height: 200px; width: auto;" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Tiral05.png') }}"  />
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 5">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Clique no botão Sincronizar </h2>
                <div class="mt-3 mb-3">
                    <a href="{{ route('agenda.setup') }}">
                        <img style="height: 200px; width: auto;" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Tiral06.png') }}"  />
                    </a>
                </div>
            <button @click="step--" class="px-3 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-3 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 6">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Selecione uma conta Google conectada ao seu dispositivo. </h2>
                <div class="mt-3 mb-3">
                    <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/sincronizar.jpeg') }}"  />
                </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 7">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Clique em continuar. </h2>
            <div class="mt-3 mb-3">
                <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial09.png') }}"  />
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

        <template x-if="step === 8">
        <div>
            <h2 class="text-xl font-bold mb-4">🎉 Sua conta Google esta sincronizada, Selecione uma agenda já criada, ou crie uma nova.
                (Configure aqui os horários de atendimento, parametrizações de antecedencias, etc). </h2>
            <div class="mt-3 mb-3">
                <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/configAgenda.jpeg') }}"  />
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 9">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Agora você deve configurar Assistente IA. </h2>
            <div class="mt-3 mb-3">
                <a href="{{ route('ia.index') }}">
                    <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Tiral 11.png') }}"  />
                </a>
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 10">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Ainda na Assistente IA... </h2>
            <div class="mt-3 mb-3">
                <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial12.png') }}"  />
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 11">
        <div>
            <h2 class="text-xl font-bold mb-4">🔗 Conecte Whatsapp - Aponte o celular para o QRCode. </h2>
            <div class="mt-3 mb-3">
                <a href="{{ route('whatsapp.setup') }}">
                    <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial13.png') }}"  />
                </a>
            </div>
            <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
            <button @click="step++" class="px-4 py-2 bg-blue-600 text-primary rounded">Próximo</button>
        </div>
    </template>

    <template x-if="step === 12">
        <div>
            <h2 class="text-xl font-bold mb-4">🎉 Tudo pronto! </h2>
            <div class="mt-3 mb-3">
                <img class="h-2" src="{{ Storage::disk('s3')->url('tutorialOnBoarding/Trial14.png') }}"  />
            </div>
            
            <form method="POST" action="{{ route('onboarding.complete') }}">
                @csrf
                <button @click="step--" class="px-4 py-2 bg-blue-600 text-danger rounded">Voltar</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-primary rounded">Ir para o painel</button>
            </form>
        </div>
    </template>
</div>
@endsection
