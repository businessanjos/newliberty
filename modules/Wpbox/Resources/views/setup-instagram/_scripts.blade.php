
<script src="{{ asset('vendor') }}/jquery/jquery.min.js" type="text/javascript"></script>
<script async defer crossorigin="anonymous"
src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<script>
  const IG_CLIENT_ID = '{{ config("meta.instagram_client_id") ?? 849090221304491 }}';
  const IG_REDIRECT_URI = '{{ config("meta.instagram_redirect_uri") ?? "https://nativistic-epexegetically-bud.ngrok-free.dev/teste" }}';

  const IG_SCOPES = [
    'instagram_business_basic',
    'instagram_business_manage_messages',
  ];

  let igState = null;

  const buildInstagramOAuthUrl = () => {
    igState = (crypto?.randomUUID ? crypto.randomUUID() : String(Date.now()));
    const params = new URLSearchParams({
      force_reauth: 'true',
      client_id: IG_CLIENT_ID,
      redirect_uri: IG_REDIRECT_URI,
      response_type: 'code',
      scope: IG_SCOPES.join(','),
      state: igState,
    });

    return `https://www.instagram.com/oauth/authorize?${params.toString()}`;
  };

  let igPopup = null;

  const launchInstagramAppSignup = () => {
    $('.loader').show().parent().attr('disabled', true);

    const OAUTH_URL = buildInstagramOAuthUrl();

    igPopup = window.open(
      OAUTH_URL,
      'instagram_oauth',
      'width=500,height=700'
    );

    if (!igPopup) {
      $('.loader').hide().parent().attr('disabled', false);
      toastr.error('Seu navegador bloqueou o popup. Libere popups e tente novamente.');
      return;
    }
  };

  // =recebe msg do callback e finaliza UI
  window.addEventListener('message', async (event) => {
  const allowedOrigin = new URL(IG_REDIRECT_URI).origin;
  if (event.origin !== allowedOrigin) return;

  const data = event.data || {};

  if (data.type === 'IG_OAUTH_CODE') {
    $('.loader').hide().parent().attr('disabled', false);

    if (igState && data.state && data.state !== igState) {
      toastr.error('State inválido. Tente novamente.');
      return;
    }

    try {
      const res = await fetch('/auth/instagram/fetch', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ code: data.code }),
        credentials: 'same-origin',
      });

      const json = await res.json().catch(() => null);

      if (!res.ok || json?.error) {
        toastr.error(json?.error || `Erro ao finalizar login (${res.status}).`);
      } else {
        window.location.reload();
      }
    } catch (e) {
      toastr.error('Erro de rede ao finalizar login.');
    }

    return;
  }

  if (data.type === 'IG_OAUTH_ERROR') {
    $('.loader').hide().parent().attr('disabled', false);
    toastr.error(data.message || 'Falha ao conectar Instagram.');
  }
});


  $(document).ready(function() {
    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: "toast-top-right",
      timeOut: "5000"
    };

    $(document).on('click', '.btn-revoke', function(e) {
      e.preventDefault();
      var url = $(this).data('url');
      $.ajax({
        url: url,
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(data) { window.location.reload() },
        error: function(data) { toastr.error(data.message); }
      });
    });
  });
</script>
