<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            NEW PUBLIC PAGE
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Show logged user info --}}
                    @auth
                        <p>Name: <strong>{{ Auth::user()->name }}</strong></p>
                        <p>Email: <strong>{{ Auth::user()->email }}</strong></p>
                        <p><a href="{{ route('main_logout') }}">Logout</a></p>
                    @else
                        <p>There is no user logged in</p>
                        <p>Click <a href="{{ route('login') }}">here</a> to login</p>
                        @endauth
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
