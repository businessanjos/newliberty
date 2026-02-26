<!-- resources/views/tutorial.blade.php -->

<div class="container mt-5">
    <h1>Tutorial Conectar Facebook</h1>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide">
                <h2>Passo 1: Continuar com a conta logada</h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/01.png') }}" class="img-fluid " style="max-width: 500px;">
                <p class="mt-3">Após criar uma conta Facebook na Meta, clique em "Continuar com a conta logada".</p>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide">
                <h2>Passo 2: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/02.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">2. Basta clicar em Começar</p>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide">
                <h2>Passo 3: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/03.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">3. No passo de preencher os dados, iremos escolher o nosso portfólio empresarial.
                Crie um portfólio de negócios ou selecione um existente. Certifique-se de preencher todas as informações necessárias
                e clique em Avançar.</p>
            </div>

            <!-- Slide 4 -->
            <div class="swiper-slide">
                <h2>Passo 4: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/04.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">4. Crie um novo perfil do WhatsApp Business, ou selecione o existente.</p>
            </div>

            <!-- Slide 5 -->
            <div class="swiper-slide">
                <h2>Passo 5: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/05.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">5. Digite um nome, selecione a categoria e avance</p>
            </div>

            <!-- Slide 6 -->
            <div class="swiper-slide">
                <h2>Passo 6: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/06.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">6. Insira o seu número de telefone do WhatsApp Business e clique em "Avançar"</p>
            </div>

            <!-- Slide 7 -->
            <div class="swiper-slide">
                <h2>Passo 7: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/07.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">7. Você receberá em seu WhatsApp Business uma mensagem do Facebook Business com um código de confirmação que você deve digitar na tela abaixo e clicar em "Avançar"</p>
            </div>

            <!-- Slide 8 -->
            <div class="swiper-slide">
                <h2>Passo 8: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/08.png') }}" class="img-fluid">
                <p class="mt-3">8. Digite o código recebido e clique em "Avançar"</p>
            </div>

            <!-- Slide 9 -->
            <div class="swiper-slide">
                <h2>Passo 9: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/09.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">9. Configurar o Fuso Horário e clique em "Avançar"</p>
            </div>

            <!-- Slide 10 -->
            <div class="swiper-slide">
                <h2>Passo 10: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/10.png') }}" class="img-fluid" style="max-width: 500px;">
                <p class="mt-3">10. Agora, você verá um QR Code na sua tela e receberá outra mensagem no seu WhatsApp Business com um botão escrito "Ler QR code". Clique nesse botão</p>
            </div>

            {{-- <!-- Slide 11 -->
            <div class="swiper-slide">
                <h2>Passo 11: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/01.png') }}" class="img-fluid">
                <p>11.</p>
            </div> --}}

            <!-- Slide 11 -->
            <div class="swiper-slide">
                <h2>Passo 11: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/11.png') }}" class="img-fluid">
                <p class="mt-3">11. Agora clique em "Scan QR Code" ou "Ler QR Code"</p>
            </div>

            <!-- Slide 12 -->
            <div class="swiper-slide">
                <h2>Passo 13: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/12.png') }}" class="img-fluid">
                <p class="mt-3">12. Depois clique em "Don't share chats" ou "Não compartilhar chats"</p>
            </div>

            <!-- Slide 13 -->
            <div class="swiper-slide">
                <h2>Passo 13: </h2>
                <img src="{{ Storage::disk('s3')->url('tutorialApiOficialMeta/13.png') }}" class="img-fluid">
                <p class="mt-3">13. Agora escaneie o QR Code que está aparecendo na sua tela</p>
            </div>
        </div>

        <!-- Navegação -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

        <!-- Paginação -->
        <div class="swiper-pagination"></div>
    </div>
</div>

<!-- Inicializar Swiper -->
<script>
  const swiper = new Swiper(".mySwiper", {
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
    },
  });
</script>

<style>
    .swiper-slide {
        text-align: center;
        padding: 20px;
    }
    .img-fluid {
        max-width: 100%;
        height: auto;
    }
</style>

