@extends('admin.layouts.app')

@section('title', 'Contacts')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Contacts</h2>
            <p class="mt-1 text-sm text-gray-500">Manage all your contact inquiries here.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 bg-teal-50 text-teal-600 rounded-full flex items-center justify-center text-3xl mb-4">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Contacts Management</h3>
        <p class="text-gray-500 max-w-lg">This section will allow you to manage your contact inquiries. Content coming soon.</p>
    </div>
@endsection
