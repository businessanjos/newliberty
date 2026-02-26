<?php
$availableLanguagesENV = config('settings.front_languages');
$exploded = explode(',', $availableLanguagesENV);
$availableLanguages = [];
for ($i = 0; $i < count($exploded); $i += 2) {
    $availableLanguages[$exploded[$i]] = $exploded[$i + 1];
}
$locale =isset($locale)?$locale:(Cookie::get('lang') ? Cookie::get('lang') : config('settings.app_locale'));
?>
@if(isset($availableLanguages)&&count($availableLanguages)>1&&isset($locale))


<div x-data="{ isOpen: false }" @mouseenter="isOpen = true" @mouseleave="isOpen = false"
            class="relative py-3">
            <div x-show="isOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-1"
                class="absolute left-0 z-20 z-30 w-full p-3 mt-3 -ml-0 space-y-2 overflow-hidden transform bg-white shadow-lg lg:left-1/2 lg:-ml-24 md:w-48 rounded-xl ring-1 ring-black ring-opacity-5"
                data-rounded="rounded-xl" data-rounded-max="rounded-full" style="display: none;">
                @foreach ($availableLanguages as $short => $lang)
                <a href="?lang={{ $short }}"
                    class="block px-4 py-3 text-sm text-gray-700 capitalize cursor-pointer hover:bg-gray-50 rounded-xl hover:text-gray-800"
                    data-rounded="rounded-xl">
                    {{ __($lang) }}
                </a>
                @endforeach
               
            </div>
        </div>
@endif