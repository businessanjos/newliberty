<div v-for="(message, indexMessage) in messages" :id="'msg-' + message.id" class="row mb-4"
    :class="[{ 'justify-content-start': message.is_message_by_contact == 1 }, {
        'justify-content-end': message
            .is_message_by_contact == 0
    }, {
        'text-right': (message.is_message_by_contact == 0 && message
            .is_campign_messages == 0)
    }]">
    <div class="col-md-12"
        v-if="indexMessage==0 || momentDay(message.created_at)!=momentDay(messages[indexMessage-1].created_at)">
        <div class="col-md-12 text-center">
            <span class="text-ryko">@{{ momentDay(message.created_at) }}</span>
        </div>
    </div>

    <div class="col-auto" :style="{ 'max-width': (message.is_campign_messages == 1 ? '440px' : '80%') }">
        <div class="card"
            :class="[{ 'bg-whats_user': message.is_message_by_contact == 1 }, { 'bg-error': message.status == 0 },
                { 'bg-whats': message.is_message_by_contact == 0 && message.message_type == 1 && message.status == 1 },
                {
                    'bg-whats text-white': message.is_message_by_contact == 0 && message.message_type == 2 && message
                        .status == 1
                }, , {
                    'bg-whats': message.is_message_by_contact == 0 && message.message_type ==
                        3 && message.status == 1
                }
            ]">
            <div class="card-body-chats py-2 px-3">

                <div class="d-flex justify-content-between align-items-start mb-1">
                    <p class="mb-0">
                        <strong v-if="message.username">@{{ message.username }}:</strong>
                        <strong v-if="message.message_type == 3"> WhatsApp: </strong>
                        <span
                            v-if="message.is_message_by_contact==0 && message.message_type == 1 && message.status == 1">
                            IA: </span>
                        <span v-if="message.is_message_by_contact==1 && message.message_type == 1"> Lead: </span>
                    </p>
                    <button @click="setReply(message)" class="btn btn-sm  text-decoration-none p-0 ml-2 "
                        style="opacity: 0.6;" title="Responder">
                        <i class="fa-solid fa-reply"></i>
                    </button>
                </div>

                <div v-if="message.quoted_message_body" class="p-2 mb-2 rounded"
                    style="background: rgba(0,0,0,0.1); border-left: 4px solid #6c757d; font-size: 0.85em;">
                    <small class="fw-bold d-block">@{{ message.quoted_message_user || 'Respondendo' }}</small>
                    <span class="text-truncate d-block">@{{ message.quoted_message_body }}</span>
                </div>
                <div v-if="message.reply_context" class="whatsapp-quote-container"
                    @click="scrollToMessage(message.reply_to_message_id)">
                    <span class="quote-author">
                        @{{ message.reply_context ? message.reply_context.username : 'Usuario' }}
                    </span>

                    <span class="quote-text">
                        @{{ message.reply_context ? message.reply_context : '' }}
                    </span>
                </div>
                <div v-if="message.reply_img" class="whatsapp-quote-container"
                    @click="scrollToMessage(message.reply_to_message_id)">
                    <span class="quote-author">
                        @{{ message.reply_img ? message.reply_img.username : 'Usuario' }}
                    </span>

                    <span class="quote-text">
                        <img class="mb-2 inChatImage" v-if="message.reply_img" :src="message.reply_img" />
                    </span>
                </div>
                <div v-if="message.reply_fb_message_id" class="whatsapp-quote-container"
                    @click="scrollToMessage(message.reply_to_message_id)">
                    <span class="quote-author">
                        @{{ message.reply_context_lead ? message.reply_context_lead.username : 'Usuario' }}
                    </span>

                    <span class="quote-text">
                        @{{ message.reply_context_lead ? message.reply_context_lead : '' }}
                    </span>
                </div>
                <img class="mb-2 inChatImage" v-if="message.header_image" :src="message.header_image" />

                <a v-if="message.header_document" :href="message.header_document" target="_blank" type="button"
                    class="btn btn-secondary btn-lg btn-block">
                    Visualizar @{{ message.header_document.split('?')[0].split('#')[0].split('.').pop().toUpperCase() }}
                </a>

                <a v-if="message.header_location" :href="message.header_location" target="_blank" type="button"
                    class="btn btn-secondary btn-lg btn-block">{{ __('See location') }}</a>

                <video v-if="message.header_video" style="max-width: 300px" controls>
                    <source :src="message.header_video" type="video/mp4">
                </video>

                <div v-if="message.header_audio" class="audio-bubble">
                    <audio v-if="message.header_audio" :src="message.header_audio" controls preload="none"></audio>
                </div>

                <h4 v-if="message.header_text && !message.footer_text" class="mb-2 ">@{{ message.header_text }}</h4>

                <div v-if="message.header_text && message.footer_text" class="wa-preview">
                    <div class="wa-preview-header d-flex align-items-center">
                        <!-- Avatar -->
                        <div class="wa-avatar mr-3">
                            @{{ message.header_text.charAt(0).toUpperCase() }}
                        </div>

                        <!-- Nome -->
                        <div class="wa-name flex-grow-1">
                            @{{ message.header_text }}
                        </div>
                    </div>

                    <!-- Ação -->
                    <div class="wa-preview-action" @click.prevent="handleSaveAndOpen(message)">
                        Conversar
                    </div>
                </div>

                <p href="#" target="_blank" v-html="formatIt(message.value)" class="mb-2 "
                    style="font-weight: 400; white-space: pre-line"
                    :class="[{ '': message.is_message_by_contact == 0 }]"></p>

                {{-- <p v-if="message.footer_text" class="text-muted text-xs " style="opacity: 0.8">@{{ message.footer_text }}</p> --}}

                <a :href="button.type == 'URL' ? button.url : (button.name=='cta_url' ? button.parameters.url : (
                button.type=='reply' ? '#' : ''))"
                    target="_blank" v-for="(button, indexButton) in parseJSON(message.buttons)" type="button"
                    class="btn btn-secondary btn-lg btn-block">@{{ button.text ? button.text : (button.name == 'cta_url' ? button.parameters.display_text : (button.type == 'reply' ? button.reply.title : '')) }}</a>

                <div class="box-sizing: content-box; d-flex text-sm align-items-center"
                    :class="[{ '': message.is_message_by_contact == 0 }, {
                        'justify-content-end': message
                            .is_message_by_contact == 0
                    }, { 'text-right': message.is_message_by_contact == 0 }]">
                    <small> @{{ momentHM(message.created_at) }}</small>
                    <i v-if="message.status==1 && message.is_message_by_contact==0" class="ml-2 bi bi-check2-all"></i>
                    <i v-if="message.status==0 && message.is_message_by_contact==0" class="ml-2 bi bi-check2"></i>
                </div>
            </div>
        </div>
        <div v-if="message.error" class="alert alert-danger" role="alert">
            <span class="alert-icon"><i class="ni ni-bell-55"></i></span>
            @{{ message.error }}
        </div>
    </div>
</div>
