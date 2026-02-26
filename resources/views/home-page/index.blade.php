{{-- <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Liberty</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" /> --}}

  {{-- <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    .hero {
      background: linear-gradient(258deg, rgba(217, 175, 72, 1) 4%, rgba(250, 214, 125, 1) 51%);
      color: #1f2937;
      padding: 100px 0;
      text-align: center;
      position: relative;
    }

    .hero img {
      width: 80px;
      margin-bottom: 20px;
    }

    .hero .btn-primary {
      background-color: #1f2937;
      border: none;
      font-weight: 600;
      padding: 12px 28px;
    }

    .features {
      padding: 80px 0;
      background-color: #fff;
    }

    .features h4 {
      font-weight: 600;
      color: #1f2937;
    }

    .features p {
      color: #555;
    }

    .features .bi {
      font-size: 2.5rem;
      color: #d9af48;
      margin-bottom: 15px;
    }

    #cadastro {
      background: linear-gradient(258deg, rgba(217, 175, 72, 1) 4%, rgba(250, 214, 125, 1) 51%);
      color: white;
      padding: 80px 0;
    }

    #cadastro .form-control {
      border-radius: 8px;
      padding: 12px;
    }

    #cadastro .btn-dark {
      background-color: #1f2937;
      border: none;
      border-radius: 8px;
      font-weight: 600;
    }

    footer.footer {
      background: #1f2937;
      color: white;
      padding: 20px 0;
    }
  </style>
</head>
<body> --}}

  <!-- Hero Section -->
  {{-- <section class="hero">
    <div class="container">
      <img src="{{ Storage::disk('s3')->url('uploads/companies/UPhhaQNlMjqo2Y8wBtue2qFqBg0wUd2AumNxDDuq.png') }}" alt="Logo" />
      <h1 class="display-5 fw-bold">Liberty - Solução Completa para o Seu Negócio</h1>
      <p class="lead mt-3">
        Plataforma SaaS de integração com WhatsApp, Inteligência Artificial e Google Agenda. Responda seus clientes,
        e agende automaticamente.
      </p>
      <a href="{{ route('login') }}" class="btn btn-primary mt-4">Comece Agora</a>
    </div>
  </section> --}}

  <!-- Features -->
  {{-- <section class="features text-center">
    <div class="container">
      <h2 class="mb-5">Funcionalidades Principais</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <i class="bi bi-graph-up"></i>
          <h4>Chat bot</h4>
          <p>Responda aos seus clientes e agende automaticamente.</p>
        </div>
        <div class="col-md-4 mb-4">
          <i class="bi bi-kanban"></i>
          <h4>Gestão Completa</h4>
          <p>Solução conversacional integrada ao CRM automaticamente.</p>
        </div>
        <div class="col-md-4 mb-4">
          <i class="bi bi-shield-lock"></i>
          <h4>Segurança e Performance</h4>
          <p>Arquitetura moderna com autenticação segura e desempenho de alta performance.</p>
        </div>
      </div>
    </div>
  </section> --}}

  <!-- Footer -->
  {{-- <footer class="footer text-center">
    <div class="container">
    <div class="ml-2 ">
        <a style="color: white" href="{{ route('terms') }}">Termos de uso</a> |
        <a style="color: white" href="{{ route('privacy-policy') }}">Politica de privacidade</a>
        <br> --}}
        {{-- {!! __(' :terms_of_service e :privacy_policy', [
                'terms_of_service' => '<a target="_blank" href="'.route('terms').'" class=" text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                'privacy_policy' => '<a target="_blank" href="'.route('privacy-policy').'" class=" text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
        ]) !!} --}}
    {{-- </div>
      <p>&copy; {{ date('Y') }} Liberty. Todos os direitos reservados.</p>
    </div>
  </footer>

</body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Apresentação</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <link type="text/css" href="{{ asset('custom') }}/css/custom.css?id={{ config('version.version')}}" rel="stylesheet">
</head>
<body>
    @include('apresentation.partials.main-content')
</body>
</html>
