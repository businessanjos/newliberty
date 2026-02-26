<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0"> Suporte - CS </h1>
    </div>
    <div class="card custom-card">
        
        <div class="card-body">
            <form class="form" action="{{ isset($support) ? route('admin.support.update', $support->id) : route('admin.support.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($support)) @method('PUT') @endif
    
                <div class="tab-content" id="myTabContent">
                        <div class="row gy-4">
                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12">
                                <label for="name" class="form-label required">Nome</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ isset($support) ? $support->name : old('name') }}">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12">
                                <label for="email" class="form-label required">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ isset($support) ? $support->email : old('email') }}">
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div>

                            @if (!isset($support))
                                <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12">
                                    <label for="password" class="form-label required">Senha</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        value="{{ isset($support) ? $support->password : old('password') }}">
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                </div>
                            @endif
                            
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12">
                        </div>
                    </div>
            
                <div class="separator my-4"></div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('admin.support.index') }}" class="btn btn-light me-3">Voltar</a>
                    <button type="submit" data-kt-contacts-type="submit" class="btn btn-primary">
                        <span class="indicator-label">Salvar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
