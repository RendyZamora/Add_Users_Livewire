<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Counter extends Component
{
    use WithFileUploads, WithPagination;

    #[Validate('required')]
    public $name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    #[Validate('image|max:2000|nullable')]
    public $avatar;

    public function createData()
    {
        $validate = $this->validate();



        if ($this->avatar) {
                $validate['avatar'] = $this->avatar->store('avatar', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'avatar' => $validate['avatar']
        ]);

        $this->reset();
        session()->flash('success', 'Data berhasil ditambahkan!');
    }

    public function render()
    {
        return view('livewire.counter', [
            'users' => User::latest()->paginate(4)
        ]);
    }
}
