@extends('layouts.dash.index')

@section('title', 'User Details')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'User: ' . $user->first_name . ' ' . $user->last_name,
        'action_label' => 'Back to Users',
        'action_href' => route('admin.users.index'),
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 px-4 py-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800">User Information</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <p class="font-semibold text-slate-600">ID:</p>
                <p class="text-slate-800">{{ $user->id }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">First Name:</p>
                <p class="text-slate-800">{{ $user->first_name }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Last Name:</p>
                <p class="text-slate-800">{{ $user->last_name }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Email:</p>
                <p class="text-slate-800">{{ $user->email }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Phone:</p>
                <p class="text-slate-800">{{ $user->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Role:</p>
                <p class="text-slate-800">{{ ucfirst($user->role) }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Member Since:</p>
                <p class="text-slate-800">{{ $user->created_at ? $user->created_at->format('M d, Y H:i') : 'N/A' }}</p>
            </div>
            <div>
                <p class="font-semibold text-slate-600">Last Updated:</p>
                <p class="text-slate-800">{{ $user->updated_at ? $user->updated_at->format('M d, Y H:i') : 'N/A' }}</p>
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('admin.users.edit', $user) }}"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition-colors hover:bg-indigo-700">
                Edit User
            </a>
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2 text-white transition-colors hover:bg-red-700">
                    {{ $user->is_active ? 'Deactivate User' : 'Activate User' }}
                </button>
            </form>
        </div>
    </section>
@endsection
