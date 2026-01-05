s a @extends('layouts.dash.index')

@section('title', 'Edit Setting')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Edit Setting: ' . $setting->name,
        'action_label' => 'Back to Settings',
        'action_href' => route('admin.settings.index'),
        'icon' => 'fa-list',
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 px-4 py-8 shadow-sm">
        @if ($errors->any())
            <div class="rounded-lg border border-red-400 bg-red-100 px-4 py-3 text-red-700">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-slate-50 p-6 rounded-lg border">
            <h2 class="text-xl font-semibold text-slate-700 mb-4">Edit Setting Configuration</h2>
            <form action="{{ route('admin.settings.update', $setting) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-slate-700 mb-2">Type</label>
                        <select name="type" id="type" required
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                            <option value="social" {{ old('type', $setting->type) == 'social' ? 'selected' : '' }}>
                                Social Media
                            </option>
                            <option value="contact" {{ old('type', $setting->type) == 'contact' ? 'selected' : '' }}>
                                Contact
                            </option>
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $setting->name) }}"
                            required
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                            placeholder="e.g., Facebook, Email">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="url" class="block text-sm font-medium text-slate-700 mb-2">URL or Contact</label>
                        <input type="text" name="url" id="url" value="{{ old('url', $setting->url) }}"
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                            placeholder="https:// or email/contact info">
                        @error('url')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="icon" class="block text-sm font-medium text-slate-700 mb-2">Icon Class
                            (FontAwesome)</label>
                        <input type="text" name="icon" id="icon" value="{{ old('icon', $setting->icon) }}"
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                            placeholder="fa-brands fa-facebook">
                        @error('icon')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-slate-500">Leave empty for default or use FontAwesome classes</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="color" class="block text-sm font-medium text-slate-700 mb-2">Color (Hex)</label>
                        <input type="color" name="color" id="color"
                            value="{{ old('color', $setting->color ?? '#000000') }}"
                            class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        @error('color')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="active" class="flex items-center mt-6">
                            <input type="checkbox" name="active" id="active" value="1"
                                {{ old('active', $setting->active) ? 'checked' : '' }}
                                class="rounded border-slate-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <span class="ml-2 text-sm font-medium text-slate-700">Active</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white text-base font-medium rounded-lg hover:bg-indigo-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Update Setting
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
