<?php

$env = [
    [
        'name' => 'Setup',
        'slug' => 'setup',
        'icon' => 'ni ni-settings',
        'fields' => [
            ['separator' => '🖥️ Sistema', 'title' => 'Nome do sistema', 'key' => 'APP_NAME', 'value' => 'Site name'],
            ['title' => 'Link para seu site', 'key' => 'APP_URL', 'value' => 'http://localhost'],
            ['title' => 'Subdomínios', 'key' => 'IGNORE_SUBDOMAINS', 'value' => 'www,127', 'help' => 'Subdomínio em que seu aplicativo funciona. Por exemplo, se seu subdomínio for app.seudominio.com, aqui você deve ter www,app '],
            ['title' => '🚨 Depuração de aplicativos', 'key' => 'APP_DEBUG', 'value' => 'true', 'ftype' => 'bool', 'help' => 'Ative se ocorrer o erro 500'],
            ['title' => 'Desative a página inicial', 'help' => 'Quando a página inicial estiver desabilitada, o projeto iniciará a partir da página de login. Neste caso é melhor ter o sistema em um subdomínio', 'key' => 'DISABLE_LANDING', 'value' => 'false', 'ftype' => 'bool'],
            ['title' => 'Domínio curinga', 'help' => 'Se você seguiu o procedimento para ativar o domínio curinga, selecione-o para ter shopname.seudominio.com', 'key' => 'WILDCARD_DOMAIN_READY', 'value' => 'false', 'ftype' => 'bool'],
            ['title' => 'Contagem de paginação', 'key' => 'PAGINATE_COUNT', 'value' => 10, 'ftype' => 'number'],
            ['separator' => '☁️ Configurações de armazenamento', 'title' => 'Sistema de arquivos para armazenamento', 'help' => 'Onde o sistema armazenará a mídia – imagens, vídeos, sons.', 'key' => 'STORAGE_TYPE', 'value' => 'public_uploads', 'ftype' => 'select', 'data' => ['public_uploads' => 'Local filesystem', 's3' => 'Amazon S3 | DigitalOcean Spaces']],
            ['title' => 'S3 AWS_ACCESS_KEY', 'key' => 'AWS_ACCESS_KEY_ID', 'value' => ''],
            ['title' => 'S3 AWS_SECRET_ACCESS_KEY', 'key' => 'AWS_SECRET_ACCESS_KEY', 'value' => ''],
            ['title' => 'S3 AWS_DEFAULT_REGION', 'key' => 'AWS_DEFAULT_REGION', 'value' => ''],
            ['title' => 'S3 AWS_BUCKET', 'key' => 'AWS_BUCKET', 'value' => ''],

            ['separator' => '🔐 Serviços de login', 'title' => 'ID de cliente do Google para login', 'key' => 'GOOGLE_CLIENT_ID', 'value' => ''],
            ['title' => 'Segredo do cliente Google para login', 'key' => 'GOOGLE_CLIENT_SECRET', 'value' => ''],
            ['title' => 'Link de redirecionamento do Google para login', 'key' => 'GOOGLE_REDIRECT', 'value' => ''],
            ['title' => 'ID do cliente do Facebook', 'key' => 'FACEBOOK_CLIENT_ID', 'value' => ''],
            ['title' => 'Segredo do cliente Facebook', 'key' => 'FACEBOOK_CLIENT_SECRET', 'value' => ''],
            ['title' => 'Redirecionamento do Facebook', 'key' => 'FACEBOOK_REDIRECT', 'value' => ''],
            ['title' => 'ID do aplicativo do Facebook',''=>'Used for WhatsApp Signup', 'key' => 'FACEBOOK_APP_ID', 'value' => ''],
            ['title' => 'ID de configuração do Facebook',''=>'Used for WhatsApp Signup', 'key' => 'FACEBOOK_CONFIG_ID', 'value' => ''],

            ['separator' => 'Outros ajustes', 'title' => 'Vendor entity name', 'help' => 'Ex. Empresa, Loja, Negócio etc.', 'key' => 'VENDOR_ENTITY_NAME', 'value' => 'Empresa'],
            ['title' => 'Vendor entity name in plural', 'help' => 'Ex. Empresas, lojas, negócios etc.', 'key' => 'VENDOR_ENTITY_NAME_PLURAL', 'value' => 'Empresas'],

            ['title' => 'Url route for vendor', 'help' => 'If you want to change the link the vendor is open in. ex yourdomain.com/shop/shopname. shop - should be the value here', 'key' => 'URL_ROUTE', 'value' => 'empresa', 'hideon' => 'wpbox'],
            ['title' => 'Url route for vendor in plural', 'help' => 'If you want to change the link the vendor management is open in. ex yourdomain.com/shops. shops - should be the value here', 'key' => 'URL_ROUTE_PLURAL', 'value' => 'empresas', 'hideon' => 'wpbox'],

            ['title' => 'Demo vendor slug',  'help' => 'Enter the domain - slug of your demo vendor that will show on the landing page', 'key' => 'demo_company_slug', 'value' => 'leukapizza', 'onlyin' => 'qrsaas'],
            ['title' => 'Código de download de aplicativos', 'help' => 'Se você tiver licença estendida ou algum produto específico, enviaremos o código de download do aplicativo. Envie-nos um ticket.', 'key' => 'EXTENDED_LICENSE_DOWNLOAD_CODE', 'value' => ''],
            ['title' => 'Ambiente de aplicativo', 'key' => 'APP_ENV', 'value' => 'local', 'ftype' => 'select', 'data' => ['local' => 'Local', 'prodcution' => 'Production']],
            ['title' => 'Debug app level', 'type' => 'hidden', 'key' => 'APP_LOG_LEVEL', 'value' => 'debug', 'data' => ['debug' => 'Debug', 'error' => 'Error']],
        ],
    ],

    [
        'name' => 'Finances',
        'slug' => 'finances',
        'icon' => 'ni ni-money-coins',
        'fields' => [
            ['separator' => 'General', 'title' => 'Tool used for subscriptions', 'key' => 'SUBSCRIPTION_PROCESSOR', 'value' => 'Stripe', 'ftype' => 'select', 'data' => []],
            ['title' => 'Enable Pricing', 'key' => 'ENABLE_PRICING', 'value' => 'true', 'ftype' => 'bool'],
            ['title' => 'The free plan ID', 'key' => 'FREE_PRICING_ID', 'value' => '1'],
            ['title' => 'Force users to use paid plan', 'key' => 'FORCE_USERS_TO_PAY', 'value' => 'false', 'ftype' => 'bool'],

            ['title' => 'Stripe API key', 'key' => 'STRIPE_KEY', 'value' => 'pk_test_XXXXXXXXXXXXXX'],
            ['title' => 'Stripe API Secret', 'key' => 'STRIPE_SECRET', 'value' => 'sk_test_XXXXXXXXXXXXXXX'],

            ['separator' => 'Local bank transfer', 'title' => 'Local bank transfer explanation', 'key' => 'LOCAL_TRANSFER_INFO', 'value' => 'Wire us the plan amout on the following bank accoun. And inform us about the wire.'],
            ['title' => 'Bank Account', 'key' => 'LOCAL_TRANSFER_ACCOUNT', 'value' => 'IBAN: 12112121212121'],

        ],
    ],
    [],
    [
        'name' => 'Apps & Plugins',
        'slug' => 'plugins',
        'icon' => 'ni ni-spaceship',
        'fields' => [

            ['separator' => 'Tools', 'title' => 'Recaptcha secret', 'help' => "Make empty if you can't make submit on register screen", 'key' => 'RECAPTCHA_SECRET_KEY', 'value' => ''],
            ['separator' => 'Pusher live notifications', 'title' => 'Pusher app id', 'help' => 'Pusher is used for live notifications', 'key' => 'PUSHER_APP_ID', 'value' => ''],
            ['title' => 'Pusher app key', 'key' => 'PUSHER_APP_KEY', 'value' => ''],
            ['title' => 'Pusher app secret', 'key' => 'PUSHER_APP_SECRET', 'value' => ''],
            ['title' => 'Pusher app cluster', 'key' => 'PUSHER_APP_CLUSTER', 'value' => 'eu'],
            ['title' => 'Broadcast Driver', 'key' => 'BROADCAST_DRIVER', 'value' => 'log', 'ftype' => 'select', 'data' => ['pusher' => 'Pusher', 'log' => 'Log']],

            ['separator' => 'Share this', 'title' => 'Share this property id', 'help' => 'You can find this number in Share this import link', 'key' => 'SHARE_THIS_PROPERTY', 'value' => ''],
        ],
    ],
    [
        'name' => 'SMTP',
        'slug' => 'smtp',
        'icon' => 'ni ni-email-83',
        'fields' => [
            ['title' => 'Mail driver', 'key' => 'MAIL_MAILER', 'value' => 'smtp', 'ftype' => 'select', 'data' => ['smtp' => 'SMTP', 'sendmail' => 'PHP Sendmail - best of port 465']],
            ['title' => 'Host', 'key' => 'MAIL_HOST', 'value' => 'smtp.mailtrap.io', 'hint' => 'Your SMTP send server'],
            ['title' => 'Port', 'key' => 'MAIL_PORT', 'value' => '2525', 'help' => 'Common ports are 26, 465, 587'],
            ['title' => 'Encryption', 'key' => 'MAIL_ENCRYPTION', 'value' => '', 'ftype' => 'select', 'data' => ['null' => 'Null - best for port 26', '' => 'None - best for port 587', 'ssl' => 'SSL - best for port 465', 'tls' => 'TLS', 'starttls' => 'STARTTLS']],

            ['title' => 'Username', 'key' => 'MAIL_USERNAME', 'value' => '802fc656dd8029'],
            ['title' => 'Password', 'key' => 'MAIL_PASSWORD', 'value' => 'bbcf39d313eac6'],
            ['title' => 'From address', 'key' => 'MAIL_FROM_ADDRESS', 'value' => 'bd5d577b7c-be3ae1@inbox.mailtrap.io'],
            ['title' => 'From Name', 'key' => 'MAIL_FROM_NAME', 'value' => 'Your Site'],

            ['title' => '', 'key' => 'DB_CONNECTION', 'value' => 'mysql', 'data' => ['mysql' => 'MySql'], 'type' => 'hidden'],
            ['title' => '', 'key' => 'DB_HOST', 'value' => '127.0.0.1', 'hint' => 'Your SMTP send server', 'type' => 'hidden'],
            ['title' => '', 'key' => 'DB_PORT', 'value' => '3306', 'type' => 'hidden'],
            ['title' => '', 'key' => 'DB_DATABASE', 'value' => 'laravel', 'type' => 'hidden'],
            ['title' => '', 'key' => 'DB_USERNAME', 'value' => 'laravel', 'type' => 'hidden'],
            ['title' => '', 'key' => 'DB_PASSWORD', 'value' => 'laravel', 'type' => 'hidden'],

            ['title' => '', 'key' => 'CACHE_DRIVER', 'value' => 'file', 'type' => 'hidden'],
            ['title' => '', 'key' => 'SESSION_DRIVER', 'value' => 'file', 'type' => 'hidden'],
            ['title' => '', 'key' => 'QUEUE_DRIVER', 'value' => 'sync', 'type' => 'hidden'],
            ['title' => '', 'key' => 'REDIS_HOST', 'value' => '127.0.0.1', 'type' => 'hidden'],
            ['title' => '', 'key' => 'REDIS_PASSWORD', 'value' => 'null', 'type' => 'hidden'],
            ['title' => '', 'key' => 'REDIS_PORT', 'value' => '6379', 'type' => 'hidden'],

        ],
    ],
];

return [
    'env' => $env,
];
