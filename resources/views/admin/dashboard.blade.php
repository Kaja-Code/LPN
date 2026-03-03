@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Overview</h2>
            <p class="mt-1 text-sm text-gray-500">Welcome back, <span class="font-semibold admin-name">Admin</span>!</p>
        </div>
        <div class="flex gap-3">
            <button class="bg-white border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors shadow-sm">
                <i class="fa-solid fa-download mr-2 text-gray-400"></i> Download Report
            </button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i> Add Property
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-house"></i>
                </div>
                <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Total Properties</h3>
            <p class="text-2xl font-bold text-gray-900">1,284</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">+4%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Active Agents</h3>
            <p class="text-2xl font-bold text-gray-900">85</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="text-red-500 text-xs font-bold bg-red-50 px-2 py-1 rounded-full">-2%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Monthly Users</h3>
            <p class="text-2xl font-bold text-gray-900">12,450</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
                <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">+18%</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Revenue</h3>
            <p class="text-2xl font-bold text-gray-900">$84,254</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col items-center justify-center text-center">
        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-3xl mb-4">
            <i class="fa-solid fa-rocket"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Welcome to your New Dashboard</h3>
        <p class="text-gray-500 max-w-lg">We've upgraded your admin experience with Tailwind CSS and Font Awesome. Explore the new features and improved responsiveness.</p>
    </div>
@endsection