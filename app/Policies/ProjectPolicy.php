<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function index(User $user){
        return Auth::check() && $user->haveAnyRole(["admin","viewer","editor"]);
    }
    public function create(User $user){}
    public function store(User $user){}
    public function show(User $user){}
    public function edit(User $user){}
    public function update(User $user){}
    public function destroy(User $user){}

}
