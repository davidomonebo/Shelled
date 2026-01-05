@extends('layouts.dash.index')

@section('title', 'My Profile')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'My Profile',
        'action_label' => null,
        'action_href' => null,
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 px-4 py-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800">Profile Information</h2>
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
    </section>
@endsection
