<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0"> Mensagem Follow Up </h1>
    </div>
    <div class="card custom-card">
        
        <div class="card-body">
            <form class="form" action="{{ isset($media) ? route('upload-media.update', $media->id) : route('upload-media.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($media)) @method('PUT') @endif
    
                <div class="tab-content" id="myTabContent">
                        <div class="row gy-4">
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                <label for="description" class="form-label">Descrição</label>
                                <textarea class="form-control" id="description" name="description" rows="6">{{ $media->description ?? old('description') }}</textarea>
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </div>
                           
                            <input type="hidden" name="type" value="2">

                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                <label for="media" class="form-label">
                                    Mídia 
                                    @if (empty($media->media))
                                    @endif
                                </label>
                                <input type="file" class="form-control text-dark" id="media" name="media" accept=".mp4,.mp3,.ogg,.wav,.webm,.png,.jpg,.jpeg,.gif,.pdf,video/mp4,video/webm,audio/mp3,audio/mp4,audio/ogg,audio/wav,image/png,image/jpeg,image/gif,application/pdf" >
                                <span class="text-danger">{{ $errors->first('media') }}</span>
                                <span class="mt-2 text-danger">Tamanho máximo permitido 15Mb</span>
                                @if (!empty($media->media))
                                <div class="mt-2">
                                    <p>Arquivo atual: 
                                        <a href="{{ Storage::disk('s3')->url( $media->media) }}"
                                            target="_blank" download class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-cloud-arrow-down-fill"></i> Visualizar 
                                        </a>
                                    </p>
                                </div>
                                @endif
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12">
                        </div>
                    </div>
            
                <div class="separator my-4"></div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('follow-up-rule.create', ['tab' => 'medias']) }}" class="btn btn-light me-3">Voltar</a>
                    <button type="submit" data-kt-contacts-type="submit" class="btn btn-primary">
                        <span class="indicator-label">Salvar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
