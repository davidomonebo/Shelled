@extends('layouts.dash.index')

@section('title', 'Manage Users')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Manage Users',
        'action_label' => 'Create New User',
        'action_href' => route('admin.users.create'),
    ])

    <section class="container mx-auto flex flex-col gap-6 px-4 py-8">
        <header class="flex flex-col items-center justify-between gap-4 sm:flex-row">
            <h2 class="text-2xl font-bold text-slate-800">All Users</h2>

            <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-2">
                <input type="search" name="q" placeholder="Search users..."
                    class="h-10 rounded border border-slate-300 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="{{ request('q') }}">
                <button type="submit" class="h-10 rounded bg-indigo-600 px-4 font-semibold text-white hover:bg-indigo-700">
                    Search
                </button>
            </form>
        </header>

        @if ($users->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white py-10 text-center shadow-sm">
                <p class="text-lg text-slate-600">No users found.</p>
                <a href="{{ route('admin.users.create') }}"
                    class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                    Create User
                </a>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">ID
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Name
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Email</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Role
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Created At</th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($users as $user)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-800">
                                    {{ $user->id }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $user->first_name }}
                                    {{ $user->last_name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ ucfirst($user->role) }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $user->created_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="mr-3 text-indigo-600 hover:text-indigo-900">View</a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="mr-3 text-blue-600 hover:text-blue-900">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?')">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
    </section>
@endsection
