<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OpenAI API Key and Organization
    |--------------------------------------------------------------------------
    |
    | Here you may specify your OpenAI API Key and organization. This will be
    | used to authenticate with the OpenAI API - you can find your API key
    | and organization on your OpenAI dashboard, at https://openai.com.
    */
    'url' => 'https://api.openai.com/v1',
    'api_key' => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'),
    'tools' => [
        [
            "type" => "file_search"
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_GoogleAgendaTools-getAgenda",
                "description" => "Retorna todos os horários livres do estabelecimento que você deseja visualizar",
                "parameters" => [
                    "type" => "object",
                    "properties" => [
                        "establishment_id" => [
                            "type" => "integer",
                            "description" => "id de um dos estabelecimentos que foram passados nas intruções e que foi escolhido ao longo da conversa"
                        ],
                        "dataI" => [
                            "type" => "string",
                            "description" => "Dia e hora inicial da faixa de tempo que você deseja visualizar da agenda no formato 'YYYY-MM-DD H:i:s' Exemplo: 2025-04-24 17:25:06"
                        ],
                        "dataF" => [
                            "type" => "string",
                            "description" => "Dia e hora final da faixa de tempo que você deseja visualizar da agenda no formato 'YYYY-MM-DD H:i:s' Exemplo: 2025-04-24 17:25:06"
                        ]
                    ],
                    "required" => [
                        "dataI",
                        "dataF",
                        "establishment_id"
                    ],
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_GoogleAgendaTools-scheduleTime",
                "description" => "Realiza o agendamento de um horário no google calendar",
                "parameters" => [
                    "type" => "object",
                    "properties" => [
                        "establishment_id" => [
                            "type" => "integer",
                            "description" => "id de um dos estabelecimentos que foram passados nas intruções e que foi escolhido ao longo da conversa"
                        ],
                        "full_name" => [
                            "type" => "string",
                            "description" => "Nome completo do cliente, incluindo seus sobrenomes. Exemplo: 'João dos Santos Pereira' "
                        ],
                        "data" => [
                            "type" => "string",
                            "description" => "Dia e hora que você irá marcar na agenda no formato 'YYYY-MM-DD H:i:s' Exemplo: 2025-04-24 17:25:06"
                        ],
                        "modality" => [
                            "type" => "string",
                            "description" => "Modalidade do atendimento. Presencial ou Online"
                        ]
                    ],
                    "required" => [
                        "data",
                        "establishment_id",
                        "full_name",
                        "modality"
                    ],
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_GoogleAgendaTools-searchScheduling",
                "description" => "Retorna o horário marcado do cliente que está conversando com você, caso for online mande o link também",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_GoogleAgendaTools-cancelScheduling",
                "description" => "Cancela o horário marcado do cliente que está conversando com você",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_DateTools-getCurrentDate",
                "description" => "Retorna a data atual do dia de hoje",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ],
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_GoogleAgendaTools-confirmeScheduling",
                "description" => "Confirma um horário anteriormente marcado pelo cliente",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_TransferHumanTools-transferHuman",
                "description" => "Transfere para um humano, quando solicitado pelo cliente",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_FinishFollowUpTools-finishFollowUp",
                "description" => "Encerra a conversa com o contato",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_AssignTagTools-assignTag",
                "description" => "Atribui uma tag ao contato, com base no contexto da tag se for compativel com o contexto da mensagem",
                "parameters" => [
                    "type" => "object",
                    "properties" => [
                        "tag_id" => [
                            "type" => "integer",
                            "description" => "id de uma tag"
                        ],
                        "score" => [
                            "type" => "integer",
                            "description" => "percentual de probabilidade de conversão do lead"
                        ],
                    ],
                    "required" => [
                        "tag_id",
                        "score"
                    ],
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_PresenceTools-presence",
                "description" => "Qualquer informação de presença do contato",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_KanbanColumnTools-assignKanbanColumn",
                "description" => "Atribua o contato a uma coluna do kanban",
                "parameters" => [
                    "type" => "object",
                    "properties" => [
                        "column_id" => [
                            "type" => "integer",
                            "description" => "id de uma coluna do kanban"
                        ],
                    ],
                    "required" => [
                        "column_id",
                    ],
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
        [
            "type" => "function",
            "function" => [
                "name" => "App_Services_MCP_Tools_KanbanColumnTools-countMessagesContact",
                "description" => "Conta o número de mensagens de um usuário",
                "parameters" => [
                    "type" => "object",
                    "properties" => new stdClass(),
                    "additionalProperties" => false
                ],
                "strict" => true
            ]
        ],
    ],
    // 'response_format' => [
    // 	"type" => "json_schema",
    // 	"json_schema" => [
    // 		"name" => "reponse_slices",
    // 		"strict" => true,
    // 		"schema" => [
    // 			"type" => "object",
    // 			"properties" => [
    // 				"messages" => [
    // 					"type" => "array",
    //                     "description" => "Esse é o formato que as suas mensagens devem ser enviadas ao usuário final",
    // 					"items" => [
    // 						"type" => "object",
    // 						"properties" => [
    // 							"message" => [
    // 								"type" => "string"
    //                             ]
    //                         ],
    // 						"required" => [
    // 							"message"
    // 						],
    // 						"additionalProperties" => false
    //                     ]
    //                 ]
    //             ],
    // 			"required" => [
    // 				"messages"
    // 			],
    // 			"additionalProperties" => false
    //         ]
    //     ]
    // ],

    'response_format' => [
        "type" => "json_schema",
        "json_schema" => [
            "name" => "reponse_slices",
            "strict" => true,
            "schema" => [
                "type" => "object",
                "properties" => [
                    "status" => [
                        "type" => "boolean",
                        "description" => "Valida se é necesário ou não continuar a conversa"
                    ],
                    "text" => [
                        "type" => "string",
                        "description" => "Mensagem de follow up caso necessário continuar a conversa"
                    ]
                ],
                "required" => [
                    "status",
                    "text"
                ],
                "additionalProperties" => false
            ]
        ]
    ],

    //Formato das responses
    'text' => [
        'format' => [
            'type' => 'json_schema',
            'name' => 'response_slices',
            'schema' => [
                'type' => 'object',
                "properties" => [
                    "messages" => [
                        "type" => "array",
                        "description" => "Esse é o formato que as suas mensagens devem ser enviadas ao usuário final",
                        "items" => [
                            "type" => "object",
                            "properties" => [
                                "message" => [
                                    "type" => "string",
                                    "description" => "Devem sempre começar com letras maísculas e terminar com a pontuação correta."
                                ]
                            ],
                            "required" => [
                                "message"
                            ],
                            "additionalProperties" => false
                        ]
                    ]
                ],
                "required" => [
                    "messages"
                ],
                "additionalProperties" => false
            ]
        ]
    ],
    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout may be used to specify the maximum number of seconds to wait
    | for a response. By default, the client will time out after 30 seconds.
    */

    'request_timeout' => env('OPENAI_REQUEST_TIMEOUT', 30),
];
