<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Erro 401 - Página não encontrada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-white position-relative">

    <div id="particles-js"></div>

    <div class="z-1 text-center px-3">
        <h1 class="display-1 fw-bold text-dark mb-3">401</h1>
        <h2 class="h4 fw-semibold text-secondary mb-2">Página não encontrada</h2>
        <p class="text-muted mb-4">A página que você está procurando não existe ou foi movida.</p>
        <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2">
            Voltar para a Home
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.particlesJS) {
                particlesJS("particles-js", {
                    particles: {
                        number: { value: 60, density: { enable: true, value_area: 800 } },
                        color: { value: "#0d6efd" },
                        shape: { type: "circle" },
                        opacity: { value: 0.5 },
                        size: { value: 3 },
                        line_linked: {
                            enable: true,
                            distance: 150,
                            color: "#0d6efd",
                            opacity: 0.4,
                            width: 1
                        },
                        move: {
                            enable: true,
                            speed: 3,
                            direction: "none",
                            out_mode: "out"
                        }
                    },
                    interactivity: {
                        events: {
                            onhover: { enable: true, mode: "grab" }
                        },
                        modes: {
                            grab: {
                                distance: 140,
                                line_linked: { opacity: 1 }
                            }
                        }
                    },
                    retina_detect: true
                });
            } else {
                console.error("particles.js não foi carregado corretamente.");
            }
        });
    </script>
</body>
</html>
