<div class="row">
    <div class="col-xl-12 order-xl-1">
        <div class="card">
            <div class="card-header border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h2 class="mb-0">Editar Mensagem</h2>
                    </div>
                    <div class="col-4 justify-content-end d-flex">
                        <a class="btn btn-primary" href="{{ route('templates.index') }}">
                            Voltar
                        </a>
                    </div>
                </div>
            </div>
            <form @submit="loading = true" action="{{ route('templates.update', $templateEvo->id) }}" method="POST"
                enctype="multipart/form-data" x-init="initAudio()" x-data="{
                    imgPreview: '',
                    imgsrc: '{{ $image_file ?? '' }}',
                    loading: false,
                    videosrc: '{{ $video_file ?? '' }}',
                    audiosrc: '{{ $audio_file ?? '' }}',
                    hasDoc: '{{ $doc_file ?? '' }}',
                    hasAudio: '{{ $audio_file == '' ? '0' : '1' }}',
                    playing: false,
                    currentTime: 0,
                    hasButton: '{{ @old('hasButton', 'false') }}',
                    base64ToBlobUrl(base64) {
                        const [meta, content] = base64.split(',');
                        const mime = 'audio/mp3';
                
                        const binary = atob(content);
                        const byteArray = new Uint8Array(binary.length);
                        for (let i = 0; i < binary.length; i++) {
                            byteArray[i] = binary.charCodeAt(i);
                        }
                
                        const blob = new Blob([byteArray], { type: mime });
                        return URL.createObjectURL(blob);
                    },
                    previewImg() {
                        let file = this.$refs.fileImg.files[0];
                        if (!file || file.type.indexOf('image/') === -1) return;
                        this.imgsrc = null;
                        this.videosrc = null;
                        this.audiosrc = null;
                        let reader = new FileReader();
                        reader.onload = e => {
                            this.imgsrc = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    },
                    previewVideo() {
                        let file = this.$refs.fileVideo.files[0];
                        if (!file || file.type.indexOf('video/') === -1) return;
                        this.imgsrc = null;
                        this.videosrc = null;
                        this.audiosrc = null;
                        if (file.type.indexOf('video/') !== -1) {
                            this.videosrc = URL.createObjectURL(file);
                        }
                    },
                    formatTime(seconds) {
                        seconds = seconds.toFixed(0)
                        const mins = Math.floor(seconds / 60);
                        const secs = seconds % 60;
                
                        // Pad with zeros if needed
                        const formattedMins = String(mins).padStart(2, '0');
                        const formattedSecs = String(secs).padStart(2, '0');
                
                        return `${formattedMins}:${formattedSecs}`;
                    },
                    initAudio() {
                        if (!this.audiosrc) return;
                        const audioUrl = this.base64ToBlobUrl(this.audiosrc);
                        let wave = document.getElementById('waveform');
                        wave.innerHTML = '';
                
                        const wavesurfer = WaveSurfer.create({
                            container: '#waveform',
                            waveColor: '#4F4A85',
                            progressColor: '#383351',
                            height: '50',
                            url: audioUrl
                        });
                
                        wavesurfer.on('ready', (duration) => {
                            this.currentTime = this.formatTime(wavesurfer.getDuration())
                        })
                
                        let player = document.getElementById('playAudio');
                
                        player.addEventListener('click', () => {
                            if (wavesurfer.isPlaying()) {
                                wavesurfer.pause()
                                this.playing = wavesurfer.isPlaying()
                            } else {
                                wavesurfer.play()
                                this.playing = wavesurfer.isPlaying()
                            }
                        })
                
                        wavesurfer.on('finish', () => {
                            this.playing = wavesurfer.isPlaying()
                            this.currentTime = this.formatTime(wavesurfer.getDuration())
                        })
                
                        wavesurfer.on('timeupdate', (currentTime) => {
                            this.currentTime = this.formatTime(currentTime)
                            if (!wavesurfer.isPlaying()) {
                                this.currentTime = this.formatTime(wavesurfer.getDuration())
                            }
                        })
                    },
                    previewAudio() {
                        let file = this.$refs.fileAudio.files[0];
                        if (!file || file.type.indexOf('audio/') === -1) return;
                        this.imgsrc = null;
                        this.videosrc = null;
                        this.audiosrc = null;
                        if (file.type.indexOf('audio/') !== -1) {
                            this.audiosrc = URL.createObjectURL(file);
                        }
                
                        let wave = document.getElementById('waveform');
                        wave.innerHTML = '';
                
                        const wavesurfer = WaveSurfer.create({
                            container: '#waveform',
                            waveColor: '#4F4A85',
                            progressColor: '#383351',
                            url: this.audiosrc,
                            height: '50'
                        });
                
                        wavesurfer.on('ready', (duration) => {
                            this.currentTime = this.formatTime(wavesurfer.getDuration())
                        })
                
                        let player = document.getElementById('playAudio');
                
                        player.addEventListener('click', () => {
                            if (wavesurfer.isPlaying()) {
                                wavesurfer.pause()
                                this.playing = wavesurfer.isPlaying()
                            } else {
                                wavesurfer.play()
                                this.playing = wavesurfer.isPlaying()
                            }
                        })
                
                        wavesurfer.on('finish', () => {
                            this.playing = wavesurfer.isPlaying()
                            this.currentTime = this.formatTime(wavesurfer.getDuration())
                        })
                
                        wavesurfer.on('timeupdate', (currentTime) => {
                            this.currentTime = this.formatTime(currentTime)
                            if (!wavesurfer.isPlaying()) {
                                this.currentTime = this.formatTime(wavesurfer.getDuration())
                            }
                        })
                    },
                    nome: 'Maria da Silva',
                    channel: 2,
                    type: {{ $templateEvo->template_types_id }},
                    title: '{{ $templateEvo->header_text ?? '' }}',
                    showField: '{{ $showField }}',
                    image_file: '',
                    video_file: '',
                    doc_file: '',
                    audio_file: '',
                    text_msg: '{{ json_encode($templateEvo->body_text) ?? '' }}',
                    input: 'text_msg',
                    hasOldFile: '{{ $hasOldFile }}'
                }">
                @csrf
                @method('PUT')
                <input type="hidden" name="hasOldFile" x-model="hasOldFile">
                <input type="hidden" name="hasAudio" x-model="hasAudio">

                <div class="card-body row container-fluid m-0">
                    <div class="col-2">
                        <div class="col-12">
                            <label style="cursor: pointer" for="description">Nome do template</label>
                            <input class="form-control @error('description') is-invalid @enderror" name="description"
                                id="description" value="{{ $templateEvo->description }}" type="text">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-3">
                            <label style="cursor: pointer" for="typeMessage">Tipo de mensagem</label>
                            <select class="form-control @error('typeMessage') is-invalid @enderror" name="typeMessage"
                                id="typeMessage" x-model="type">
                                @foreach ($types as $type)
                                    <option @if ($loop->index == 0) selected @endif
                                        value="{{ $type->id }}">{{ $type->description }}</option>
                                @endforeach
                            </select>
                            @error('typeMessage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="row">
                            <div class="col-12">
                                <div class="row mt-3 justify-content-between">
                                    <div class="col-6">
                                        <h2> Meu Template </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <h4> Variáveis </h4>
                                <div class="row col-12 justify-content-between" x-data="{ hovering: '' }">
                                    <div class="col-6 p-2" style="cursor:pointer;"
                                        @mouseenter="hovering = 'primeiro_nome'" @mouseleave="hovering = ''"
                                        x-on:click='$refs[input].value += " " + "@{{ primeiro_nome }}"; $refs[input].dispatchEvent(new Event("input"));'>
                                        <div class="p-2" :class="hovering == 'primeiro_nome' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-user-circle" aria-hidden="true"></i> Primeiro Nome
                                        </div>
                                    </div>
                                    <div class="col-6 p-2" style="cursor:pointer;"
                                        @mouseenter="hovering = 'nome_completo'" @mouseleave="hovering = ''"
                                        x-on:click='$refs[input].value += " " + "@{{ nome_completo }}"; $refs[input].dispatchEvent(new Event("input"));'>
                                        <div class="p-2" :class="hovering == 'nome_completo' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-address-card" aria-hidden="true"></i> Nome Completo
                                        </div>
                                    </div>
                                    <div class="col-6 p-2" x-cloak
                                        x-show="type == {{ \App\Enums\TemplateTypesEnum::APPOINTMENT_REMINDER->value }} || type == {{ \App\Enums\TemplateTypesEnum::APPOINTMENT_CONFIRMATION->value }}"
                                        style="cursor:pointer;" @mouseenter="hovering = 'data_consulta'"
                                        @mouseleave="hovering = ''"
                                        x-on:click='$refs[input].value += " " + "@{{ data_consulta }}"; $refs[input].dispatchEvent(new Event("input"));'>
                                        <div class="p-2" :class="hovering == 'data_consulta' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-calendar" aria-hidden="true"></i> Data Consulta
                                        </div>
                                    </div>
                                    <div class="col-6 p-2" x-cloak
                                        x-show="type == {{ \App\Enums\TemplateTypesEnum::APPOINTMENT_REMINDER->value }} || type == {{ \App\Enums\TemplateTypesEnum::APPOINTMENT_CONFIRMATION->value }}"
                                        style="cursor:pointer;" @mouseenter="hovering = 'hora_consulta'"
                                        @mouseleave="hovering == ''"
                                        x-on:click='$refs[input].value += " " + "@{{ hora_consulta }}"; $refs[input].dispatchEvent(new Event("input"));'>
                                        <div class="p-2" :class="hovering == 'hora_consulta' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-clock" aria-hidden="true"></i> Hora
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-3" x-data="{ hovering: '' }">
                                <h4> Cabeçalho <span style="color :#9a9a9a"> (Opcional) </span> </h4>
                                <div class="row col-12 justify-content-between">
                                    <div class="col-3 p-2" style="cursor: pointer;" @mouseenter="hovering = 'title'"
                                        @mouseleave="hovering = ''"
                                        @click="
                                                showField = showField != 'title' ? 'title' : '' ;
                                                imgsrc = '';
                                                image_file = '';
                                                videosrc = '';
                                                video_file = '';
                                                audio_file = '';
                                                doc_file = '';
                                                title = '';
                                                hasOldFile = 0;
                                                hasDoc = '';
                                                showField == 'title'? input = 'title': input = 'text_msg';
                                            ">
                                        <div class="p-2 pointer" :class="hovering == 'title' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-align-left mr-1" aria-hidden="true"></i> Texto
                                        </div>
                                    </div>
                                    <div class="col-3 p-2" style="cursor:pointer;" @mouseenter="hovering = 'image'"
                                        @mouseleave="hovering = ''"
                                        @click="
                                                showField = showField != 'image' ? 'image' : '' ;
                                                imgsrc = '';
                                                image_file = '';
                                                videosrc = '';
                                                video_file = '';
                                                audio_file = '';
                                                doc_file = '';
                                                title = '';
                                                hasOldFile = 0;
                                                hasDoc = '';
                                                input = 'text_msg';
                                            ">
                                        <div class="p-2" :class="hovering == 'image' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-camera mr-1" aria-hidden="true"></i> Imagem
                                        </div>
                                    </div>
                                    <div class="col-3 p-2" style="cursor:pointer;" @mouseenter="hovering = 'video'"
                                        @mouseleave="hovering = ''"
                                        @click="
                                                showField = showField != 'video' ? 'video' : '' ;
                                                imgsrc = '';
                                                image_file = '';
                                                videosrc = '';
                                                video_file = '';
                                                audio_file = '';
                                                doc_file = '';
                                                title = '';
                                                hasOldFile = 0;
                                                hasDoc = '';
                                                input = 'text_msg';
                                            ">
                                        <div class="p-2" :class="hovering == 'video' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-video-camera mr-1" aria-hidden="true"></i> Vídeo
                                        </div>
                                    </div>
                                    <div class="col-3 p-2" style="cursor:pointer;"
                                        @mouseenter="hovering = 'document'" @mouseleave="hovering = ''"
                                        @click="
                                                showField = showField != 'document' ? 'document' : '' ;
                                                imgsrc = '';
                                                image_file = '';
                                                videosrc = '';
                                                video_file = '';
                                                audio_file = '';
                                                doc_file = '';
                                                title = '';
                                                hasOldFile = 0;
                                                hasDoc = '';
                                                input = 'text_msg';
                                            ">
                                        <div class="p-2" :class="hovering == 'document' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-paperclip mr-1" aria-hidden="true"></i> Arquivo
                                        </div>

                                    </div>

                                    <div class="col-3 p-2" style="cursor:pointer;" @mouseenter="hovering = 'audio'"
                                        @mouseleave="hovering = ''"
                                        @click="
                                                showField = showField != 'audio' ? 'audio' : '' ;
                                                imgsrc = '';
                                                image_file = '';
                                                videosrc = '';
                                                video_file = '';
                                                doc_file = '';
                                                audio_file = '';
                                                title = '';
                                                hasOldFile = 0;
                                                hasDoc = '';
                                                input = 'text_msg';
                                            ">
                                        <div class="p-2" :class="hovering == 'audio' ? 'bg-gray-600' : ''"
                                            style="border: 1.9px dashed white; border-radius:10px; font-size: 1rem;">
                                            <i class="fa fa-microphone mr-1" aria-hidden="true"></i> Áudio
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="showField" x-model="showField">

                            <div class="col-12 mt-3" x-show="showField == 'title'" x-cloak>
                                <div class="row col-12">
                                    <h4>Título</h4>
                                    <input class="form-control @error('title') is-invalid @enderror" name="title"
                                        id="title" x-model="title" x-ref="title" x-on:focus="input = 'title'"
                                        type="text">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3" x-show="showField == 'image'" x-cloak>
                                <div class="row col-12">
                                    <h4>Imagem - 5MB (jpeg, jpg, png) </h4>
                                    <input class="form-control @error('image_file') is-invalid @enderror"
                                        type="file" accept="image/jpeg, image/jpg, image/png" x-ref="fileImg"
                                        x-model="image_file" name="image_file" @change="previewImg(event)">
                                    @error('image_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3" x-show="showField == 'video'" x-cloak>
                                <div class="row col-12">
                                    <h4>Vídeo - 16MB (mp4) </h4>
                                    <input class="form-control @error('video_file') is-invalid @enderror"
                                        type="file" accept="video/mp4" x-ref="fileVideo" x-model="video_file"
                                        name="video_file" @change="previewVideo(event)">
                                    @error('video_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3" x-show="showField == 'document'" x-cloak>
                                <div class="row col-12">
                                    <h4>Arquivo - 30MB (pdf) </h4>
                                    <input class="form-control @error('doc_file') is-invalid @enderror" type="file"
                                        accept="application/pdf" x-ref="myFile" x-model="doc_file" name="doc_file">
                                    @error('doc_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3" x-show="showField == 'audio'" x-cloak>
                                <div class="row col-12">
                                    <h4>Áudio - 5MB (mp3) </h4>
                                    <input class="form-control @error('audio_file') is-invalid @enderror"
                                        @change="previewAudio(event)" type="file" accept="audio/mp3"
                                        x-ref="fileAudio" x-model="audio_file" name="audio_file">
                                    @error('audio_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="row col-12">
                                    <h4>Mensagem</h4>
                                    <textarea class="form-control @error('text_msg') is-invalid @enderror" name="text_msg" id="text_msg" cols="40"
                                        rows="3" x-model='text_msg.replaceAll("\"", " ")' x-ref="text_msg" x-on:focus="input = 'text_msg'"
                                        style="resize: none;"></textarea>
                                    @error('text_msg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="row col-12 flex-column mt-3 m-0">
                            <h3> Prévia aproximada da mensagem </h3>
                            <div class="overflow-auto p-0 custom-card m-0 d-flex justify-content-start flex-column"
                                style="height: 500px; border-radius:50px; overflow-x: hidden !important;">
                                <div class="d-flex align-content-center"
                                    style="min-height:70px; width: 100%; background-color:#144D37;">
                                    <div class="row m-0 w-100 align-content-center">
                                        <div class="col-1 d-flex align-content-center flex-wrap"
                                            style="font-size: 1rem">
                                            <i class="fa fa-arrow-left text-white" aria-hidden="true"></i>
                                        </div>
                                        <div class="col-2">
                                            <span class="avatar avatar-sm rounded-circle"
                                                style="width: 36px; height:36px;">
                                                <img id="profile-image-nav" alt="..." loading="lazy"
                                                    src="https://applicativaliberty.s3.amazonaws.com/uploads/profile.png">
                                            </span>
                                        </div>
                                        <div
                                            class="col-6 d-flex align-content-center justify-content-center flex-wrap">
                                            <h2 class="text-white"> Maria da Silva</h2>
                                        </div>
                                        <div
                                            class="col-2 d-flex align-content-center justify-content-center flex-wrap">
                                            <i class="fa fa-ellipsis-v" style="font-size: 1rem"
                                                aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="chat_box_body_other fw-bold p-0 ml-3" style="width: 300px;"
                                    id="previous_message">
                                    <div style="min-height: 3.5rem;" class="p-3">
                                        <b x-show='title' x-cloak>
                                            <span
                                                style="display:block; font-size: 1.5rem; font-weight:bold; color:black;"
                                                x-text='
                                                title.replaceAll("@{{ nome_completo }}", "Maria da Silva")
                                                .replaceAll("@{{ primeiro_nome }}", "Maria")
                                                .replaceAll("@{{ data_consulta }}", "29/01/2026")
                                                .replaceAll("@{{ hora_consulta }}", "12:00")'></span>
                                        </b>
                                        {{-- <br x-show='title' x-cloak> --}}
                                        <div class="rounded" x-cloak
                                            x-show='(imgsrc || videosrc || doc_file || hasDoc || audio_file || audiosrc)'
                                            x-data="{ 'fileLoading': true }">
                                            <div class="spinner-border text-primary" x-show="fileLoading && imgsrc"
                                                role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p x-show='imgsrc' x-cloak>
                                                <img style="max-width:100%" :src="imgsrc" class="imgPreview"
                                                    loading="lazy" @load="fileLoading = false" x-show="!fileLoading"
                                                    x-cloak>
                                            </p>
                                            <p x-show='videosrc' x-cloak>
                                                <video controls :src="videosrc"
                                                    style="width: 100%; height:340px;" loading="lazy" x-cloak></video>
                                            </p>
                                            <p x-show='doc_file || hasDoc' class="text-center" x-cloak>
                                                <i class="fa-solid fa-file-pdf"
                                                    style="font-size: 10rem; color:red;"></i>
                                            </p>
                                            <p x-show='audio_file' x-cloak class="text-center">
                                            <div class="row" x-show='audio_file || audiosrc' x-cloak
                                                style="max-height: 200px;">
                                                <div class="col-3 pl-0 pr-0 d-flex justify-content-center align-items-center"
                                                    id="playAudio" style="font-size: 1.5rem;">
                                                    <i class="fa fa-play" :class="playing ? 'fa-pause' : 'fa-play'"
                                                        aria-hidden="true"></i>
                                                </div>
                                                <div class="col-8 pl-0" id="waveform">

                                                </div>
                                                <div class="col-3 pr-0">

                                                </div>
                                                <div class="col-3 pl-0">
                                                    <span x-text="currentTime"></span>
                                                </div>
                                            </div>
                                            </p>
                                        </div>
                                        <span style="display:block; font-size: 1.4rem; font-weight:400; color:black"
                                            x-text='
                                            text_msg.replaceAll("\"", " ")
                                            .replaceAll("@{{ nome_completo }}", "Maria da Silva")
                                            .replaceAll("@{{ primeiro_nome }}", "Maria")
                                            .replaceAll("@{{ data_consulta }}", "29/01/2026")
                                            .replaceAll("@{{ hora_consulta }}", "12:00")'></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <div class="col-12 d-flex justify-content-center">
                                    <button
                                        class="btn text-center btn-primary w-50 d-flex justify-content-center align-items-center"
                                        style="font-size:1rem" :disabled="loading" type="submit">
                                        <template x-if="!loading">
                                            <span>Salvar</span>
                                        </template>
                                        <template x-if="loading">
                                            <x-loading.spinner style="width:30px; display: block !important;" />
                                        </template>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
