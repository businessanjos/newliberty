<!-- resources/views/tutorial.blade.php -->

<div class="container mt-5">
    <h1>Tutorial Conectar Instagram</h1>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide">
                <h2>Passo 1: Autorizar acesso do Instagram</h2>
                <img src="{{ Storage::disk('s3')->url('tutorialInstagram/tela_1.jpeg') }}" class="img-fluid " style="max-width: 500px;">
                <p class="mt-3">Nesta etapa, você deve autorizar o acesso da sua conta do Instagram à aplicação.
                    Ative a opção <strong>“Acessar e gerenciar mensagens”</strong> e clique em Permitir para que possamos ler e responder mensagens da sua conta profissional de forma segura.</p>
            </div>

            <!-- Slide 2 -->
        </div>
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

