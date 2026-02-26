<div class="card shadow mb-5 mb-lg-0 max-height-vh-70 overflow-auto overflow-x-hidden"
    style="min-height: 20vh!important; max-height: 85vh!important; ">

    <div class="p-2 d-flex flex-column align-items-start ">
        <h3 class="mb-0">{{ __('Conversations') }}</h3>
    </div>
    <div class="row p-2">
        <div class="col-8">
            <div class="search-container">
                <i class="bi bi-search search-icon"></i>
                <input class="form-control search-input" style="max-height: 40px" type="text" v-model="filterChats" placeholder="Buscar contato" />
            </div>
        </div>
        <div class="col-4 d-flex justify-content-end mt-4">
                <button type="button" class="btn btn-primary" style="max-height: 40px"
                    title="Criar Contato"
                    data-bs-toggle="modal" data-bs-target="#createContactModal"
                    @click="getAllCountriesOnClick">
                <i class="bi bi-person-plus-fill fs-5" ></i>
            </button>
        </div>
    </div>

    <!-- Mobile Filters Toggle -->
    <div class="p-2 ">
        <button class="btn bg-transparent filter-kanban w-100 d-flex justify-content-between align-items-center"
                type="button"
                data-toggle="collapse"
                data-target="#mobileFilters"
                aria-expanded="false"
                aria-controls="mobileFilters">
            Filtros <i class="bi bi-funnel"></i>
        </button>
    </div>

    <!-- Filters (Collapse for Mobile, Visible on Desktop) -->
    <div id="mobileFilters" class="collapse">
        <div class="p-2 d-flex flex-column">

            <!-- Selecionar canal -->
            <div class="mb-3">
                <select class="form-control search-input" v-model="filterWhastapp" style="max-height: 40px" @change="getChats(tab)">
                    <option value="">Selecione Canal</option>
                    <option v-for="(whatsapp, key) in channels" :key="key" :value="whatsapp.value">
                        @{{ whatsapp.name }}
                    </option>
                </select>
            </div>

            <!-- Selecionar etiqueta -->
            <div class="mb-3">
                <select class="js-example-basic-multiple form-control search-input"
                        multiple="multiple"
                        ref="tagsSelect"
                        style="width: 100%"> <option v-for="(tag, key) in companiesTags" :key="key" :value="tag.id">
                        @{{ tag.name }}
                    </option>
                </select>
            </div>

            <!-- Selecionar atendente -->
            @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('owner')
                || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1))
                <div class="mb-3">
                    <select class="form-control search-input" v-model="filterUser" style="max-height: 40px">
                        <option value="">Selecione atendente</option>
                        <option v-for="(user, key) in companiesUsers" :key="key" :value="user.id">
                            @{{ user.name }}
                        </option>
                    </select>
                </div>
            @endif
        </div>
    </div>

    <div class="card-header" style="padding-top: 0.7rem; padding-bottom: 0rem;">
        <div>
            <b-tabs pills justified content-class="mt-3">

                <b-tab @click.prevent="allMessages" active title-link-class="small-tab"
                    title-link-style="padding: 0.35rem 0.5rem;">
                    <template #title>
                        {{ __('All') }} <span >@{{ countAll }}</span>
                    </template>
                </b-tab>
                <b-tab @click.prevent="mineMessages" title-link-class="small-tab">
                    <template #title>
                        {{ __('Mine') }} <span >@{{ countMine }}</span>
                    </template>
                </b-tab>
                <b-tab @click.prevent="iaMessages" title-link-class="small-tab">
                    <template #title>
                        Liberty <span >@{{ countIA }}</span>
                    </template>
                </b-tab>
                <b-tab @click.prevent="unreadMessages" title-link-class="small-tab"
                    title-link-style="padding: 0.35rem 0.5rem;">
                    <template #title>
                        Não Lidas
                    </template>
                </b-tab>

            </b-tabs>

        </div>
    </div>

    <div class="custom-card-conversations card-body p-2 d-flex flex-column" v-cloak>

        <div v-for="contact in contacts" class="chat-list" style="cursor: pointer;"
            :class="['d-block', 'p-2', 'border-radius-lg', { 'bg-ryko-light': contact.id === activeChatId }]" v-cloak>

            <div class="d-flex p-2" v-on:click="setCurrentChat(contact.id)" style="position: relative;">

                <div v-if="contact.name[0] && contact.avatar==''" class="avatar avatar-content bg-conversations-ryko">
                    @{{ contact.name[0] }}
                </div>
                <img v-if="contact.avatar!=''" alt="Image" :src="contact.avatar" :data-src="contact.avatar"
                    class="avatar shadow">

                <div class="ml-3" style="max-width: 80%">
                    <div class="justify-content-between align-items-center">
                        <h4 :class="['mb-0']">@{{ contact.name }} -
                            <span class="mb-2 text-xs text-muted">
                                @{{ momentIt(contact.last_reply_at) }}
                                <i
                                    v-if="contact.is_instagram == 1"
                                    class="bi bi-instagram ms-1"
                                    style="color: #fa63ff;"
                                ></i>

                                <i
                                    v-else-if="contact.is_oficial == 1"
                                    class="bi bi-whatsapp ms-1 text-success"
                                ></i>

                                <i
                                    v-else
                                    class="bi bi-whatsapp ms-1 text-danger"
                                ></i>

                            </span>
                        </h4>
                        <p :style="{ fontWeight: contact.is_last_message_by_contact === 1 ? '300' : 'normal' }"
                            :class="['mb-0', 'text-sm']">
                            <span v-if="contact.is_message_by_contact === 0 && contact.message_type === 1 && contact.status === 1">
                                IA:
                            </span>
                            <span v-if="contact.message_user_id != null">
                                @{{ contact.message_user_name }}:
                            </span>
                            <span v-if="contact.message_type === 3">
                                WhatsApp:
                            </span>
                            <span v-if="contact.is_message_by_contact === 1 && contact.message_type === 1">
                                Lead:
                            </span>
                            @{{ contact.last_message }}
                        </p>
                    </div>
                </div>

                <!-- Bolinha de notificação -->
                <div
                    class="mt-6"
                    v-if="contact.read_message === 0"
                    :class="{ 'shake-badge': shakingContacts[contact.id] }"
                    style="
                        position: absolute;
                        top: 5px;
                        right: 5px;
                        width: 18px;
                        height: 18px;
                        background: rgb(210, 174, 109);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 12px;
                        font-weight: bold;
                        color: white;
                    "
                >
                    !
                </div>

                <span v-if="contact.user_id != null && contact.user_id != 0">
                    <i class="ml-2 mb-2 text-warning ni ni-circle-08" title="Atenção: Chat com usuário"></i>
                </span>
            </div>
            <div class="d-flex flex-wrap" v-if="contact.tags">
                <b-badge
                    v-for="tagId in contact.tags.split(',').sort()"
                    :key="tagId"
                    :variant="getTagColor(tagId)"
                    class="badge-strong ml-2 mt-1 px-2 py-1 d-flex align-items-center small-tag"
                    style="font-size: 0.7rem;">
                    <i class="ni ni-tag mr-1" style="font-size: 0.7rem;"></i>
                    <span :class="{ 'text-white': isDarkMode ? true : false }">
                        @{{ getTagName(tagId) }}
                    </span>
                </b-badge>
            </div>
        </div>

        <div class="row justify-content-center" v-if="nextPageUrl && this.contacts.length != 0 && !isLoadingChats">
            <a href="#" class="bold text-primary color-ryko" v-on:click="getChats(tab)">Carregar mais conversas</a>
        </div>

        <div v-if="contacts.length === 0">
            <p class="text-muted">{{ __('Start a chat by sending a template message to contact.') }}</p>
        </div>
    </div>
</div>

<div class="modal fade" id="createContactModal" tabindex="-1" aria-labelledby="createContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border: 1px solid #ccc;">
            <div class="modal-header">
                <h5 class="modal-title" id="createContactModalLabel">Criar Contato</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="createContact">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="name" v-model="newContact.name" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="phone" v-model="newContact.phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="country_id" class="form-label">País</label>
                        <select class="form-select" id="country_id" v-model="newContact.country_id" required>
                            <option value="" disabled>Selecione um país</option>
                            <option v-for="(country, key) in companiesCountries" :key="key" :value="country.id">
                            @{{ country.name }}
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="is_oficial" class="form-label">Canal</label>
                        <select class="form-select" id="is_oficial" v-model="newContact.is_oficial" required>
                            <option value="0">Whatsapp Web</option>
                            <option value="1">Whatsapp Oficial</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="createContact">Criar Contato</button>
            </div>
        </div>
    </div>
</div>
