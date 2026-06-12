<x-app-layout>
<div class="p-4">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-2xl font-black">
            User Management
        </h1>

        <a href="{{ route('users.create') }}"
           class="rounded-2xl bg-emerald-600 px-5 py-3 text-white font-bold">
            + Tambah User
        </a>
    </div>

    <div class="space-y-3">
        @foreach($users as $user)
            <div class="rounded-3xl bg-white p-5 shadow">

                <div class="flex justify-between">

                    <div>
                        <h2 class="font-black">
                            {{ $user->name }}
                        </h2>

                        <p>
                            {{ $user->email }}
                        </p>

                        <span class="inline-block mt-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold">
                            {{ strtoupper($user->role) }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('users.edit',$user) }}">
                            ✏️
                        </a>

                        <form action="{{ route('users.destroy',$user) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button>
                                🗑️
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        @endforeach
    </div>

</div>
</x-app-layout>
