<div>
    <h3 class="font-medium mx-auto w-fit mt-7 text-xl">ADD USERS</h3>
    <hr class="w-1/2 mx-auto">
    <div class="flex justify-center mt-7">

        <form wire:submit.prevent="createData">
            <fieldset class="fieldset mx-auto bg-base-200 border-base-300 rounded-box w-xs border p-4">

                @if (session('success'))
                    <div class="w-xs  bg-green-400">{{ session('success') }}</div>
                @endif
                <legend class="fieldset-legend">Tambah Data</legend>

                <label for="email" class="label">Email</label>
                <input wire:model="email" id="email" type="email" name="email" class="input" />
                @error('email')
                    <div>{{ $message }}</div>
                @enderror

                <label class="label">Name</label>
                <input type="text" wire:model="name" name="name" class="input" />
                @error('name')
                    <div>{{ $message }}</div>
                @enderror

                <label class="label">Password</label>
                <input wire:model="password" type="password" name="password" class="input" />
                @error('password')
                    <div>{{ $message }}</div>
                @enderror
                <input wire:model="avatar" accept="image/jpg, image/jpeg" type="file" class="file-input mt-2" />
                @error('avatar')
                    <div>{{ $message }}</div>
                @enderror
                @if ($avatar)
                    <img class="w-20 mt-2" src="{{ $avatar->temporaryUrl() }}" alt="">
                @endif

                <button class="btn btn-neutral mt-4" title="Tambah Data">
                    Tambah data
                </button>
            </fieldset>
        </form>


        <ol class="w-xs mt-2 ml-10">
            @foreach ($users as $user)
                <li class="flex justify-between gap-x-6 py-5">
                    <div class="flex min-w-0 gap-x-4">
                        <img src="{{ $user->avatar ? Storage::url($user->avatar) : asset('img/default-avatar.jpg') }}" alt=""
                            class="size-12 flex-none rounded-full bg-gray-50" />
                        <div class="min-w-0 flex-auto">
                            <p class="text-sm/6 font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="mt-1 truncate text-xs/5 text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="hidden shrink-0 sm:flex sm:flex-col sm:items-end">
                        <p class="mt-1 text-xs/5 text-gray-500">Last seen <time datetime="2023-01-23T13:23Z">{{$user->created_at->diffForHumans()}}</time>
                        </p>
                    </div>
                </li>
            @endforeach
        </ol>

    </div>
    <div class="w-1/2 m-auto mt-7">
        {{ $users->links() }}
    </div>
</div>
