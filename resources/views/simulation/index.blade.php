@extends('layouts.app', ['title' => __('Simulation')])

@section('admin_title')
    Simulação
@endsection

<link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
@section('content')

    <div class="pt-5 header pt-md-8">
        <div class="container-fluid">
            <div class="header-body">
                <h1 class="mb-3 mt--3">💬 {{__('Simulação Interativa com Inteligência Artificial')}}</h1>
                <span> Simulação de conversa com IA para demonstrar respostas inteligentes em diferentes contextos.</span>
              <div class="pt-2 row align-items-center">
              </div>
            </div>
        </div>
    </div>

    <div id="simulation-1" class="container-fluid ">
        <div class="row">
            <div class="col">
                <div class="border-0 row align-items-center">

                    <div  class="mb-2 text-right col-12">
                        <a href="#" @click="resetAll" class="btn btn-sm btn-primary btn-cleanSimulate">Limpar Conversa </a>
                    </div>

                </div>
                
                
                <div id="simuladorBot" class="mt-2 mb-1 h-96" style="" >
                    <div class="bg-transparent border-0 shadow-none card h-100">
                        <div class="chat_box_header">MENSAGENS</div>
                        <hr class="my-0 horizontal dark">
                        <div class="overflow-auto card-body custom-card h-96">
                            <div class="chat_box_body_loading" v-if="isLoading"> <div class="dot-flashing"></div></div>
                            <div v-for="element in chatMessages" :key="element.id" v-if="chatMessages.length > 0">
                                <div class="chat_box_body_self" v-if="element.role == 'user'"> @{{ element.content[0].text.value }}</div>
                                <div class="chat_box_body_other" v-if="element.role == 'assistant' && !Array.isArray(element.content[0].text)"> @{{ element.content[0].text.value }}</div>
                                <div class="chat_box_body_other" v-if="element.role == 'assistant' && Array.isArray(element.content[0].text)" v-for="subElement in element.content[0].text"> @{{ subElement }}</div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-gray-900 mt--3" style="z-index: 9;position: sticky;">
                    <label for="chat" class="sr-only" >Sua mensagem</label>
                    <div class="flex items-center px-3 py-2 rounded-lg card-footer">

                        <textarea v-on:keydown.enter="sendMessage(txtArea)" v-on:keyup.enter="txtArea = ''" id="txtArea" v-model="txtArea"  rows="1" class="block mx-4 p-2.5 w-full text-sm text-gray-900 rounded-lg card-footer " placeholder="Sua mensagem..."></textarea>
                            <button @click="sendMessage(txtArea)" type="submit" class="inline-flex justify-center p-2 text-blue-600 rounded-full cursor-pointer hover:bg-blue-100 dark:text-blue-500 dark:hover:bg-gray-600 circle-whats">
                            <svg class="w-5 h-5 rotate-90 rtl:-rotate-90" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                <path d="m17.914 18.594-8-18a1 1 0 0 0-1.828 0l-8 18a1 1 0 0 0 1.157 1.376L8 18.281V9a1 1 0 0 1 2 0v9.281l6.758 1.689a1 1 0 0 0 1.156-1.376Z"/>
                            </svg>
                            <span @click="sendMessage(txtArea)" class="sr-only" >Enviar mensagem</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script type="module" >
        // Código VUE 2

        new Vue({
        el: '#simulation-1',
        data: {
            txtArea: '',
            hasThread: false,
            thread_id: null,
            assistent_id: null,
            run_id: null,
            isLoading: false,
            allContacts: [],
            allMessages: [],
            chatMessages: [],
            messageQueue: [],
            isProcessingQueue: false,


        },
        watch:{
            allMessages: function (newMessage, oldMessage) {
                let objDiv = document.getElementById("simuladorBot");
                objDiv.scrollTop = objDiv.scrollHeight;
            }
        },
        mounted(){
        },
        methods: {
            // Funções de tratamento de mensagens
            // Funções de tratamento de mensagens
            messageExistsByValue: function(message, targetMessages) {
                const messageValue = message.id;
                return targetMessages.some(existingMessage => {
                    const existingValue = existingMessage.id;
                    return existingValue === messageValue;
                });
            },


            waitForRun: async function (runId) {
                const self = this;
                let status = 'queued';
                await self.listMessages();
                while (['queued', 'in_progress', 'requires_action', 'failed'].includes(status)) {
                    await new Promise(resolve => setTimeout(resolve, 1500));
                    let params = {
                        "thread_id": self.thread_id,
                        "run_id": self.run_id,
                    }
                    const res = await axios.post('/retrieveRun', params)
                    status = res.data.status;
                    console.warn(status)

                    if(status == 'requires_action'){
                        await self.runTools()
                    }

                }

                if (status === 'completed') {
                    await self.listMessages();
                } else {
                    console.warn('Run falhou ou foi cancelada');
                }
            },
            // Novo método para processar a fila
            processQueue: async function () {
                const self = this;
                if (self.isProcessingQueue) return;
                self.isProcessingQueue = true;


                while (self.messageQueue.length > 0) {
                    // const message = self.messageQueue.shift();

                    const message = self.messageQueue.map(mensagem => mensagem + ';' ).join(' ');


                    self.messageQueue = []
                    self.isLoading = true;

                    if (!self.thread_id) {
                    await self.getContact();
                    await self.createThread(message);
                    } else {
                    await self.createMessage(message);
                    const runId = await self.createRun();
                    await self.waitForRun(runId);
                    }

                    self.isLoading = false;
                }


                self.isProcessingQueue = false;
            },
            resetAll: async function () {
                const self = this
                clearInterval(self.listMessages);
                // Variaveis necessáias para reset total do simulador
                self.hasThread = false
                self.thread_id = null
                self.assistent_id = null
                self.run_id = null
                self.isLoading = false
                self.allMessages = []
                self.chatMessages = []
            },
            listMessages: async function () {
                const self = this;
                const params = { thread_id: self.thread_id };
                try {
                    const response = await axios.post('/listMessages', params);
                    if (response.status === 200) {
                    if (self.allMessages.length !== response.data.length) {
                        self.allMessages = response.data;



                        // Adiciona mensagens de allMessages que não estão em chatMessages
                        self.allMessages.forEach(async allMessage => {
                            if (allMessage.role !== 'user' && !self.messageExistsByValue(allMessage, self.chatMessages)) {
                                // if(allMessage.content[0] == undefined) this.listMessages()
                                let messageActual = allMessage.content[0].text.value
                                if (messageActual.includes('\n')) {
                                    console.log('A mensagem contém uma quebra de linha.');
                                } else {
                                    console.log('A mensagem não contém uma quebra de linha.');
                                    let resposta = await self.sliceResponse(messageActual)

                                    const parsed = JSON.parse(resposta.output[0].content[0].text);
                                    const mensagens = parsed.messages.map(obj => obj.message);

                                    allMessage.content = resposta.output[0].content
                                    allMessage.content[0].text = mensagens
                                    allMessage.content[0].text.value = '\n'


                                    // await self.editMessage(allMessage.content, allMessage.id)

                                    // console.log(resposta.output[0].content)
                                }

                                // SCRIPT PARA MODIFICAR A MENSAGEM NA THREAD PARA CONTINUAR USANDO LIST MESSAGES

                                self.chatMessages.unshift(allMessage);
                            }
                        });
                    }
                    self.isLoading = false;
                    } else {
                    console.warn('Erro ao listar mensagens:', response);
                    }
                } catch (error) {
                    console.error(error);
                }
            },

            createMessage: async function (message) {
                const self = this;
                const params = {
                    thread_id: self.thread_id,
                    message: message,
                    role: 'user'
                };
                await axios.post('/createMessage', params);
            },
            sleep: function (ms) {
                return new Promise(resolve => setTimeout(resolve, ms));
            },

            sendMessage: async function (message) {
                const self = this;
                self.txtArea = '';
                self.messageQueue.push(message);
                // await self.processQueue();
                self.chatMessages.unshift({
                    "id": "",
                    "object": "thread.message",
                    "created_at": "",
                    "assistant_id": null,
                    "thread_id": self.thread_id,
                    "run_id": null,
                    "role": "user",
                    "content": [
                        { "type": "text", "text": { "value": message, "annotations": [] } }
                    ],
                    "attachments": [],
                    "metadata": []
                    }
                )
                self.isLoading = true
                await this.sleep(20000); // sleep for 3.5 seconds
                await self.processQueue();

            },
            runTools: async function () {
                // THIS EVENT SEND MESSAGE FOR THE AI
                const self = this
                let params = {
                    "thread_id": self.thread_id,
                    "run_id": self.run_id,
                }

                await axios.post('/runTools', params)
                .then(function(response) {
                    if (response.status == 200) {
                        // CRIA A THREAD ATUAL
                        console.log(response.data)
                    } else {
                        console.warn('Erro ao tratar a run:'+ JSON.stringify(response))
                    }
                }).catch(function(error) {
                    console.error(error);
                });
            },

            getContact: async function () {
                const self = this
                await axios.get('/getContact')
                .then(async function (response) {
                    // aqui acessamos o corpo da resposta:
                    self.allContacts = response.data
                })
                .catch(function (error) {
                    // aqui temos acesso ao erro, quando alguma coisa inesperada acontece:
                    console.log(error);
                })

            },
            retrieveRun: async function () {
                // THIS EVENT SEND MESSAGE FOR THE AI
                const self = this
                let params = {
                    "thread_id": self.thread_id,
                    "run_id": self.run_id,
                }

                await axios.post('/retrieveRun', params)
                .then(function(response) {
                    if (response.status == 200) {
                        // CRIA A THREAD ATUAL
                        console.log(response.data)
                    } else {
                        console.warn('Erro ao tratar a run:'+ JSON.stringify(response))
                    }
                }).catch(function(error) {
                    console.error(error);
                });
            },

            createRun: async function () {
                const self = this;
                const params = {
                    thread_id: self.thread_id,
                    assistent_id: self.assistent_id
                };
                const response = await axios.post('/createRun', params);
                if (response.status == 200) {
                    self.run_id = response.data.id;
                    return self.run_id;
                } else {
                    console.warn('Erro ao criar run:', response);
                    return null;
                }
            },
            createAssistent: async function () {
                const self = this;
                const response = await axios.get('/createAssistent');
                self.assistent_id = response.data;
            },
            createThread: async function (message) {
                 // THIS EVENT SEND MESSAGE FOR THE AI
                const self = this;
                const params = { message };
                const response = await axios.post('/createThread', params);
                if (response.status == 200) {
                    self.thread_id = response.data;
                    self.hasThread = true;
                    self.isLoading = true;
                    await self.createAssistent();
                    await self.createMessage(message);
                    const runId = await self.createRun();
                    await self.waitForRun(runId);
                } else {
                    console.warn('Erro ao criar thread:', response);
                }
            },
            sliceResponse: async function (message) {
                const self = this;
                const params = {
                    message: message,
                };
                const response = await axios.post('/sliceResponse', params);
                if (response.status == 200) {
                    return response.data
                } else {
                    console.warn('Erro ao criar run:', response);
                    return null;
                }
            },

            editMessage: async function (content,message_id) {
                const self = this;
                const params = {
                    thread_id: self.thread_id,
                    message_id: message_id,
                    content: content
                };
                await axios.post('/editMessage', params);
            },
        }
    })
    </script>

    <style>
        .circle-whats{
            background: #D2B467;
            border-radius: 50%;
            color: #fff;
            position: relative;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .collapse {
            visibility: visible !important;
        }
        .chat_box_body_self {
            padding: 16px 15px;
            float: right;
            border-radius: 25px;
            margin-right: 10px;
            background: #005E54;
            color: white;
            margin: 10px 0;
            clear: both;
            max-width: 75%;
        }
        .chat_box_body_other {
            background: whitesmoke;
            padding: 16px 15px;
            color: #666;
            max-width: 75%;
            float: left;
            margin-left: 10px;
            margin: 10px 0;
                margin-bottom: 10px;
            position: relative;
            margin-bottom: 20px;
            border-radius: 25px;
            clear: both;
        }
        .chat_box_header {
            padding: 20px;
            background: #d2b467;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            text-align: center;
            color: #FFF;
            font-weight: 600;
            letter-spacing: 0.25rem;
        }
        /**
        * ==============================================
        * Dot Flashing
        * ==============================================
        */
        .dot-flashing {
            position: relative;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #9880ff;
            color: #9880ff;
            animation: dot-flashing 1s infinite linear alternate;
            animation-delay: 0.5s;
        }
        .dot-flashing::before, .dot-flashing::after {
            content: "";
            display: inline-block;
            position: absolute;
            top: 0;
        }
        .dot-flashing::before {
            left: -15px;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #9880ff;
            color: #9880ff;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 0s;
        }
        .dot-flashing::after {
            left: 15px;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #9880ff;
            color: #9880ff;
            animation: dot-flashing 1s infinite alternate;
            animation-delay: 1s;
        }

        @keyframes dot-flashing {
            0% {
                background-color: #9880ff;
            }
            50%, 100% {
                background-color: rgba(152, 128, 255, 0.2);
            }
        }
        .chat_box_body_loading {
            background: whitesmoke;
            padding: 16px 15px;
                padding-left: 15px;
            color: #666;
            max-width: 75%;
            float: left;
            margin-left: 10px;
            margin: 10px 0px;
                margin-bottom: 10px;
            margin-bottom: 10px;
            position: relative;
            margin-bottom: 20px;
            border-radius: 5px;
            clear: both;
            width: 50px;
            padding-left: 20px;
        }
        .custom-card{
            /* background: #efe7dd url('https://cloud.githubusercontent.com/assets/398893/15136779/4e765036-1639-11e6-9201-67e728e86f39.jpg') repeat; */
            display: flex;
            flex-direction: column-reverse;
        }
        @media (max-width: 600px) {
            .btn-cleanSimulate {
                display: block;
                padding: 10px;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></>

@endsection
