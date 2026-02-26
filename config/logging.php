<?php

use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\SyslogUdpHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that gets used when writing
    | messages to the logs. The name specified in this option should match
    | one of the channels defined in the "channels" configuration array.
    |
    */

    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |
    */

    'deprecations' => [
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        'trace' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Out of
    | the box, Laravel uses the Monolog PHP logging library. This gives
    | you a variety of powerful log handlers / formatters to utilize.
    |
    | Available Drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog",
    |                    "custom", "stack"
    |
    */

    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['single'],
            'ignore_exceptions' => false,
        ],

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'evolution-instances' => [
            'driver' => 'daily',
            'path' => storage_path('logs/instances.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'evolution-status' => [
            'driver' => 'daily',
            'path' => storage_path('logs/status.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'evolution-client' => [
            'driver' => 'daily',
            'path' => storage_path('logs/evolution-client.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'evolution-messages' => [
            'driver' => 'daily',
            'path' => storage_path('logs/messages.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'follow-up' => [
            'driver' => 'daily',
            'path' => storage_path('logs/follow-up.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'follow-up-journey' => [
            'driver' => 'daily',
            'path' => storage_path('logs/follow-up-journey.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'plan-canceled' => [
            'driver' => 'daily',
            'path' => storage_path('logs/plan-canceled.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'confirm-presence' => [
            'driver' => 'daily',
            'path' => storage_path('logs/confirm-presence.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'open-ai-threads' => [
            'driver' => 'daily',
            'path' => storage_path('logs/threads.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'open-ai-assistants' => [
            'driver' => 'daily',
            'path' => storage_path('logs/assistants.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'open-ai-runs' => [
            'driver' => 'daily',
            'path' => storage_path('logs/run.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'open-ai-audios' => [
            'driver' => 'daily',
            'path' => storage_path('logs/audios.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'open-ai-client' => [
            'driver' => 'daily',
            'path' => storage_path('logs/client.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'meta-client' => [
            'driver' => 'daily',
            'path' => storage_path('logs/meta-client.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'meta-template' => [
            'driver' => 'daily',
            'path' => storage_path('logs/meta-template.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'cron-schedule-campaign-success' => [
            'driver' => 'daily',
            'path' => storage_path('logs/cron-schedule-campaign-success.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'cron-schedule-campaign-error' => [
            'driver' => 'daily',
            'path' => storage_path('logs/cron-schedule-campaign-error.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'queue-schedule-campaign-success' => [
            'driver' => 'daily',
            'path' => storage_path('logs/queue-schedule-campaign-success.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'queue-schedule-campaign-error' => [
            'driver' => 'daily',
            'path' => storage_path('logs/queue-schedule-campaign-error.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'queue-send-campaign-success' => [
            'driver' => 'daily',
            'path' => storage_path('logs/queue-send-campaign-success.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'queue-send-campaign-error' => [
            'driver' => 'daily',
            'path' => storage_path('logs/queue-schedule-campaign-error.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 7,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'google-agenda' => [
            'driver' => 'daily',
            'path' => storage_path('logs/google-agenda.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'kanban-task' => [
            'driver' => 'daily',
            'path' => storage_path('logs/kanban-task.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'kanban-column' => [
            'driver' => 'daily',
            'path' => storage_path('logs/kanban-column.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'notifications' => [
            'driver' => 'daily',
            'path' => storage_path('logs/notifications.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'notifications-trial-success' => [
            'driver' => 'daily',
            'path' => storage_path('logs/notifications-trial-success.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'notifications-trial-error' => [
            'driver' => 'daily',
            'path' => storage_path('logs/notifications-trial-error.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'transfer-human' => [
            'driver' => 'daily',
            'path' => storage_path('logs/transfer-human.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'finish_followup' => [
            'driver' => 'daily',
            'path' => storage_path('logs/finish_followup.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'assign_tag' => [
            'driver' => 'daily',
            'path' => storage_path('logs/assign_tag.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],
        'cancel_appointment' => [
            'driver' => 'daily',
            'path' => storage_path('logs/cancel_appointment.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'followup_message' => [
            'driver' => 'daily',
            'path' => storage_path('logs/followup_message.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'mcp' => [
            'driver' => 'daily',
            'path' => storage_path('logs/mcp.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'integration-clinica-ryka' => [
            'driver' => 'daily',
            'path' => storage_path('logs/integration-clinica-ryka.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'clinica-ryka-client' => [
            'driver' => 'daily',
            'path' => storage_path('logs/clinica-ryka-client.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'meta-status-webhook' => [
            'driver' => 'daily',
            'path' => storage_path('logs/meta-status-webhook.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 5,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'kanban-history' => [
            'driver' => 'daily',
            'path' => storage_path('logs/kanban-history.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 5,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'integration-maycon-make' => [
            'driver' => 'daily',
            'path' => storage_path('logs/integration-maycon-make.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 5,
            'replace_placeholders' => true,
            'permission' => 0777
        ],

        'slack' => [
            'driver' => 'slack',
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            'username' => 'Laravel Log',
            'emoji' => ':boom:',
            'level' => env('LOG_LEVEL', 'critical'),
            'replace_placeholders' => true,
        ],

        'papertrail' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            'handler_with' => [
                'host' => env('PAPERTRAIL_URL'),
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://' . env('PAPERTRAIL_URL') . ':' . env('PAPERTRAIL_PORT'),
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [
                'stream' => 'php://stderr',
            ],
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'syslog' => [
            'driver' => 'syslog',
            'level' => env('LOG_LEVEL', 'debug'),
            'facility' => LOG_USER,
            'replace_placeholders' => true,
        ],

        'errorlog' => [
            'driver' => 'errorlog',
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],

        'null' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],

        'emergency' => [
            'path' => storage_path('logs/laravel.log'),
        ],
    ],

];
