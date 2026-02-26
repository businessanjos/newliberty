<script>
    "use strict";
    var chatList = null;
    var lastmessagetime = "none";
    var chatMessages = {};
    var pusherConn = null;
    var pusherConnForUpdates = null;
    var channel = null;
    var channelUpdate = null;
    var pusherActiveChat = null;
    var companyID = "<?php echo auth()->user()->company_id; ?>";
    var serverTimezone = "<?php echo config('app.timezone'); ?>";
    var pusherAvailable = false;

    const urlParams = new URLSearchParams(window.location.search);
    let contactId = urlParams.get('contact_id');

    if (contactId && /^\d+$/.test(contactId)) {
        contactId = Number(contactId);
    } else {
        contactId = null;
    }

    var receivedMessageInPusher = function(data) {
        const index = chatList.contacts.findIndex(item => item.id === data.contact.id);
        chatMessages[data.contact.id].push(data.message);

        chatList.contacts[index].last_message = data.message.value;

        setTimeout(() => {
            if ($('#chatMessages')[0] && $('#chatMessages')[0].scrollHeight) {
                $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
            }

        }, 1000);
    }

    /*     var chatListUpdate=function(data){


            if(data.contact!==chatList.activeChat.id){

                window.getChats();
            }else{
                // getChatJS(data.contact)

            }
        } */







    // var getChatJS=function(contact_id){
    //     if(chatMessages[contact_id]){
    //         //Previous messages
    //         chatList.messages=chatMessages[contact_id];
    //     }
    //     axios.get('/api/wpbox/chat/'+contact_id).then(function (response) {
    //         var messages=response.data.data;
    //         messages=messages.reverse();
    //         chatMessages[contact_id]=messages;
    //         chatList.messages=chatMessages[contact_id];
    //     }).catch(function (error) {

    //     });

    //     connectToChannel(contact_id);


    // }


    window.onload = function() {
        //Emojy
        new EmojiPicker({
            trigger: [{

                selector: '#emoji-btn',
                insertInto: [
                    '#message',
                ] // If there is only one '.selector', than it can be used without array

            }],

            closeButton: true,
            specialButtons: 'green' // #008000, rgba(0, 128, 0);
        });

        //VUE Chat list
        Vue.config.devtools = true;

        chatList = new Vue({
            el: '#chatList',
            data: {
                templates: @json($templates),
                replies: @json($replies),
                users: @json($users),
                currentUserID: "{{ auth()->user()->id }}",
                contacts: [],
                userLastMessages: [],
                countAll: 0,
                countMine: 0,
                countUnread: 0,
                countIA: 0,
                all: [],
                activeChat: {},
                messages: [],
                activeMessage: "",
                selectedImage: null,
                selectedFile: null,
                filterText: '',
                filterTemplates: '',
                filterChats: '',
                filterTag: [],
                filterUser: '',
                filterWhastapp: '',
                oldFilterChats: '',
                oldTag: '',
                oldFilterUser: '',
                scrollButton: false,
                oldFilterWhastapp: '',
                mobileChat: window.innerWidth < 768,
                conversationsShown: true,
                nextPageUrl: "{{ route('chat.list') }}",
                tab: "",
                isLoadingChats: false,
                activeFollowUp: null,
                tagArray: [],
                tagsConversationsArray: [],
                companiesTags: [],
                companiesCountries: [],
                activeChatId: null,
                newContact: {
                    name: '',
                    phone: '',
                    country_id: '',
                    is_oficial: '0'
                },
                companiesUsers: [],
                kanbanLists: [],
                kanbanColumnLists: [],
                niche: null,
                contactKanbanStatus: null,
                contactKanbanColumnStatus: null,
                mediaRecorder: null,
                audioChunks: [],
                isRecording: false,
                isTyping: false,
                stream: null,
                sendOnStop: true,
                hasEmoji: false,
                channels: [{
                        name: '💬 WhatsApp Oficial',
                        value: 1,
                        icon: 'fab fa-whatsapp'
                    },
                    {
                        name: '🤖 WhatsApp Web',
                        value: 0,
                        icon: 'fab fa-whatsapp'
                    },
                ],
                filterWhastapp: '',
                quickMessages: [],
                replyMessage: null,
                notificationAudio: null,
                lastMessageIds: {},
                shakingContacts: {},
                loadingContact: false,
                isEditing: false,
                originalName: '',
            },
            errorCaptured(err, component, info) {
                console.error('An error occurred:', err);
                console.error('Component in which error occurred:', component);
                console.error('Additional information:', info);
                return false; // this ensures that we still get the default behavior
            },
            computed: {
                activeFollowUp: {
                    get() {
                        return this.activeChat.active_followup == 1
                    },
                    set(value) {
                        this.activeChat.active_followup = value ? 1 : 0
                    }
                },
                isDarkMode() {
                    return localStorage.getItem('theme') === 'dark';
                },
                filteredTags() {
                    const self = this;
                    return self.companiesTags.filter(tag =>
                        !self.tagArray.some(t => t.id === tag.id)
                    );
                },
                filteredReplies() {
                    const filterText = this.filterText.toLowerCase();
                    return this.replies.filter(item => item.name.toLowerCase().includes(filterText));
                },
                filteredTemplates() {
                    const filterTemplates = this.filterTemplates.toLowerCase();
                    return this.templates.filter(item => item.name.toLowerCase().includes(filterTemplates));
                },
                newCount() {
                    return this.all.filter(contact => contact.is_last_message_by_contact).length;
                },
                mineCount() {
                    return this.all.filter(contact => contact.user_id == this.currentUserID).length;
                },
                allCount() {
                    return this.all.length;
                },
                activeAssignUser() {
                    return this.activeChat.user_id == null || this.activeChat.user_id == 0;
                },
                formatedPhone() {
                    if (!this.activeChat.phone) return '';

                    // Extrai apenas a parte antes do @
                    const phoneParts = this.activeChat.phone.split('@')[0];

                    // Remove tudo que não for número
                    let cleanPhone = phoneParts.replace(/\D/g, '');

                    // Pega o DDI do país do contato

                    const ddi = this.activeChat.country?.phone_code;

                    // Remove o DDI completo baseado no tamanho

                    if (cleanPhone.startsWith(ddi)) {
                        cleanPhone = cleanPhone.substring(ddi.length);
                    }


                    // Se não tiver DDD suficiente, retorna como está
                    if (cleanPhone.length < 2) {
                        return cleanPhone;
                    }

                    // Extrai DDD (2 primeiros dígitos) e número
                    const ddd = cleanPhone.substring(0, 2);
                    const number = cleanPhone.substring(2);

                    // Formata conforme tamanho
                    if (number.length === 9) {

                        return `(${ddd}) ${number.substring(0, 5)}-${number.substring(5)}`;
                    } else if (number.length === 8) {

                        return `(${ddd}) ${number.substring(0, 4)}-${number.substring(4)}`;
                    }
                    return `(${ddd}) ${number}`;
                },

            },
            watch: {
                filterChats(search) {
                    this.isLoadingChats = true;
                    this.getChats(this.tab)
                },
                filterTag(val) {

                    if (JSON.stringify($(this.$refs.tagsSelect).val()) !== JSON.stringify(val)) {
                        $(this.$refs.tagsSelect).val(val).trigger('change.select2');
                    }

                    this.isLoadingChats = true;
                    this.getChats(this.tab);
                },
                filterUser(userId) {
                    this.isLoadingChats = true;
                    this.getChats(this.tab);
                },
                activeMessage(newVal) {
                    this.checkTyping();
                }
            },

            methods: {
                setReply(message) {
                    this.replyMessage = message;
                    this.$nextTick(() => {
                        const el = document.getElementById('messageInputId');
                        if (el) el.focus();
                    });
                },
                cancelReply() {
                    this.replyMessage = null;
                },

                scrollToMessage(messageId) {
                    if (!messageId) return;

                    // Procuramos o elemento pelo ID (precisamos adicionar o ID no HTML das mensagens)
                    const element = document.getElementById('msg-' + messageId);

                    if (element) {
                        // Scroll suave até o elemento
                        element.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });

                        // Adiciona uma classe de destaque temporária (efeito flash)
                        element.classList.add('highlight-message');

                        // Remove a classe após 2 segundos
                        setTimeout(() => {
                            element.classList.remove('highlight-message');
                        }, 2000);
                    } else {
                        console.warn("Mensagem original não encontrada na tela atual.");
                    }
                },
                toggleRecording() {
                    if (!this.isRecording) {
                        this.startRecording();
                    } else {
                        this.stopRecording();
                    }
                },
                async getPermission() {
                    const result = await navigator.permissions.query({
                        name: 'microphone'
                    })
                    if (result.state == "granted") {
                        return;
                    }

                    if (result.state == "prompt") {
                        const stream = await navigator.mediaDevices.getUserMedia({
                            audio: true
                        });
                        window.location.reload(true);
                    }
                },
                openQuickMessages() {

                    axios.get('/api/wpbox/quickmessages', {
                            params: {
                                contact_id: this.activeChatId
                            }
                        })
                        .then(response => {
                            this.quickMessages = response.data.data;

                        })
                        .catch(error => {
                            console.error('Erro ao carregar mensagens rápidas:', error);
                        });
                },

                selectAndSendQuickMessage(message) {
                    const contactId = this.activeChatId;
                    const payload = {
                        message: message
                    };

                    axios.post(`/api/wpbox/sendquickmessage/${contactId}`, payload)
                        .then(response => {
                            if (response.data.status) {
                                this.messages.push(response.data.message);

                                const modalEl = document.getElementById('quickMessagesModal');
                                const modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();

                                this.activeMessage = '';

                                if (this.scrollToBottom) this.scrollToBottom();
                                this.showToast('Mensagem enviada com sucesso!', 'success');
                            } else {
                                this.showToast(response.data.errMsg ||
                                    'Erro ao enviar a mensagem rápida.', 'danger');
                            }
                        })
                        .catch(error => {
                            console.error('Erro ao enviar mensagem rápida:', error);
                            this.showToast('Erro ao enviar mensagem rápida.', 'danger');
                        });
                },
                showToast(message, type = 'info') {
                    const toastContainer = document.getElementById('toastContainer');
                    if (!toastContainer) return;

                    const toastEl = document.createElement('div');
                    toastEl.className = `toast align-items-center text-bg-${type} border-0`;
                    toastEl.role = 'alert';
                    toastEl.ariaLive = 'assertive';
                    toastEl.ariaAtomic = 'true';
                    toastEl.innerHTML = `
                        <div class="d-flex">
                            <div class="toast-body">${message}</div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    `;

                    toastContainer.appendChild(toastEl);

                    const toast = new bootstrap.Toast(toastEl);
                    toast.show();

                    toastEl.addEventListener('hidden.bs.toast', () => {
                        toastEl.remove();
                    });
                },
                async getFileExtension(url) {
                    try {
                        const parts = url.split('?')[0].split('#')[0].split('.');
                        return parts.length > 1 ? parts.pop() : 'Documento';
                    } catch {
                        return 'Documento';
                    }
                },
                async startRecording() {
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({
                            audio: true
                        });
                        this.stream = stream;
                        this.mediaRecorder = await new MediaRecorder(this.stream);
                        this.audioChunks = [];
                        this.sendOnStop = true; // <<< ao iniciar, assume que vai enviar

                        this.mediaRecorder.ondataavailable = (event) => {
                            if (event.data.size > 0) {
                                this.audioChunks.push(event.data);
                            }
                        };

                        this.mediaRecorder.onstop = () => {
                            // sempre parar o stream
                            if (this.stream) {
                                this.stream = null;
                            }
                            // só envia se não cancelou
                            if (this.sendOnStop && this.audioChunks.length > 0) {
                                let isSafari = /^((?!chrome|android).)*safari/i.test(navigator
                                    .userAgent);
                                let audioBlob;
                                if (isSafari) {
                                    audioBlob = new Blob(this.audioChunks, {
                                        type: 'audio/mp4'
                                    });
                                } else {
                                    audioBlob = new Blob(this.audioChunks, {
                                        type: 'audio/webm;codecs=opus'
                                    });
                                }
                                this.sendAudio(audioBlob);
                            }

                            this.audioChunks = [];
                        };

                        this.mediaRecorder.start();
                        this.isRecording = true;
                    } catch (error) {
                        alert("Erro ao acessar o microfone: " + error);
                    }
                },
                stopRecording() {
                    if (this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                        this.sendOnStop = true;
                        this.mediaRecorder.stop();
                    }
                    this.isRecording = false;

                },
                async sendAudio(audioBlob) {
                    const formData = new FormData();
                    let isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);
                    if (isSafari) {
                        formData.append('audio', audioBlob, 'gravacao.mp4');
                    } else {
                        formData.append('audio', audioBlob, 'gravacao.webm');
                    }
                    console.log(audioBlob);
                    try {
                        await axios.post('/api/wpbox/sendaudio/' + chatList.activeChat.id, formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        });

                    } catch (err) {
                        this.showToast(err.response.data.message || 'Erro ao envia o audio.', 'danger');
                    }
                },
                async checkTyping() {
                    this.isTyping = this.activeMessage.length > 0;
                    // Detecção de emoji
                    const emojiRegex = /(\p{Emoji_Presentation}|\p{Emoji}\uFE0F)/gu;
                    this.hasEmoji = emojiRegex.test(this.activeMessage);
                },

                cancelRecording() {
                    if (this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                        this.sendOnStop = false; // <<< cancela envio
                        this.mediaRecorder.stop();
                    }
                    this.isRecording = false;
                    this.audioChunks = [];
                },

                initPusher: function() {
                    if (typeof Pusher !== 'undefined') {
                        // The variable is defined
                        // You can safely use it here
                        Pusher.logToConsole = false;

                        pusherConn = new Pusher(PUSHER_APP_KEY, {
                            cluster: PUSHER_APP_CLUSTER
                        });
                        pusherAvailable = true;

                        pusherConnForUpdates = new Pusher(PUSHER_APP_KEY, {
                            cluster: PUSHER_APP_CLUSTER
                        });

                        //Bind to new chat list update
                        channelUpdate = pusherConnForUpdates.subscribe('chatupdate.' + companyID);
                        var t = this;
                        channelUpdate.bind('general', function(data) {
                            t.getNewChat(data.contact);
                        })

                    } else {
                        // Pusher
                        js.notify(
                            "Error: Pusher is not defined. Chat will not load new messages. Please check documentation",
                            "danger");
                    }
                },
                connectToChannel: function(chatID) {
                    if (pusherActiveChat != chatID && pusherAvailable) {
                        if (channel != null) {
                            //Change chat, release old one
                            channel.unsubscribe();
                            channel.unbind('general', receivedMessageInPusher);
                        }
                        //Set active chat
                        pusherActiveChat = chatID;

                        //Bind to new chat
                        channel = pusherConn.subscribe('chat.' + chatID);
                        channel.bind('general', receivedMessageInPusher);



                    } else {
                        //Same chat, no changes
                    }
                },
                mineMessages: function() {
                    this.getChats("mine")
                },
                allMessages: function() {
                    this.getChats("all")

                },
                iaMessages: function() {
                    this.getChats("ia")
                },
                unreadMessages: function() {
                    this.getChats("unread")
                },

                filterContacts() {
                    const index = this.contacts.findIndex(item => item.id === chatList.activeChat.id);
                    if (index !== -1) {
                        chatList.contacts[index].name = chatList.contacts[index].name + " ";
                        chatList.contacts[index].isActive = true;
                    }

                    if (this.tab == "all") {
                        this.contacts = this.all;
                    } else if (this.tab == "mine") {
                        this.contacts = this.all.filter(contact => contact.user_id == this
                            .currentUserID);
                    } else if (this.tab == "new") {
                        this.contacts = this.all.filter(contact => contact.is_last_message_by_contact);
                    } else if (this.tab == "unread") {
                        this.contacts = this.all.filter(contact => contact.read_message == 0);
                    }

                },
                formatIt: function(message) {

                    const linkRegex = /https?:\/\/[^\s/$.?#].[^\s]*/g;

                    // Replace links with placeholders for rendering
                    const replacedText = message.replace(linkRegex,
                        '<a href="$&" target="_blank" class="text-bold">$&</a>');

                    return replacedText;
                },
                getAssignedUser: function(contact) {
                    if (contact.user_id) {
                        const user = Object.keys(this.users).find(user => user == contact.user_id);
                        return this.users[user] ? this.users[user] : '-';
                    }
                    return 'Inteligência Artificial';
                },
                assignUser: function(user_id, contact_id) {
                    axios.post('/api/wpbox/assign/' + contact_id, {
                        user_id: user_id
                    }).then(function(response) {
                        if (response.data.status) {

                            chatList.activeChat.user_id = user_id;

                            const indexUpdate = chatList.all.findIndex(item => item.id ==
                                contact_id);
                            if (indexUpdate !== -1) {
                                chatList.all[indexUpdate].user_id = user_id;
                            }
                            chatList.filterContacts();
                        } else {
                            js.notify(response.data.errMsg, "danger");
                        }
                    }).catch(function(error) {});
                },
                async loadContactKanbanStatus(contactId) {
                    try {
                        const res = await axios.get(`api/wpbox/contact/${contactId}/kanban-status`);
                        this.contactKanbanStatus = res.data.data?.list_id || null;
                    } catch (e) {
                        this.contactKanbanStatus = null;
                    }
                },

                async loadContactColumnKanbanStatus(contactId) {
                    try {
                        const res = await axios.get(
                            `api/wpbox/contact/${contactId}/kanban-column-status`);
                        this.contactKanbanColumnStatus = res.data.data?.kanban_column_id || null;
                    } catch (e) {
                        this.contactKanbanColumnStatus = null;
                    }
                },

                async setKanbanStatus(listId, contactId) {
                    const res = await axios.post(`api/wpbox/setkanbanstatus/${contactId}`, {
                        kanbanStatus: listId
                    });
                    this.contactKanbanStatus = res.data.data?.list_id || listId;
                },
                async setChannel(listId, contactId) {
                    try {
                        const res = await axios.post(`api/wpbox/setchannel/${contactId}`, {
                            channel: listId
                        });
                        this.showToast('Canal alterado com sucesso!', 'success');
                        this.activeChat.is_oficial = res.data.data?.list_id || listId;
                    } catch (error) {
                        alert("Erro ao alterar o canal.");
                        console.error(error);
                    }
                },
                async setKanbanColumnStatus(listId, contactId) {
                    const res = await axios.post(`api/wpbox/setkanban-column-status/${contactId}`, {
                        kanbanColumnStatus: listId
                    });
                    this.contactKanbanColumnStatus = res.data.data?.list_id || listId;
                },
                setActiveFollowUp: function(contact_id) {
                    axios.post('/api/wpbox/activeFollowUp/' + contact_id, {
                        activeFollowUp: this.activeFollowUp ? 1 : 0
                    }).then(function(response) {

                    }).catch(function(error) {});
                },
                getTag: async function(contact_id) {
                    if (contact_id === undefined) {
                        return;
                    }
                    try {
                        const response = await axios.get('/api/wpbox/gettag/' + contact_id);
                        this.tagArray = response.data.data;
                        this.tagConversationsArray = response.data.tagsConversations;
                    } catch (error) {
                        console.error(error);
                    }
                },
                createTag: async function(contactId, tag_id) {
                    try {
                        await axios.post('/api/wpbox/createtag', {
                            contact_id: contactId,
                            tag_id: tag_id
                        });
                        await this.getTag(contactId);

                        const contactIndex = this.contacts.findIndex(c => c.id === contactId);
                        if (contactIndex !== -1) {
                            this.contacts[contactIndex].tags = this.tagArray.map(tag => tag.id).join(
                                ',');
                        }
                    } catch (error) {
                        console.error(error);
                    }
                },
                createContact: async function() {
                    try {
                        // Envia os dados do formulário como segundo argumento do post
                        const response = await axios.post('/api/wpbox/createContact', this.newContact);

                        // Opcional: Fechar o modal
                        var myModalEl = document.getElementById('createContactModal');
                        var modal = bootstrap.Modal.getInstance(myModalEl);
                        modal.hide();

                        this.newContact = {
                            name: '',
                            phone: '',
                            country_id: '',
                            is_oficial: '0'
                        };

                        const contactId = response.data.contact.id;

                        // Redireciona para a URL desejada com o contact_id
                        window.location.href = `/chat?contact_id=${contactId}`;

                    } catch (error) {
                        // Erro!
                        if (error.response && error.response.data) {
                            // Exibe a mensagem de erro vinda do Laravel
                            alert('Erro: ' + (error.response.data.error || error.response.data
                                .message));
                        } else {
                            console.error(error);
                            alert('Ocorreu um erro inesperado.');
                        }
                    }
                },
                removeTag: async function(contactId, tag_id) {
                    try {
                        await axios.post('/api/wpbox/removetag', {
                            contact_id: contactId,
                            tag_id: tag_id
                        });
                        await this.getTag(contactId);

                        const contactIndex = this.contacts.findIndex(c => c.id === contactId);
                        if (contactIndex !== -1) {
                            this.contacts[contactIndex].tags = this.tagArray.map(tag => tag.id).join(
                                ',');
                        }
                    } catch (error) {
                        console.error(error);
                    }
                },
                getAllTags: async function() {
                    try {
                        const response = await axios.get('/api/wpbox/getalltagsbycompany');
                        this.companiesTags = response.data.data;
                    } catch (error) {
                        console.error(error);
                    }
                },
                getAllCountriesOnClick: function() {
                    if (this.companiesCountries.length === 0) {
                        this.getAllCountries();
                    }
                },
                getAllCountries: async function() {
                    try {
                        const response = await axios.get('/api/wpbox/getallcountries');
                        this.companiesCountries = response.data.data;
                    } catch (error) {
                        console.error(error);
                    }
                },
                getAllUsers: async function() {
                    try {
                        const response = await axios.get('/api/wpbox/getallusersbycompany');
                        this.companiesUsers = response.data.data;

                    } catch (error) {
                        console.error(error);
                    }
                },
                channelsWhatsapp() {
                    return this.channels['whatsapp Oficial', 'whatsapp Web'];
                },
                setKanbanStatus(listId, contactId) {
                    axios.post(`/api/wpbox/setkanbanstatus/${contactId}`, {
                        kanbanStatus: listId
                    }).then(() => {
                        this.contactKanbanStatus = listId;
                    });
                },
                setKanbanColumnStatus(listId, contactId) {
                    axios.post(`/api/wpbox/setkanban-column-status/${contactId}`, {
                        kanbanColumnStatus: listId
                    }).then(() => {
                        this.contactKanbanColumnStatus = listId;
                    });
                },
                getReplyNotification(contact) {
                    var timeSinceLastClientReply = moment.tz(contact.last_client_reply_at,
                            serverTimezone)
                        .add(24, 'hours');
                    const minutesDifference = timeSinceLastClientReply.diff(moment.now(), 'minutes');
                    var statusOfReply = {
                        "class": "bg-danger",
                        "text": "{{ __('You can no longer reply') }}!"
                    };
                    if (minutesDifference > 0) {
                        if (minutesDifference > 60) {
                            statusOfReply.class = "badge-success";
                            statusOfReply.text = moment.duration(minutesDifference, 'minutes')
                                .humanize();
                        } else {
                            statusOfReply.class = "badge-warning";
                            statusOfReply.text = moment.duration(minutesDifference, 'minutes')
                                .humanize();
                        }
                        statusOfReply.text += " {{ __('left to reply') }}";
                    }
                    return statusOfReply;
                },
                async setCurrentChat(contact_id) {
                    try {
                        if (this.mobileChat) {
                            this.conversationsShown = false;
                        }

                        this.activeChatId = contact_id;

                        const index = this.all.findIndex(item => item && item.id === contact_id);
                        let contact = null;
                        if (index !== -1) {
                            contact = this.all[index];
                            this.activeChat = this.all[index];
                        } else {
                            console.warn('Contato não encontrado:', contact_id);
                            return;
                        }
                        if (!contact) return;
                        await axios.post(`/api/wpbox/read/${contact_id}`);

                        await this.getChat(contact_id);
                        await this.getTag(contact_id);
                        this.scrollToBottomOfChat();
                        await this.loadContactKanbanStatus(contact_id);
                        await this.loadContactColumnKanbanStatus(contact_id);

                    } catch (error) {
                        console.error('Erro em setCurrentChat:', error);
                    }
                },
                getChats: async function(tab) {
                    if (this.tab != tab || (this.filterChats != this.oldFilterChats) || (this
                            .filterTag != this.oldTag) || (this.filterUser != this.oldFilterUser) || (
                            this.filterWhastapp != this.oldFilterWhastapp)) {
                        this.nextPageUrl = "{{ route('chat.list') }}"
                    }

                    let response = await axios.get(
                        this.nextPageUrl, {
                            params: {
                                chats: tab,
                                search: this.filterChats,
                                tag: this.filterTag,
                                user_id: this.filterUser,
                                whatsapp: this.filterWhastapp
                            }
                        }
                    )

                    this.nextPageUrl = response.data.data.next_page_url;

                    this.countAll = response.data.countAll;
                    this.countIA = response.data.countIA;
                    this.countMine = response.data.countMine;
                    this.countUnread = response.data.countUnread;

                    if (response.data.status) {
                        if (this.tab != tab || (this.filterChats != this.oldFilterChats) || (this
                                .filterTag != this.oldTag) || (this.filterUser != this.oldFilterUser) ||
                            (this.filterWhastapp != this.oldFilterWhastapp)) {
                            this.contacts = response.data.data.data;

                            this.all = response.data.data.data;
                            this.tab = tab;
                            this.oldFilterChats = this.filterChats;
                            this.oldTag = this.filterTag;
                            this.oldFilterUser = this.filterUser;
                            this.oldFilterWhastapp = this.filterWhastapp;
                        } else {
                            response.data.data.data.forEach(newContact => {
                                const index = this.contacts.findIndex(c => c.id === newContact
                                    .id);
                                if (index !== -1) {
                                    this.contacts[index] = newContact;
                                    this.all[index] = newContact;
                                } else {
                                    this.contacts.push(newContact);
                                }
                            });
                        }

                        if (this.activeChat && this.activeChat.id && this.contacts.length > 0) {
                            const index = this.contacts.findIndex(item => item.id === this.activeChat
                                .id);
                            if (index !== -1) {
                                this.contacts[index].name = this.contacts[index].name + " ";
                                this.contacts[index].isActive = true;
                            }
                        }
                    }
                    this.isLoadingChats = false;
                },
                getNewChat: async function(contact_id) {
                    let nextPageURl = '/api/wpbox/chat/' + contact_id;

                    chatMessages[contact_id] = {
                        "messages": [],
                        "nextPageUrl": nextPageURl
                    };

                    let response = await axios.get(chatMessages[contact_id].nextPageUrl)
                    let messages = response.data.data.data;
                    chatMessages[contact_id].nextPageUrl = response.data.data.next_page_url;

                    messages = messages.reverse();

                    chatMessages[contact_id].messages = messages;
                    if (!response.data.status || !response.data.contact) {
                        console.warn('Acesso negado ou contato não encontrado para o ID:', contact_id);
                        return;
                    }

                    const lastMessage = messages[messages.length - 1];

                    if (lastMessage && this.activeChat.id != contact_id) {
                        const isLeadMessage =
                            lastMessage.is_message_by_contact === 1 &&
                            lastMessage.message_type === 1;
                        const notification = response.data.notification;
                        if (
                            isLeadMessage &&
                            this.lastMessageIds[contact_id] !== lastMessage.id &&
                            notification == true
                        ) {

                            this.playNotification();
                            this.lastMessageIds[contact_id] = lastMessage.id;
                            this.$set(this.shakingContacts, contact_id, true);

                            setTimeout(() => {
                                this.$set(this.shakingContacts, contact_id, false);
                            }, 400);
                        }
                    }

                    const contactIndex = this.contacts.findIndex(
                        contact => contact && contact.id === contact_id
                    );

                    if (this.activeChat.id == contact_id) {
                        this.messages = chatMessages[contact_id].messages;
                        const updatedContact = this.contacts.splice(contactIndex, 1)[0];
                        this.contacts.unshift(response.data.contact);
                        return;
                    }

                    if (contactIndex !== -1 && this.activeChat.id != contact_id) {
                        const updatedContact = this.contacts.splice(contactIndex, 1)[0];
                    }

                    if (this.tab == "all") {
                        this.contacts.unshift(response.data.contact);
                    }

                    if (this.tab == "mine" && response.data.contact.user_id == this.currentUserID) {
                        this.contacts.unshift(response.data.contact);
                    }

                    if (this.tab == "ia" && !response.data.contact.user_id) {
                        this.contacts.unshift(response.data.contact);
                    }

                    if (this.tab == "unread" && response.data.contact.read_message === 0) {
                        this.contacts.unshift(response.data.contact);
                    }

                },
                playNotification() {
                    if (this.notificationAudio) {
                        this.notificationAudio.currentTime = 0;
                        this.notificationAudio.play().catch(() => {});
                    }
                },
                async handleSaveAndOpen(message) {
                    this.loadingContact = true;

                    let fullPhone = message.footer_text;
                    const name = message.header_text;

                    let countryId = 29;
                    let phoneToSend = fullPhone;

                    if (fullPhone.startsWith('55') && fullPhone.length > 10) {
                        phoneToSend = fullPhone.substring(2);
                        countryId = 29;
                    }

                    try {
                        // Tenta criar
                        const response = await axios.post('/api/wpbox/createContact', {
                            name,
                            phone: phoneToSend,
                            country_id: countryId,
                            is_oficial: 1
                        });

                        const newContact = response.data.contact;
                        this.openChat(newContact.id);

                    } catch (error) {

                        if (error.response && error.response.status === 409) {
                            const existingId = error.response.data?.contact_id;

                            if (existingId) {
                                this.openChat(existingId);
                                return;
                            }
                        }

                        console.error(error);
                        this.$toast?.error?.('Erro ao abrir conversa.');

                    } finally {
                        this.loadingContact = false;
                    }
                },

                openChat(contactId) {
                    window.location.href = `/chat?contact_id=${contactId}`;
                },
                getTagColor: function(tagId) {
                    let color = this.companiesTags.find((e) => e.id == tagId).color;
                    return color
                },
                getTagName: function(tagId) {
                    let name = this.companiesTags.find((e) => e.id == tagId).name;
                    return name
                },
                getChat: async function(contact_id) {
                    let nextPageURl = '/api/wpbox/chat/' + contact_id;

                    this.messages = [];
                    chatMessages[contact_id] = {
                        "messages": [],
                        "nextPageUrl": nextPageURl,
                        "isLoading": true
                    };

                    this.$nextTick(() => {
                        const spinner = document.querySelector('.spinner-grow');
                        const loader = document.querySelector('.loader');
                        if (spinner) spinner.style.display = 'flex';
                        if (loader) loader.style.display = 'flex';
                    });

                    let response = await axios.get(chatMessages[contact_id].nextPageUrl)
                    this.activeFollowUp = response.data.contact.active_followup == 1;
                    let messages = response.data.data.data;
                    chatMessages[contact_id].nextPageUrl = response.data.data.next_page_url;

                    messages = messages.reverse();

                    chatMessages[contact_id].messages = messages;
                    this.messages = chatMessages[contact_id].messages;
                    chatMessages[contact_id].isLoading = false;

                    let index = this.contacts.findIndex(contact => contact && contact.id ===
                        contact_id);

                    if (index !== -1) {
                        this.contacts[index].read_message = true;
                    }

                    this.connectToChannel(contact_id);

                    this.$nextTick(() => {
                        const spinner = document.querySelector('.spinner-grow');
                        const loader = document.querySelector('.loader');
                        if (spinner) spinner.style.display = 'none';
                        if (loader) loader.style.display = 'none';
                    });

                    this.$nextTick(() => {
                        const section = this.$refs.endChat;
                        if (section) {
                            section.scrollIntoView();
                        }
                    });

                },

                handleScroll: function(event) {
                    const el = event.target;

                    if (el.scrollTop < 5) {
                        this.fetchHistory();
                    }

                    const distanceFromBottom = el.scrollHeight - el.scrollTop - el.clientHeight;
                    this.scrollButton = distanceFromBottom > 150 && el.scrollHeight > el.clientHeight;

                    
                },

                scrollToBottom: function() {
                    const container = this.$refs.scrollableDiv;
                    if (container) {
                        container.scrollTo({
                            top: container.scrollHeight,
                            behavior: 'smooth'
                            
                        });
                        this.scrollButton = false;
                    }
                },


                fetchHistory: async function() {
                    if (this.$refs.scrollableDiv.scrollTop == 0) {
                        let currentId = this.activeChat.id;

                        // Verifica se já está carregando ou se não há mais páginas
                        if (chatMessages[currentId].isLoading || !chatMessages[currentId].nextPageUrl) {
                            return;
                        }

                        chatMessages[currentId].isLoading = true;
                        var initialHeight = this.$refs.scrollableDiv.scrollHeight;
                        let nextPageURl = chatMessages[currentId].nextPageUrl;

                        this.$nextTick(() => {
                            const spinner = document.querySelector('.spinner-grow');
                            const loader = document.querySelector('.loader');
                            if (spinner) spinner.style.display = 'flex';
                            if (loader) loader.style.display = 'flex';
                        });

                        try {
                            let response = await axios.get(nextPageURl);
                            let messages = response.data.data.data;
                            nextPageURl = response.data.data.next_page_url;

                            messages = messages.reverse();

                            chatMessages[currentId].messages = messages.concat(chatMessages[currentId]
                                .messages);
                            chatMessages[currentId].nextPageUrl = nextPageURl;
                            this.messages = chatMessages[currentId].messages;

                            var vm = this;
                            vm.$nextTick(() => {
                                vm.$refs.scrollableDiv.scrollTop = vm.$refs.scrollableDiv
                                    .scrollHeight - initialHeight;
                            });
                        } catch (error) {
                            console.error('Erro ao carregar histórico:', error);
                        } finally {
                            chatMessages[currentId].isLoading = false;
                            this.$nextTick(() => {
                                const spinner = document.querySelector('.spinner-grow');
                                const loader = document.querySelector('.loader');
                                if (spinner) spinner.style.display = 'none';
                                if (loader) loader.style.display = 'none';
                            });
                        }
                    }
                },
                momentIt: function(date) {
                    return moment.tz(date, serverTimezone).fromNow();
                },
                momentHM: function(date) {
                    return moment.tz(date, serverTimezone).format('HH:mm');;
                },
                momentDay: function(date) {
                    return moment.tz(date, serverTimezone).format('dddd, D MMM, YYYY');
                },
                scrollToBottomOfChat: function() {
                    let teste = this;
                    setTimeout((teste) => {
                        const section = this.$refs.endChat;
                        if (section) {
                            section.scrollIntoView({
                                // behavior: 'smooth'
                            });
                        }
                    }, 1000)
                },
                parseJSON: function(jsonString) {
                    if (jsonString == null || jsonString == "") {
                        return [];
                    }
                    return JSON.parse(jsonString);
                },
                setMessage(message) {
                    this.$bvModal.hide('modal-replies');
                    message = message.replace("\{\{name\}\}", this.activeChat.name);
                    message = message.replace("\{\{phone\}\}", this.activeChat.phone);
                    this.activeMessage = message;
                },
                setVueMessage(message) {
                    this.activeMessage = this.activeMessage + message;
                },
                sendChatMessage() {
                    var message = this.activeMessage;
                    this.activeMessage = "";
                    this.isTyping = false;

                    axios.post('/api/wpbox/send/' + chatList.activeChat.id, {
                        message: message,
                        reply_to_message_id: this.replyMessage ? this.replyMessage.id : null

                    }).then((response) => {
                        if (response.data.status) {
                            lastmessagetime = response.data.messagetime;
                            this.cancelReply();

                        } else {
                            js.notify(response.data.errMsg, "danger");
                        }
                    }).catch(function(error) {

                    });

                },
                showConversations() {
                    const indexRemove = this.contacts.findIndex(item => item.id === this.activeChat.id);
                    if (indexRemove !== -1) {
                        this.contacts[indexRemove].name = this.contacts[indexRemove].name + " ";
                        this.$set(this.contacts[indexRemove], 'isActive', false);
                    }
                    this.activeChat = {};
                    this.conversationsShown = true;
                },
                openImageSelector() {
                    // Trigger the file input click event
                    this.$refs.imageInput.click();
                },
                openFileSelector() {
                    // Trigger the file input click event
                    this.$refs.fileInput.click();
                },
                async handleImageChange(event) {
                    // Get the selected image file
                    this.selectedImage = event.target.files[0];

                    if (!this.selectedImage) {
                        alert('Please select an image first.');
                        return;
                    } else {
                        // Create a FormData object to send the image to the API
                        const formData = new FormData();
                        formData.append('image', this.selectedImage);
                        formData.append('reply_to_message_id', this.replyMessage ? this.replyMessage
                            .id : null);
                        try {
                            await axios.post('/api/wpbox/sendimage/' + chatList.activeChat.id,
                                formData);
                            this.cancelReply();
                        } catch (error) {
                            this.showToast(error.response.data.message || 'Erro ao enviar a mídia.',
                                'danger');
                        }
                    }
                },
                async handleFileChange(event) {
                    // Get the selected file
                    this.selectedFile = event.target.files[0];

                    if (!this.selectedFile) {
                        alert('Please select a file first.');
                        return;
                    } else {
                        // Create a FormData object to send the image to the API
                        const formData = new FormData();
                        formData.append('file', this.selectedFile);
                        formData.append('reply_to_message_id', this.replyMessage ? this.replyMessage
                            .id : null);
                        try {
                            await axios.post('/api/wpbox/sendfile/' + chatList.activeChat.id, formData);
                            this.cancelReply();
                        } catch (error) {
                            this.showToast(error.response.data.message || 'Erro ao enviar a mídia.',
                                'danger');
                        }
                    }
                },
                filterByTag(tagId) {
                    this.filterTag = tagId;
                },
                enableEdit() {
                    this.originalName = this.activeChat.name; // Salva backup
                    this.isEditing = true;

                    // Foca no input automaticamente após o Vue renderizá-lo
                    this.$nextTick(() => {
                        if (this.$refs.nameInput) {
                            this.$refs.nameInput.focus();
                        }
                    });
                },
                saveEdit() {
                    if (this.isEditing === false) return; // Evita disparo duplo (enter + blur)
                    this.isEditing = false;
                    axios.put(`/api/wpbox/chats/${this.activeChat.id}/update-name`, {
                            name: this.activeChat.name
                        })
                        .then(response => {
                            this.showToast('Nome salvo com sucesso!', 'success');
                        })
                        .catch(error => {
                            // Erro: Reverte para o nome original e avisa o usuário
                            this.activeChat.name = this.originalName;
                            alert("Erro ao salvar o nome. Tente novamente.");
                            console.error(error);
                        });
                    console.log('Nome salvo:', this.activeChat.name);
                },
                cancelEdit() {
                    this.activeChat.name = this.originalName; // Restaura o nome
                    this.isEditing = false;
                },

            },
            async mounted() {
                const vm = this; // Referência ao Vue para usar dentro do jQuery
                const $select = $(this.$refs.tagsSelect); // Pega o elemento pelo ref

                // 1. Inicializa com as suas configurações
                $select.select2({
                    width: '100%',
                    allowClear: true,
                    placeholder: "Selecione etiquetas"
                });

                // 2. Seu código de correção do Z-Index
                $select.on('select2:open', function() {
                    $('.select2-dropdown').css('z-index', 9999);
                });

                // 3. O "Pulo do Gato": Sincronizar Select2 -> Vue
                $select.on('change', function() {
                    // Pega o valor (que será um array ex: ['1', '5']) e joga no Vue
                    vm.filterTag = $(this).val();
                });
                window.vueApp = this;
                // Forçar verificação inicial
                this.checkTyping();
                this.initPusher();
                this.getAllTags();
                this.getAllUsers();
                await this.getChats("all");
                this.getPermission();

                if (contactId) {
                    this.$nextTick(async () => {
                        if (this.all.length > 0) {
                            await this.setCurrentChat(contactId);

                            // Limpa o parâmetro da URL
                            const url = new URL(window.location);
                            url.searchParams.delete('contact_id');
                            window.history.replaceState({}, document.title, url.pathname +
                                url.search);
                        }
                    });
                }
                axios.get('/api/wpbox/get-kanban-list').then(res => {
                    this.kanbanLists = res.data.data;
                    this.niche = res.data.niche;

                    if (this.niche === 'Automotivo') {
                        this.kanbanLists.forEach(list => {
                            if (list.title.toLowerCase().trim() === 'consultas') {
                                list.title = 'Visitas';
                            }
                        });
                    }

                });
                axios.get('/api/wpbox/get-kanban-column-list').then(res => {
                    this.kanbanColumnLists = res.data.data;
                });
                this.notificationAudio = new Audio(
                    'https://notificationsounds.com/storage/sounds/file-sounds-1150-pristine.mp3'
                );
            }
        })

    };
</script>
