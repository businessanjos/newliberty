<div wire:ignore.self class="modal fade" id="journeyModal{{ $journey->id }}" tabindex="-1" aria-labelledby="journeyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="journeyModalLabel">Pré visualização - {{ $journey->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @foreach ($journey->followUpMessages as $message) 
                    <div>
                        <h3>
                            <i class="fa-regular fa-comment"></i>
                            {{ \Illuminate\Support\Str::limit($message->media->description ?? $message->media->image_name, 50) }}
                        </h3>    
                        <p>
                          Após:  {{ \Carbon\CarbonInterval::minutes($message->time)->cascade()->forHumans(['parts' => 2]) }}
                        </p>
                    </div>    
                
                @endforeach
            </div>
        </div>
    </div>
</div>
