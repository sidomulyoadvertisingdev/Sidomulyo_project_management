<div x-data="{ open:false }" class="relative">
    <button @click="open = !open" class="flex items-center gap-2">
        <span class="material-icons text-2xl">account_circle</span>
        <span class="hidden sm:inline text-gray-800 dark:text-gray-100">
            {{ Auth::user()->name }}
        </span>
    </button>

    <div x-show="open" @click.away="open=false"
         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 
                border rounded-lg shadow-lg py-2 z-50">

        <a href="{{ route('profile.edit') }}" 
           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
           Profil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                Logout
            </button>
        </form>
    </div>
</div>
