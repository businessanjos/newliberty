<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Conectando Instagram...</title>
</head>
<body>
  <p>Conectando Instagram…</p>

  <script>
  (() => {
    const params = new URLSearchParams(window.location.search);
    const code = params.get('code');
    const state = params.get('state');
    const error = params.get('error');
    const errorDescription = params.get('error_description');

    const opener = window.opener;

    const notify = (payload) => {
      if (!opener) return;
      opener.postMessage(payload, window.location.origin);
    };

    if (error) {
      notify({ type: 'IG_OAUTH_ERROR', message: errorDescription || error });
      window.close();
      return;
    }

    if (!code) {
      notify({ type: 'IG_OAUTH_ERROR', message: 'Não veio o code do Instagram.' });
      window.close();
      return;
    }

    // aqui é a parte "igual ao facebook": só manda o code pro opener
    notify({ type: 'IG_OAUTH_CODE', code, state });
    window.close();
  })();
</script>

</body>
</html>
