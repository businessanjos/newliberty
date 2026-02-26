<div id="loadLogin"
     class="d-none flex flex-col items-center min-h-screen pt-6 sm:justify-center sm:pt-0 bg-cover bg-center px-4 w-100"
     style="background-image: url('{{ Storage::disk('s3')->url('VIVA_LIBERTY.jpg') }}')">

    <div class="text-center fw-bold">
      <s class="custom-text" style="font-family: 'Montserrat', sans-serif; font-size: 40px; font-weight: 1;">
        Viva presa(o).
      </s>
      <span class="text-uppercase custom-text d-block d-md-inline" style="font-family: 'Montserrat', sans-serif; font-size: 40px;">
        <b>VIVA LIBERTY!</b>
      </span>
    </div>

    <div class="w-full max-w-md px-4 py-6 shadow-md rounded-lg mt-20 bg-login" style="margin-bottom: 25px;">
        <div>
            {{ $logo }}
        </div>
      {{ $slot }}
    </div>

    @isset($links)
        <div class="flex flex-col items-center justify-center w-full px-6 py-4 mt-6 overflow-hidden sm:max-w-md sm:rounded-lg">
            {{ $links }}
        </div>
    @endisset

    <script src="https://cdn.tailwindcss.com"></script>


<style scoped>

.shadow-sm {
    box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000),
        var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow) !important;
}

.space-y-4 > :not([hidden]) ~ :not([hidden]) {
    --tw-space-y-reverse: 0;
    margin-top: calc(1rem * calc(1 - var(--tw-space-y-reverse))) !important;
    margin-bottom: calc(1rem * var(--tw-space-y-reverse)) !important;
}
label {
    display: inline-block;
    margin-bottom: 0px !important;
}

[type="text"],
[type="email"],
[type="url"],
[type="password"],
[type="number"],
[type="date"],
[type="datetime-local"],
[type="month"],
[type="search"],
[type="tel"],
[type="time"],
[type="week"],
[type="checkbox"],
[multiple],
textarea,
select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: #fff;
    border-color: #6b7280;
    border-width: 1px;
    border-radius: 0;
    padding: 0.5rem 0.75rem;
    padding-right: 0.75rem;
    font-size: 1rem;
    line-height: 1.5rem;
    --tw-shadow: 0 0 #0000;
}
.rounded-md {
  border-radius: .375rem;
}

.border-gray-300 {
  --tw-border-opacity: 1;
  border-color: rgb(209 213 219 / var(--tw-border-opacity)) !important;
}
.border {
  border-width: 1px;
}


@media (min-width: 1024.98px) {
    .navbar-vertical.navbar-expand-md .navbar-brand {
        display: block;
        padding-top: 1rem;
        padding-bottom: 1rem;
        text-align: center;
    }
}
.p-6 {
    padding: 1.5rem !important;
}
.mt-8 {
  margin-top: 2rem !important;
}
.p-4 {
  padding: 1rem !important;
}
.mb-6 {
  margin-bottom: 1.5rem !important;
}
.border {
  border-width: 1px;
}
.rounded-lg {
  border-radius: .5rem !important;
}
.text-gray-500 {
  --tw-text-opacity: 1;
  color: rgb(107 114 128 / var(--tw-text-opacity));
}

.bg-gray-50 {
  --tw-bg-opacity: 1;
  background-color: rgb(249 250 251 / var(--tw-bg-opacity));
}
.border-gray-200 {
  --tw-border-opacity: 1;
  border-color: rgb(229 231 235 / var(--tw-border-opacity));
}
.bg-yellow-100 {
  --tw-bg-opacity: 1;
  background-color: rgb(253 246 178 / var(--tw-bg-opacity));
}
.border-yellow-300 {
  --tw-border-opacity: 1;
  border-color: rgb(250 202 21 / var(--tw-border-opacity)) !important;
}

</style>
<script>
    setTimeout(() => {
      $('#loadLogin').removeClass('d-none');
    }, 500);
</script>
</div>
