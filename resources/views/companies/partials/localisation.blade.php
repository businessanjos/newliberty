<h6 class="heading-small text-muted mb-4">{{ __('Localisation') }}</h6>
<!-- Currency and conversation only in QR -->
@include('partials.fields',['fields'=>[
['ftype'=>'select','name'=>"Moeda",'id'=>"currency",'required'=>true,'value'=>$currency,'data'=>config('config.env')[2]['fields'][3]['data']],
['name'=>'Conversão de moeda', 'additionalInfo'=>'Algumas moedas necessitam que este campo esteja desmarcado. Por padrão, deve ser selecionado', 'id'=>'do_covertion', 'value'=>$company->do_covertion==1, 'ftype'=>'bool'],

]])



