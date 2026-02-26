<div class="card card-profile bg-secondary shadow">
    <div class="card-header">
        <h5 class="h3 mb-0">{{ __("Subscription plan")}}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('update.plan')}}" >
            @csrf
            <input type="hidden" name="user_id" value="{{ $company->user->id }}">
            <input type="hidden" name="company_id" value="{{ $company->id }}">
            @include('partials.fields',['fields'=>[
                [
                    'class'=>'col-12',
                    'ftype'=>'select',
                    'name'=>"Plano Atual",
                    'id'=>"plan_id",
                    'data'=>$plans,
                    'required'=>true,
                    'value'=>$company->plan_id ?? ''
                ],
            ]])
           <div class="row m-3">
                <!-- THIS IS SPECIAL -->
                <div class="col-md-6">
                    <label class="form-control-label">Visualizar Plano Especial? </label>
                    <div class="custom-control custom-radio mb-3">
                        <input class="form-control form-check-input " type="checkbox" {{ $company->visible_plan_special == 1 ? 'checked' : '' }} name="visible_plan_special" value="1">
                    </div>
                </div>
            </div>

            <div class="m-3 form-check">
                <label for="visible_plan_special"></label>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success mt-4">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
