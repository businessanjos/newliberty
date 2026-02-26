<div class="modal fade" tabindex="-1" id="scheduleModal">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" id="content-schedule-modal">

      <div class="modal-header modal-schedule-header">
        <div>
            <h2 class="modal-title" id="modal-schedule-title"></h2>
            <p class="caption-text m-0" id="modal-schedule-date"></p>
        </div>
        <button type="button" class="btn-close" id="button-close-show-event-modal" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body modal-schedule-body">
        <input type="hidden" id="modal-schedule-google-event-id">
        <span class="body-text mb-3 d-flex gap-2">
            <span class="d-flex align-items-center justify-content-center">
                <span class="rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px; font-weight: 600; color: #b59c6f; font-size: 16px; background-color: #ECE8E0; }}" id="modal-schedule-creator-rounded">
                </span>
            </span>
            <div class="d-flex flex-column">
                <span class="d-flex">
                    <span id="modal-schedule-creator"></span>
                    <p class="caption-text ml-1 m-0">(organizador)</p>
                </span>
                <p class="caption-text m-0" id="modal-schedule-is-my-event"></p>
            </div>
        </span>

        <span class="body-text mb-1">
            <i class="bi bi-clock icon-schedule"></i>
            <span id="modal-schedule-hour"></span>
        </span>

        <span class="body-text mb-1" id="span-location">
            <i class="bi bi-geo-alt icon-schedule"></i>
            <a id="modal-schedule-location"></a>
        </span>

        <span class="body-text mb-1">
            <i class="bi bi-link-45deg icon-schedule"></i>
            <a id="modal-schedule-calendar-link"></a>
        </span>

        <span class="body-text mb-1" id="span-meet-link">
            <i class="bi bi-camera-video icon-schedule"></i>
            <a id="modal-schedule-meet-link">Link da videoconferência no meet</a>
            <i class="fa fa-clone ml-2" id="copy-meet-link" title="Copiar link"></i>
        </span>

        <span class="body-text mb-1" id="span-attendees">
            <span>
                <i class="bi bi-people icon-schedule"></i>
            </span>
            <span id="modal-schedule-attendees" title="Participantes"></span>
        </span>

        <span id="span-divisor"></span>

        <span class="body-text mb-1" id="span-description">
            <span id="modal-schedule-description"></span>
        </span>
      </div>

      <div class="modal-footer justify-content-between">
        <div class="d-flex gap-2">
            <div class="spinner-border text-danger d-none" id="spinner-delete-event" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <button type="button" class="btn btn-sm btn-warning" id="button-delete-event">
                <i class="bi bi-trash"></i> Deletar evento
            </button>
            <button type="button" class="btn btn-sm btn-info" id="button-open-edit-event">
                <i class="bi bi-pen"></i> Editar evento
            </button>
        </div>

        <div>
            <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal">
                OK
            </button>
        </div>
      </div>

    </div>
  </div>
</div>
