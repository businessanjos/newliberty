<div class="card-footer d-block" style="padding: 1rem">


  <div class="chat-box d-flex flex-column w-100">

    <transition name="fade">
      <div v-if="replyMessage" class="d-flex align-items-center mb-2 p-2 w-100" style="border-left: 5px solid #009688; border-radius: 4px;">
          <div class="flex-grow-1 overflow-hidden px-2">
              <span class="d-block text-primary fw-bold" style="font-size: 0.85rem;">
                Respondendo a @{{ replyMessage.username  }}
              </span>
              <span class="d-block text-muted text-truncate" style="font-size: 0.8rem;">
                  @{{ replyMessage.value || (replyMessage.header_image ? '📷 Imagem' : '📄 Arquivo') }}
              </span>
          </div>
          <button type="button" class="btn btn-sm text-secondary" @click="cancelReply">
              <i class="fa-solid fa-xmark fa-lg"></i>
          </button>
      </div>
    </transition>

    <div class="d-flex align-items-center w-100">

        <div class="dropdown" v-show="!isRecording">
          <button class="btn btn-outline btn-chats" type="button" id="clipMenu" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-plus"></i>
          </button>
          <ul class="dropdown-menu" aria-labelledby="clipMenu">
            <li>
              <button class="dropdown-item btn-chats" data-bs-toggle="modal" data-bs-target="#quickMessagesModal" @click="openQuickMessages">
                💬 Mensagens Rápidas
              </button>
            </li>
            <li><button type="button" class="dropdown-item btn-chats" @click="openImageSelector">📷 Imagem/Video</button></li>
            <li v-if="activeChat.is_instagram != 1"><button type="button" class="dropdown-item btn-chats" @click="openFileSelector">📄 Arquivo</button></li>
            <li><button type="button" class="btn btn-outline btn-chats dropdown-item" id="emoji-btn">😀 Emoji</button></li>
          </ul>
        </div>

        <div class="flex-grow-1" v-show="!isRecording">
          <textarea
            @keyup.enter.exact.prevent="sendChatMessage"
            @input="checkTyping"
            v-model="activeMessage"
            id="message"
            class="form-control message-input"
            placeholder="Digite aqui"
            rows="1">
          </textarea>
        </div>

        <div class="flex-grow-1 d-flex align-items-center gap-2" v-if="isRecording">
          <button type="button" class="btn btn-outline-danger" @click="cancelRecording">
            <i class="fa-solid fa-trash"></i>
          </button>
          <label class="mb-0 ">🎙️ Gravando...</label>
        </div>

        <button v-if="!isTyping && !isRecording" type="button" class="btn btn-outline ms-2" @click="toggleRecording">
          <i class="fa-solid fa-microphone"></i>
        </button>

        <button v-if="isTyping && !isRecording" class="btn-send btn btn-success ms-2" @click="sendChatMessage">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height:20px;">
            <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z" />
          </svg>
        </button>

        <button v-if="!isTyping && isRecording" type="button" class="btn btn-send btn-success ms-2" @click="stopRecording">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 20px; height:20px;">
            <path d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z" />
          </svg>
        </button>

    </div> <input accept="image/*, video/*, audio/*" @change="handleImageChange" type="file" ref="imageInput" style="display:none" />
    <input accept=".pdf, .doc, .docx" @change="handleFileChange" type="file" ref="fileInput" style="display:none" />

</div>

<div class="modal fade" id="quickMessagesModal" tabindex="-1" aria-labelledby="quickMessagesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="quickMessagesModalLabel">Mensagens Rápidas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="list-group">

          <button
            type="button"
            class="list-group-item list-group-item-action"
            v-for="msg in quickMessages"
            :key="msg.id"
            @click="selectAndSendQuickMessage(msg.id)">
            <strong>@{{ msg.description }}</strong>
          </button>
        </div>

        <div v-if="!quickMessages || quickMessages.length === 0" class="text-center p-3">
          Nenhuma mensagem rápida encontrada.
        </div>
      </div>
    </div>
  </div>
</div>
