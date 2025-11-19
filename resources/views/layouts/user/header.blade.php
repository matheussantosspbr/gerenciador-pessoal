<header class="border-b-2 border-gray-200 fixed top-0 right-0 w-4/5">
  <nav class="mx-auto flex max-w-7xl items-center justify-end p-6 lg:px-8" aria-label="Global">
    <div class="flex lg:flex-1">
      <a href="{{route('dashboard')}}" class="-m-1.5 p-1.5">
        <span class="sr-only">Your Company</span>
        <img class="h-8 w-auto" src="https://tailwindui.com/plus/img/logos/mark.svg?color=indigo&shade=600" alt="">
      </a>
    </div>
    <div class="relative">
      <button id="btnAuthPofile" class="inline-block rounded-md border border-transparent bg-indigo-600 px-2 py-1 text-center font-medium text-sm text-white hover:bg-indigo-700">
        {{ Auth::user()->email }} <i class="fa-solid fa-caret-down ml-2"></i>
      </button>

      <div id="admModalShow" class="absolute -left-10 z-10 mt-4 flex w-screen max-w-max -translate-x-1/2 px-4 opacity-0 translate-y-2 scale-95 pointer-events-none transition-all duration-300 ease-out">
        <div class="w-screen max-w-xs flex-auto overflow-hidden rounded-3xl bg-white text-sm/6 ring-1 shadow-lg ring-gray-900/5">
          <div class="p-4">
            <div class="group flex flex-row gap-x-6 rounded-lg p-4 hover:bg-gray-50">
              <div class="mt-1 flex size-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                <i class="fa-solid fa-gear"></i>
              </div>
              <a href="#" class="font-semibold text-gray-900 flex justify-center items-center">
                <button type="submit">Settings</button>
              </a>
              </div>
            <div class="group flex flex-row gap-x-6 rounded-lg p-4 hover:bg-gray-50">
              <div class="mt-1 flex size-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                <i class="fa-solid fa-right-from-bracket"></i>
              </div>
              <form method="POST" action="#" class="font-semibold text-gray-900 flex justify-center items-center">
                @csrf
                <button type="submit">Logout</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</header>

<script>
  $('#btnAuthPofile').click(function (e) { 
    e.preventDefault();
    
    let modal = $('#admModalShow');

    if (modal.hasClass('opacity-0')) {
      // Mostrar o menu
      modal.removeClass('opacity-0 translate-y-2 scale-95 pointer-events-none');
      modal.addClass('opacity-100 translate-y-0 scale-100');
    } else {
      // Esconder o menu com animação
      modal.removeClass('opacity-100 translate-y-0 scale-100');
      modal.addClass('opacity-0 translate-y-2 scale-95 pointer-events-none');
    }
  });
</script>
