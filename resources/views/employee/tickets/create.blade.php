<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-1">
            <div class="flex items-center space-x-3">
                <div class="w-1.5 h-7 bg-blue-600 rounded-full"></div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    {{ __('Create New Ticket') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
                    <p class="font-bold text-sm mb-1">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden">
                <div class="bg-gray-50 px-8 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-600 uppercase text-[10px] tracking-widest">Ticket Form Details</h3>
                </div>
                
                <div class="p-8">
                    <form action="{{ route('employee.tickets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            {{-- <div>
                                <label for="category_id" class="block text-[10px] font-bold text-gray-900 uppercase mb-2 ml-1">Category</label>
                                <select name="category_id" id="category_id"
                                        class="w-full border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 py-3 text-sm font-medium transition">
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div>
                                <label for="category_id"
                                    class="block text-[10px] font-bold text-gray-900 uppercase mb-2 ml-1">
                                    Category
                                </label>

                                <select name="category_id" id="category_id"
                                    class="w-full border-gray-300 rounded-xl
                                        bg-gray-50 text-gray-900
                                        focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500
                                        py-3 text-sm font-bold transition">

                                    <option value="" style="color:#6b7280;">
                                        -- Select Category --
                                    </option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                                            style="color:#111827;">
                                            {{ $category->name_categories }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="title" class="block text-[10px] font-bold text-gray-500 uppercase mb-2 ml-1">Title</label>
                                <input type="text" name="title" id="title" 
                                       value="{{ old('title') }}"
                                       class="w-full border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 py-3 text-sm font-medium transition"
                                       placeholder="Short summary of your issue">
                            </div>
                        </div>

                        <div class="mb-8">
                            <label for="description" class="block text-[10px] font-bold text-gray-500 uppercase mb-2 ml-1">Detailed Description</label>
                            <textarea name="description" id="description" rows="5"
                                      class="w-full border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm transition"
                                      placeholder="Please explain your issue in detail...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-8">
                            <label for="attachment" class="block text-[10px] font-bold text-gray-500 uppercase mb-2 ml-1">Attachment (Optional)</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col w-full h-32 border-2 border-dashed border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-300 transition cursor-pointer">
                                    <div class="flex flex-col items-center justify-center pt-7">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                        <p class="pt-1 text-xs tracking-wider text-gray-400 font-bold">Select a file</p>
                                    </div>
                                    <input type="file" name="attachment" id="attachment" class="opacity-0" />
                                </label>
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 border-t border-gray-50">
                            <button type="submit" 
                                    class="px-10 py-3 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95">
                                Submit Ticket
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>