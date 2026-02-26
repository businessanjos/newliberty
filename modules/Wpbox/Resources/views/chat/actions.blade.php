<div class="d-none d-sm-block" style="text-align: right">
    <b-button v-if="!mobileChat" class="btn btn-icon btn-outline d-none" 
        v-b-modal.modal-templates 
        style="background-color: buttonface !important; border-color: buttonface; box-shadow:0px 0px 0px !important;">
         
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
            class="w-6 h-6" style="width: 20px; height:20px">
            <path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 224c0 17.7 14.3 32 32 32s32-14.3 32-32l0-224zM143.5 120.6c13.6-11.3 15.4-31.5 4.1-45.1s-31.5-15.4-45.1-4.1C49.7 115.4 16 181.8 16 256c0 132.5 107.5 240 240 240s240-107.5 240-240c0-74.2-33.8-140.6-86.6-184.6c-13.6-11.3-33.8-9.4-45.1 4.1s-9.4 33.8 4.1 45.1c38.9 32.3 63.5 81 63.5 135.4c0 97.2-78.8 176-176 176s-176-78.8-176-176c0-54.4 24.7-103.1 63.5-135.4z"/>
        </svg>
    </b-button>

    <span 
        style="background: #4c6968; padding: 6px 10px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px;">
        
        <span class="text-white">
            Follow Up
        </span>
        
        <label class="custom-toggle" style="margin: 0;"> 
            <input 
                type="checkbox" 
                v-model="activeFollowUp" 
                @click="setActiveFollowUp(activeChat.id)"
            >
            <span id="activeFollowUp" 
                :class="['rounded-circle',' custom-toggle-slider ' , { 'custom-toggle-slider-success': activeFollowUp }, { 'custom-toggle-slider-danger': !activeFollowUp }]">
            </span>
        </label>
    </span>
</div>
