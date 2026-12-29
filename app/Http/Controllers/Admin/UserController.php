<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $items = User::query()
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('items', 'search'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['item' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Admins cannot demote or disable themselves
        if ($user->is($request->user()) && ($data['role'] !== 'admin' || ! $data['is_active'])) {
            return back()->withErrors(['role' => __('You cannot demote or disable your own account.')]);
        }

        $user->fill($request->safe()->only(['name', 'phone']));
        $user->forceFill(['role' => $data['role'], 'is_active' => $data['is_active']])->save();

        return redirect()->route('admin.users.index')->with('success', __('Saved successfully.'));
    }
}
