<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId: '{{config("meta.app_id")}}',
            autoLogAppEvents: true,
            xfbml: true,
            version: 'v23.0'
        });
    };
</script>

<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
<script async defer crossorigin="anonymous"
    src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{ asset('vendor') }}/jquery/jquery.min.js" type="text/javascript"></script>

<script>
    const fbLoginCallback = (response) => {
        $('.loader').hide().parent().attr('disabled', false);

        if (response.authResponse && response.authResponse.code) {
            const code = response.authResponse.code;
            console.log(response);


            fetch('/auth/facebook/fetch', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        code
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        toastr.error(data.error);
                    } else {
                        toastr.success(data.success);
                    }
                })
                .catch(error => {
                    toastr.error('Ocorreu um erro ao conectar com o Facebook');
                });
        } else if (response.status === 'not_authorized' || response.status === 'unknown') {
            toastr.info('Oops, aparentemente você não finalizou a conexão com o facebook.');
        }
    };


    const launchWhatsAppSignup = () => {
        $('.loader').show().parent().attr('disabled', true);

        // Launch Facebook login
        FB.login(fbLoginCallback, {
            config_id: '{{config("meta.config_id")}}', // configuration ID goes here
            response_type: 'code', // must be set to 'code' for System User access token
            override_default_response_type: true, // when true, any response types passed in the "response_type" will take precedence over the default types
            extras: {
                setup: {},
            }
        });
    }

    $(document).ready(function() {
        // Configuração do toastr
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-bottom-right",
            "timeOut": "5000"
        };

        $(document).on('click', '.btn-revoke', function(e) {
            e.preventDefault();
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function(data) {
                    toastr.success(data.message);
                },
                error: function(data) {
                    toastr.error(data.message);
                }
            });
        });
    });
</script>
