@extends('layouts.app', ['title' => __('Chat'), 'hideActions'=>true ])
@section('head')
<style>

.custom-toggle-slider-danger:before {
    background-color: #ff0000 !important;
}
</style>
@endsection
@section('content')
@include('admin.navbars.navs.auth')
<div class="col-12">
    @include('partials.flash')
</div>
<div class="container-fluid" id="chatList">
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>
    <div class="row heade pt-1 pt-md-6" style="margin-top: 18px; ">
        <div v-if="conversationsShown" class="col-lg-3 col-md-5 col-12">
            @include('wpbox::chat.conversations')
        </div>
        <div class="justify-content-center col-lg-8 col-md-3 col-12 mt-3 mobile-hidden" v-if="!activeChat.name" >
            <div class="d-flex justify-content-center mb-3">
                <div class="icon-circle d-flex align-items-center justify-content-center">
                    <i class="fa-regular fa-paper-plane fa-2xl"></i>
                </div>
            </div>
            <div class="d-flex justify-content-center">
                <h1>Liberty Chat</h1>
            </div>
            <div class="d-flex justify-content-center">
                <span class="text-muted">Selecione uma conversa para começar</span>
            </div>
        </div>

        <div v-cloak id="chatAndTools" class="col-lg-9 col-md-7 col-12" v-if="activeChat&&activeChat.name" style="padding-left:0px !important; padding-right:4px !important;" >
            @include('wpbox::chat.chat')
            @include('wpbox::chat.tools')
        </div>
    </div>
</div>
@include('wpbox::chat.scripts')
@include('wpbox::chat.onesignal')
<script src="{{ asset('vendor/emoji/emojiPicker.js') }}">
@endsection
