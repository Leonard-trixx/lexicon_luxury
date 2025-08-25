<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminUserList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind'; // Matches your UI style

    public function promote($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        $this->dispatch('user-updated');
        session()->flash('message', 'User promoted to admin.');
    }

    public function demote($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'customer';
        $user->save();

        $this->dispatch('user-updated');
        session()->flash('message', 'User demoted to customer.');
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        $this->dispatch('user-updated');
        session()->flash('message', 'User deleted.');
    }

    public function render()
    {
        return view('livewire.admin-user-list', [
            'users' => User::latest()->paginate(10) // Paginated results
        ]);
    }
}
