<div class="tab-content orders-filters">
    <form>
        <div class="row col-12 ">
            @include('partials.fields',['fields'=>isset($filterFields)?$filterFields:$fields])
        </div>

        <div class="col-md-12 offset-md-12">
            {{-- @if ($parameters)
                <div class="col-md-4">
                    <a href="{{ Request::url() }}" class="btn btn-sm ">{{ __('crud.clear_filters') }}</a>
                </div>
                <div class="col-md-4">
                <a href="{{Request::fullUrl()."&report=true" }}" class="btn btn-sm btn-success">{{ __('crud.download_report') }}</a>
                </div>
            @else
                <div class="col-md-8"></div>
            @endif --}}

            <div >
                <button type="submit" class="btn btn-sm btn-primary ">Filtrar</button>
            </div>
        </div>
    </form>
</div>