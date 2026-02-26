<div class="theChatHolder card shadow max-height-vh-90 overflow-auto overflow-x-hidden"
    style="background-color: transparent !important;" @scroll="handleScroll">
    <div class="card-header shadow-lg" id="theChatHeader">
        <div class="row ">
            <div v-cloak class="col-12">
                <div class="d-flex align-items-center justify-content-between mobile-hidden" v-cloak>
                    <button @click="showConversations" v-cloak v-if="mobileChat" class="btn btn-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#2dce89" class="w-6 h-6"
                            style="width: 20px; height:20px">
                            <path fill-rule="evenodd"
                                d="M9.53 2.47a.75.75 0 010 1.06L4.81 8.25H15a6.75 6.75 0 010 13.5h-3a.75.75 0 010-1.5h3a5.25 5.25 0 100-10.5H4.81l4.72 4.72a.75.75 0 11-1.06 1.06l-6-6a.75.75 0 010-1.06l6-6a.75.75 0 011.06 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="d-flex align-items-center  ">

                        <div class="position-relative">
                            <a class="profile-picture-container">

                                <div v-cloak
                                    v-if="activeChat&&activeChat.name&&activeChat.name[0]&&(activeChat.avatar==''||activeChat.avatar==null)"
                                    class="avatar avatar-content bg-conversations-ryko"
                                    style="min-width:48px; width: 48px; height: 48px;">
                                    @{{ activeChat.name[0] }}
                                </div>

                                <img v-cloak v-if="activeChat&&(activeChat.avatar!=''&&activeChat.avatar!=null)"
                                    alt="" :src="activeChat.avatar" class="avatar"
                                    style="width: 48px; height: 48px;" />
                            </a>

                            <span id="userCountry" v-if="activeChat&&activeChat.country"
                                :class="'fi-' + activeChat.country.iso2.toLowerCase()" class="fi fis"
                                style="position: absolute; bottom: 0; right: 0; border: 2px solid white; border-radius: 50%;">
                            </span>
                            <b-tooltip target="userCountry">@{{ activeChat.country.name }}</b-tooltip>
                        </div>

                        <div class="ml-3">
                            <div class="d-flex align-items-center">
                                <div v-if="!isEditing" @click="enableEdit"
                                    class="cursor-pointer d-flex align-items-center" title="Clique para editar">

                                    <h5 class="mb-0 d-block font-weight-bold ">
                                        @{{ activeChat.name }}
                                    </h5>
                                    <small class="ml-2 text-muted"><i class="fas fa-pencil-alt"></i></small>
                                </div>

                                <div v-else class="flex-grow-1">
                                    <input ref="nameInput" type="text" class="form-control" v-model="activeChat.name"
                                        @blur="saveEdit" @keyup.enter="saveEdit" @keyup.esc="cancelEdit">
                                </div>
                            </div>
                            <span v-if="activeChat.is_instagram !== 1" class="text-sm opacity-80">
                                @{{ formatedPhone }}
                            </span>
                            <span class="text-sm opacity-8"
                                :class="activeChat.is_instagram === 1 ?
                                    'text-pink' :
                                    activeChat.is_oficial !== 1 ?
                                    'text-warning' :
                                    'text-green-500'">

                                @{{ activeChat.is_instagram === 1 ?
    'INSTAGRAM' :
    activeChat.is_oficial !== 1 ?
    '- WHATSAPP WEB' :
    '- WHATSAPP OFICIAL' }}
                            </span>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end align-items-center mobile-hidden" style="gap: 10px;">
                        <!-- Usuário atribuído -->
                        <b-card-header class="p-0" style="margin: 0;">
                            <b-button v-b-toggle.accordion-actions variant="outline-primary" size="sm">
                                Atribuir Tags <i class="ni ni-bold-down"></i>
                            </b-button>
                        </b-card-header>

                        @include('wpbox::chat.actions')

                        <div class="mb-3 d-flex flex-column">
                            <label class="font-weight-bold mb-1">Canal:</label>

                            <b-button v-if="activeChat.is_instagram == 1" size="sm" variant="outline-secondary"
                                disabled>
                                Instagram
                            </b-button>

                            <b-dropdown v-else size="sm" id="dropdown-kanban"
                                style="border: 1px solid #444444; border-radius: 5px;" right
                                :text="channels.find(list => list.value === activeChat.is_oficial)?.name || 'Selecione'"
                                variant="transparent">
                                <b-dropdown-item v-for="(list, key) in channels" :key="key"
                                    @click="setChannel(list.value, activeChat.id)">
                                    @{{ list.name }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>

                        <div class="mb-3 d-flex flex-column">
                            <label class="font-weight-bold mb-1">Kanban:</label>

                            <b-dropdown size="sm" id="dropdown-kanban"
                                style="border: 1px solid #444444; border-radius: 5px;" right
                                :text="kanbanLists.find(list => list.id === contactKanbanStatus)?.title || 'Selecione'"
                                variant="transparent">
                                <b-dropdown-item v-for="(list, key) in kanbanLists" :key="key"
                                    @click="setKanbanStatus(list.id, activeChat.id)">
                                    @{{ list.title }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>

                        <div class="mb-3 d-flex flex-column">
                            <label class="font-weight-bold mb-1">Kanban Personalizado:</label>

                            <b-dropdown size="sm" id="dropdown-kanban"
                                style="border: 1px solid #444444; border-radius: 5px;" right
                                :text="kanbanColumnLists.find(list => list.id === contactKanbanColumnStatus)?.description ||
                                    'Selecione'"
                                variant="transparent">
                                <b-dropdown-item v-for="(list, key) in kanbanColumnLists" :key="key"
                                    @click="setKanbanColumnStatus(list.id, activeChat.id)">
                                    @{{ list.description }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>

                        <div class="mb-3 d-flex flex-column">
                            <label class="font-weight-bold mb-1">Atendendo como:</label>
                            <b-dropdown size="sm" id="dropdown-right"
                                style="border: 1px solid #444444; border-radius: 5px;" right
                                :text="getAssignedUser(activeChat)" variant="transparent">
                                <b-dropdown-item v-for="(user, key) in users" :key="key"
                                    @click="assignUser(key, activeChat.id)">
                                    @{{ user }}
                                </b-dropdown-item>
                            </b-dropdown>
                        </div>
                    </div>

                </div>
                <div class="mobile-hidden">
                    <!-- Desktop view -->
                    <b-card no-body class="border-0 mt-3 ">
                        <b-collapse class="col-12" id="accordion-actions" accordion="accordion" role="tabpanel">
                            <div class="d-none d-sm-block mt-3">

                                <!-- Tags -->
                                <div class="ml-2 mb-3">
                                    <label class="font-weight-bold mb-2">Tags:</label>
                                    <b-dropdown size="sm" text="Selecione uma tag" variant="primary"
                                        class="mb-2  d-flex flex-wrap dropdown-tags">
                                        <b-dropdown-item v-for="(tag, key) in filteredTags" :key="key"
                                            @click="createTag(activeChat.id, tag.id)">
                                            @{{ tag.name }}
                                        </b-dropdown-item>
                                    </b-dropdown>

                                    <div class="d-flex flex-wrap mt-2">
                                        <b-badge v-for="tag in tagArray" :key="tag.id"
                                            :variant="tag.color"
                                            class="ml-2 mt-1 d-flex align-items-center small-tag"
                                            style="font-size: 0.75rem;">
                                            <i class="ni ni-tag mr-1" style="font-size: 0.8rem;"></i>

                                            <span :class="{ 'text-white': isDarkMode ? true : false }">
                                                @{{ tag.name }}
                                            </span>

                                            <span class="ml-2 text-light" style="cursor: pointer; font-weight: bold;"
                                                title="Remover tag" @click="removeTag(activeChat.id, tag.id)">
                                                ×
                                            </span>
                                        </b-badge>
                                    </div>
                                </div>
                            </div>
                        </b-collapse>
                    </b-card>
                </div>

                <!-- Mobile view -->
                <div class="desktop-hidden mt-3">
                    <div class="row ">
                        <!-- Botão voltar -->


                        <!-- Cabeçalho do contato -->
                        <div class="d-flex align-items-center">
                            <button @click="showConversations" v-cloak v-if="mobileChat" class="btn btn-outline">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="#2dce89" class="w-6 h-6"
                                    style="width: 20px; height:20px">
                                    <path fill-rule="evenodd"
                                        d="M9.53 2.47a.75.75 0 010 1.06L4.81 8.25H15a6.75 6.75 0 010 13.5h-3a.75.75 0 010-1.5h3a5.25 5.25 0 100-10.5H4.81l4.72 4.72a.75.75 0 11-1.06 1.06l-6-6a.75.75 0 010-1.06l6-6a.75.75 0 011.06 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div class="position-relative">

                                <a :href="'/contacts/contacts/' + activeChat.id + '/edit'"
                                    class="profile-picture-container">

                                    <!-- Avatar inicial -->
                                    <div v-cloak
                                        v-if="activeChat&&activeChat.name&&activeChat.name[0]&&(activeChat.avatar==''||activeChat.avatar==null)"
                                        class="avatar avatar-content bg-ryko"
                                        style="min-width:48px; width: 48px; height: 48px;">
                                        @{{ activeChat.name[0] }}
                                    </div>

                                    <!-- Avatar imagem -->
                                    <img v-cloak v-if="activeChat&&(activeChat.avatar!=''&&activeChat.avatar!=null)"
                                        alt="" :src="activeChat.avatar" class="avatar"
                                        style="width: 48px; height: 48px;" />
                                </a>

                                <!-- Bandeira país -->
                                <span id="userCountry" v-if="activeChat&&activeChat.country"
                                    :class="'fi-' + activeChat.country.iso2.toLowerCase()" class="fi fis"
                                    style="position: absolute; bottom: 0; right: 0; border: 2px solid white; border-radius: 50%;">
                                </span>
                                <b-tooltip target="userCountry">@{{ activeChat.country.name }}</b-tooltip>
                            </div>

                            <div class="ml-3">
                                <a :href="'/contacts/contacts/' + activeChat.id + '/edit'" class="text-dark"
                                    style="text-decoration: none;">
                                    <h5 class="mb-0 d-block font-weight-bold">@{{ activeChat.name }}</h5>
                                </a>
                                <span v-if="activeChat.is_instagram !== 1" class="text-sm opacity-80">
                                    @{{ formatedPhone }}
                                </span>
                                <span class="text-sm opacity-8"
                                    :class="activeChat.is_instagram === 1 ?
                                        'text-pink' :
                                        activeChat.is_oficial !== 1 ?
                                        'text-warning' :
                                        'text-green-500'">

                                    @{{ activeChat.is_instagram === 1 ?
    'INSTAGRAM' :
    activeChat.is_oficial !== 1 ?
    '- WHATSAPP WEB' :
    '- WHATSAPP OFICIAL' }}
                                </span>
                            </div>

                            <div class="ml-3">
                                <b-card-header class="p-0">
                                    <b-button v-b-toggle.mobile-actions block variant="outline-primary" size="sm"
                                        class="py-2 px-3 d-flex justify-content-between align-items-center">
                                        Ações <i class="ni ni-bold-down"></i>
                                    </b-button>
                                </b-card-header>
                            </div>


                        </div>
                    </div>

                    <!-- Botão para abrir ações no mobile -->
                    <div class="row m-2">
                        <b-card no-body class="border-0 w-100">


                            <b-collapse id="mobile-actions" accordion="mobile-accordion" role="tabpanel">
                                <div class="p-2">
                                    <!-- Usuário atribuído -->
                                    <div class="mb-3">
                                        <label class="font-weight-bold mb-2">Atendendo como:</label>
                                        <b-dropdown size="sm" :text="getAssignedUser(activeChat)"
                                            variant="transparent" style="border: 1px solid #444; border-radius: 5px;">
                                            <b-dropdown-item v-for="(user, key) in users" :key="key"
                                                @click="assignUser(key, activeChat.id)">
                                                @{{ user }}
                                            </b-dropdown-item>
                                        </b-dropdown>
                                    </div>

                                    <div class="mb-3">
                                        <label class="font-weight-bold mb-1">Canal:</label>

                                        <b-dropdown size="sm" id="dropdown-kanban"
                                            style="border: 1px solid #444444; border-radius: 5px;"
                                            :text="channels.find(list => list.value === activeChat.is_oficial)?.name ||
                                                'Selecione'"
                                            variant="transparent">
                                            <b-dropdown-item v-for="(list, key) in channels" :key="key"
                                                @click="setChannel(list.value, activeChat.id)">
                                                @{{ list.name }}
                                            </b-dropdown-item>
                                        </b-dropdown>
                                    </div>

                                    <!-- Kanban -->
                                    <div class="mb-3">
                                        <label class="font-weight-bold mb-2">Kanban:</label>
                                        <b-dropdown size="sm"
                                            :text="kanbanLists.find(list => list.id === contactKanbanStatus)?.title ||
                                                'Selecione'"
                                            variant="transparent" style="border: 1px solid #444; border-radius: 5px;">
                                            <b-dropdown-item v-for="(list, key) in kanbanLists" :key="key"
                                                @click="setKanbanStatus(list.id, activeChat.id)">
                                                @{{ list.title }}
                                            </b-dropdown-item>
                                        </b-dropdown>
                                    </div>

                                    <!-- Follow up -->
                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                        <span class="font-weight-bold">Follow Up:</span>
                                        <label class="custom-toggle m-0">
                                            <input type="checkbox" v-model="activeFollowUp"
                                                @click="setActiveFollowUp(activeChat.id)">
                                            <span id="activeFollowUp"
                                                :class="['rounded-circle', ' custom-toggle-slider ',
                                                    { 'custom-toggle-slider-success': activeFollowUp },
                                                    { 'custom-toggle-slider-danger': !activeFollowUp }
                                                ]">
                                            </span>
                                        </label>
                                    </div>

                                    <!-- Tags -->
                                    <div class="mb-3">
                                        <b-dropdown size="sm" text="Adicionar Tag" variant="primary">
                                            <b-dropdown-item v-for="(tag, key) in filteredTags" :key="key"
                                                @click="createTag(activeChat.id, tag.id)">
                                                @{{ tag.name }}
                                            </b-dropdown-item>
                                        </b-dropdown>

                                        <div class="mt-2 d-flex flex-wrap">
                                            <b-badge v-for="tag in tagArray" :key="tag.id"
                                                :variant="tag.color" class="mr-2 mt-1 px-2 py-1 small-tag"
                                                style="font-size: 0.75rem;">
                                                <i class="ni ni-tag mr-1" style="font-size: 0.8rem;"></i>
                                                <span
                                                    :class="{ 'text-white': isDarkMode ? true : false }">@{{ tag.name }}</span>
                                                <span class="ml-2 text-light"
                                                    style="cursor: pointer; font-weight: bold;" title="Remover tag"
                                                    @click="removeTag(activeChat.id, tag.id)">×</span>
                                            </b-badge>
                                        </div>
                                    </div>
                                </div>
                            </b-collapse>
                        </b-card>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="position-relative" style="height: calc(90vh - 200px); overflow: hidden;">

    <div class="card-body overflow-auto scrollable-div p-6"
        style="background-color: transparent !important; border: none !important; height: 100%; padding-bottom: 80px;"
        ref="scrollableDiv" @scroll="handleScroll" id="chatMessages">

        @include('wpbox::chat.message')

        <div ref="endChat"></div>
    </div>

    <!-- Botão fixo no canto inferior direito -->
    <div style="position: absolute; bottom: 20px; right: 25px; z-index: 999; pointer-events: none;">
        <transition name="fade-slide">
        <button @click="scrollToBottom" 
                v-show="scrollButton"
                class="btn btn-over btn-icon-only rounded-circle shadow-lg pulse-animation"
              style="pointer-events: auto; 
                   width: 50px; 
                   height: 50px; 
                   background: rgba(255, 255, 255, 0.15);
                   backdrop-filter: blur(10px);
                   transition: all 0.3s ease;">
            <i class="ni ni-bold-down d-flex text-center justify-center"></i>
        </button>
        </transition>
    </div>
</div>


</div>
