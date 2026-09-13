@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<style>

:root {
    --primary: #6366f1;    
    --primary-light: #818cf8;
    --secondary: #8b5cf6;   
    --success: #10b981;     
    --warning: #f59e0b;     
    --danger: #ef4444;      
    --info: #0ea5e9;       
    --light: #f8fafc;
    --dark: #1e293b;
}
</style>

<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800"></h1>
            <p class="text-gray-600 mt-1">Ringkasan data dan aktivitas terbaru sistem</p>
        </div>
        <div class="text-sm text-gray-600 bg-gradient-to-r from-indigo-50 to-purple-50 px-4 py-2 rounded-lg">
            <i class="fas fa-calendar-alt mr-2"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-xl border border-indigo-100 p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">{{ $stats['totalUsers'] }}</h3>
                    <div class="flex items-center mt-3">
                        <span class="text-xs text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">
                            <i class="fas fa-user-plus mr-1"></i>
                            {{ $stats['todayUsers'] ?? 0 }} baru hari ini
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-indigo-600 text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Mitra -->
        <div class="bg-white rounded-xl border border-emerald-100 p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Mitra</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">{{ $stats['totalMitra'] }}</h3>
                    <div class="flex items-center mt-3">
                        <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">
                            {{ round(($stats['totalMitra'] / max($stats['totalUsers'], 1)) * 100, 1) }}% dari total users
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-xl flex items-center justify-center">
                    <i class="fas fa-handshake text-emerald-600 text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Competitions -->
        <div class="bg-white rounded-xl border border-amber-100 p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Lomba</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">{{ $stats['totalCompetitions'] }}</h3>
                    <div class="flex items-center mt-3">
                        <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                            <span class="font-bold text-emerald-600">{{ $competitionStatus['approved'] ?? 0 }}</span> approved • 
                            <span class="font-bold text-amber-600">{{ $competitionStatus['pending'] ?? 0 }}</span> pending
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl flex items-center justify-center">
                    <i class="fas fa-trophy text-amber-600 text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="bg-white rounded-xl border border-violet-100 p-6 shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Pendaftaran</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">{{ $stats['totalRegistrations'] }}</h3>
                    <div class="flex items-center mt-3">
                        <span class="text-xs text-violet-600 bg-violet-50 px-2 py-1 rounded-full">
                            {{ array_sum($registrationStats['data'] ?? []) }} dalam 7 hari terakhir
                        </span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-violet-100 to-violet-200 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-violet-600 text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Registration Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800">Pendaftaran 7 Hari Terakhir</h3>
                <span class="text-xs text-white bg-gradient-to-r from-indigo-500 to-purple-500 px-3 py-1.5 rounded-full font-medium">
                    <i class="fas fa-chart-line mr-1"></i>Live Trend
                </span>
            </div>
            <div class="h-64">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- User Growth Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800">User Baru (30 Hari)</h3>
                <span class="text-xs text-white bg-gradient-to-r from-emerald-500 to-teal-500 px-3 py-1.5 rounded-full font-medium">
                    <i class="fas fa-users mr-1"></i>Growth
                </span>
            </div>
            <div class="h-64">
                <canvas id="userGrowthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Competitions -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-md">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-indigo-50 to-white rounded-t-xl">
                <h3 class="text-lg font-bold text-gray-800">Lomba Terbaru</h3>
                <a href="{{ route('admin.competitions.index') }}" 
                   class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition-colors flex items-center">
                    Lihat semua <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
            <div class="p-6">
                @foreach($recentCompetitions as $competition)
                <div class="flex items-center justify-between py-4 border-b border-gray-100 last:border-b-0 hover:bg-gradient-to-r from-indigo-50/50 to-transparent transition-all duration-200 rounded-lg px-3">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center border-2 border-white shadow-sm">
                            @if($competition->poster)
                                <img src="{{ $competition->image_url }}" 
                                     alt="{{ $competition->title }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/default-competition.jpg') }}'">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-trophy text-amber-600"></i>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-sm text-gray-800 truncate">{{ $competition->title }}</h4>
                            <div class="flex items-center text-xs text-gray-600 mt-1">
                                <span class="truncate"><i class="fas fa-building mr-1"></i>{{ $competition->mitra->name ?? 'Unknown' }}</span>
                                <span class="mx-2">•</span>
                                <span><i class="far fa-clock mr-1"></i>{{ $competition->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    @php
                        $statusColors = [
                            'approved' => 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white',
                            'pending' => 'bg-gradient-to-r from-amber-500 to-orange-500 text-white',
                            'active' => 'bg-gradient-to-r from-blue-500 to-cyan-500 text-white',
                            'rejected' => 'bg-gradient-to-r from-red-500 to-rose-500 text-white',
                            'completed' => 'bg-gradient-to-r from-purple-500 to-violet-500 text-white',
                            'draft' => 'bg-gradient-to-r from-gray-400 to-gray-500 text-white'
                        ];
                        $statusColor = $statusColors[$competition->status] ?? $statusColors['draft'];
                    @endphp
                    <span class="text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap ml-2 shadow-sm {{ $statusColor }}">
                        {{ ucfirst($competition->status) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentCompetitions->isEmpty())
                <div class="text-center py-10">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-sm">
                        <i class="fas fa-trophy text-gray-400 text-2xl"></i>
                    </div>
                    <p class="font-bold text-gray-500">Belum ada lomba</p>
                    <p class="text-sm text-gray-400 mt-1">Tidak ada lomba yang ditemukan</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-md">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-blue-50 to-white rounded-t-xl">
                <h3 class="text-lg font-bold text-gray-800">User Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" 
                   class="text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors flex items-center">
                    Lihat semua <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>
            <div class="p-6">
                @foreach($recentUsers as $user)
                <div class="flex items-center justify-between py-4 border-b border-gray-100 last:border-b-0 hover:bg-gradient-to-r from-blue-50/50 to-transparent transition-all duration-200 rounded-lg px-3">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4f46e5&color=fff&size=100&font-size=0.5&bold=true'">
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-sm text-gray-800 truncate">{{ $user->name }}</h4>
                            <div class="flex items-center text-xs text-gray-600 mt-1">
                                <span class="truncate"><i class="fas fa-envelope mr-1"></i>{{ $user->email }}</span>
                                <span class="mx-2">•</span>
                                <span><i class="far fa-clock mr-1"></i>{{ $user->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    @php
                        $roleColors = [
                            'admin' => 'bg-gradient-to-r from-purple-500 to-pink-500 text-white',
                            'mitra' => 'bg-gradient-to-r from-blue-500 to-cyan-500 text-white',
                            'user' => 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white'
                        ];
                        $roleColor = $roleColors[$user->role] ?? $roleColors['user'];
                        
                        $roleIcons = [
                            'admin' => 'fa-crown',
                            'mitra' => 'fa-user-tie',
                            'user' => 'fa-user'
                        ];
                        $roleIcon = $roleIcons[$user->role] ?? 'fa-user';
                    @endphp
                    <span class="text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap ml-2 shadow-sm {{ $roleColor }}">
                        <i class="fas {{ $roleIcon }} mr-1.5"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentUsers->isEmpty())
                <div class="text-center py-10">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4 shadow-sm">
                        <i class="fas fa-users text-gray-400 text-2xl"></i>
                    </div>
                    <p class="font-bold text-gray-500">Belum ada user</p>
                    <p class="text-sm text-gray-400 mt-1">Tidak ada user yang ditemukan</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Competition Status Summary -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-md">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-pie mr-2 text-indigo-600"></i>Status Lomba
            </h3>
            <div class="space-y-4">
                @php
                    $statuses = [
                        'approved' => ['label' => 'Approved', 'count' => $competitionStatus['approved'] ?? 0, 'color' => 'emerald'],
                        'pending' => ['label' => 'Pending', 'count' => $competitionStatus['pending'] ?? 0, 'color' => 'amber'],
                        'rejected' => ['label' => 'Rejected', 'count' => $competitionStatus['rejected'] ?? 0, 'color' => 'red'],
                        'draft' => ['label' => 'Draft', 'count' => $competitionStatus['draft'] ?? 0, 'color' => 'gray'],
                        'active' => ['label' => 'Active', 'count' => $competitionStatus['active'] ?? 0, 'color' => 'blue'],
                        'completed' => ['label' => 'Completed', 'count' => $competitionStatus['completed'] ?? 0, 'color' => 'purple'],
                    ];
                @endphp
                @foreach($statuses as $key => $status)
                <div class="flex items-center justify-between p-3 hover:bg-gradient-to-r from-{{ $status['color'] }}-50/50 to-transparent rounded-lg transition-all duration-200">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-{{ $status['color'] }}-100 to-{{ $status['color'] }}-200 flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas 
                                @if($key == 'approved') fa-check 
                                @elseif($key == 'pending') fa-clock 
                                @elseif($key == 'rejected') fa-times 
                                @elseif($key == 'active') fa-play 
                                @elseif($key == 'completed') fa-flag-checkered 
                                @else fa-file 
                                @endif 
                                text-{{ $status['color'] }}-600 text-sm"></i>
                        </div>
                        <span class="font-medium text-gray-700">{{ $status['label'] }}</span>
                    </div>
                    <span class="font-bold text-gray-800 text-lg">{{ $status['count'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-gradient-to-br from-white to-indigo-50 rounded-xl border border-indigo-100 p-6 shadow-md">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt mr-2 text-indigo-600"></i>Statistik Cepat
            </h3>
            <div class="space-y-4">
                <div class="bg-gradient-to-r from-white to-indigo-50/50 p-4 rounded-xl border border-indigo-100">
                    <p class="text-xs font-medium text-indigo-600 mb-1">User Growth (30 hari)</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-gray-800">{{ array_sum($userGrowth['data'] ?? [0]) }}</span>
                        <span class="text-sm font-medium text-indigo-600">total</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-white to-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                    <p class="text-xs font-medium text-emerald-600 mb-1">Rata-rata User/Hari</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-gray-800">{{ round(array_sum($userGrowth['data'] ?? [0]) / max(count($userGrowth['data'] ?? [0]), 1), 1) }}</span>
                        <span class="text-sm font-medium text-emerald-600">orang</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-white to-violet-50/50 p-4 rounded-xl border border-violet-100">
                    <p class="text-xs font-medium text-violet-600 mb-1">Pendaftaran (7 hari)</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-bold text-gray-800">{{ array_sum($registrationStats['data'] ?? [0]) }}</span>
                        <span class="text-sm font-medium text-violet-600">total</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-md">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-server mr-2 text-indigo-600"></i>System Status
            </h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-emerald-50 to-white rounded-lg border border-emerald-100">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-emerald-500 mr-3 animate-pulse shadow-sm"></div>
                        <span class="font-medium text-gray-700">Application</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full border border-emerald-200">
                        Online
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-white rounded-lg border border-blue-100">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-blue-500 mr-3 shadow-sm"></div>
                        <span class="font-medium text-gray-700">Database</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full border border-blue-200">
                        Connected
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-amber-50 to-white rounded-lg border border-amber-100">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-amber-500 mr-3 shadow-sm"></div>
                        <span class="font-medium text-gray-700">Storage</span>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full border border-amber-200">
                        Normal
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-violet-50 to-white rounded-lg border border-violet-100">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-violet-500 mr-3 shadow-sm"></div>
                        <span class="font-medium text-gray-700">Uptime</span>
                    </div>
                    <span class="font-bold text-violet-600">99.9%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Mitra Requests Section -->
    @if(isset($recentMitraRequests) && $recentMitraRequests->count() > 0)
    <div class="bg-gradient-to-br from-white to-indigo-50 rounded-xl border border-indigo-100 shadow-lg overflow-hidden">
        <div class="px-6 py-4 flex justify-between items-center bg-gradient-to-r from-indigo-500 to-purple-500">
            <h3 class="text-lg font-bold text-white">Permintaan Mitra Terbaru</h3>
            <a href="{{ route('admin.users.index', ['mitra_request' => 'pending']) }}" 
               class="text-sm text-white hover:text-indigo-100 font-medium transition-colors flex items-center">
                Lihat Semua <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recentMitraRequests as $request)
                <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-gray-200 hover:border-indigo-200 hover:shadow-md transition-all duration-200">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="relative">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center border-2 border-white shadow-sm">
                                <i class="fas fa-user-tie text-indigo-600"></i>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-bold text-sm text-gray-800">{{ $request->user->name }}</h4>
                            <p class="text-xs text-gray-600 truncate"><i class="fas fa-building mr-1"></i>{{ $request->organization_name }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="far fa-clock mr-1"></i>{{ $request->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <form action="{{ route('admin.users.upgrade-mitra', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white rounded-lg font-bold text-sm transition-all duration-200 flex items-center shadow-md hover:shadow-lg hover:scale-105"
                                    onclick="return confirm('Approve {{ $request->user->name }} sebagai mitra?')">
                                <i class="fas fa-check mr-2"></i> Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.users.downgrade-user', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="px-4 py-2 bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white rounded-lg font-bold text-sm transition-all duration-200 flex items-center shadow-md hover:shadow-lg hover:scale-105"
                                    onclick="return confirm('Tolak permintaan mitra dari {{ $request->user->name }}?')">
                                <i class="fas fa-times mr-2"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Registration Chart
    const registrationCtx = document.getElementById('registrationChart');
    if (registrationCtx) {
        new Chart(registrationCtx, {
            type: 'line',
            data: {
                labels: @json($registrationStats['labels'] ?? []),
                datasets: [{
                    label: 'Pendaftaran',
                    data: @json($registrationStats['data'] ?? []),
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1f2937',
                        bodyColor: '#4b5563',
                        borderColor: '#8b5cf6',
                        borderWidth: 2,
                        padding: 12,
                        cornerRadius: 8,
                        boxShadow: '0 4px 12px rgba(0, 0, 0, 0.1)',
                        callbacks: {
                            label: function(context) {
                                return `📝 Pendaftaran: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                }
            }
        });
    }

    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart');
    if (userGrowthCtx) {
        new Chart(userGrowthCtx, {
            type: 'bar',
            data: {
                labels: @json($userGrowth['labels'] ?? []),
                datasets: [{
                    label: 'User Baru',
                    data: @json($userGrowth['data'] ?? []),
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(16, 185, 129, 0.9)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(16, 185, 129, 0.9)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(16, 185, 129, 0.9)',
                        'rgba(16, 185, 129, 0.8)'
                    ],
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1f2937',
                        bodyColor: '#4b5563',
                        borderColor: '#10b981',
                        borderWidth: 2,
                        padding: 12,
                        cornerRadius: 8,
                        boxShadow: '0 4px 12px rgba(0, 0, 0, 0.1)',
                        callbacks: {
                            label: function(context) {
                                return `👤 User baru: ${context.raw} orang`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    }
});
</script>

<style>
/* Custom animations */
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

.float-animation {
    animation: float 3s ease-in-out infinite;
}

/* Gradient text */
.gradient-text {
    background: linear-gradient(45deg, #6366f1, #8b5cf6, #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Smooth transitions */
.hover-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(45deg, #c7d2fe, #a5b4fc);
    border-radius: 10px;
    border: 2px solid #f1f5f9;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(45deg, #a5b4fc, #818cf8);
}

/* Pulse animation for status */
@keyframes statusPulse {
    0%, 100% {
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    50% {
        opacity: 0.8;
        box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
    }
}

.animate-pulse {
    animation: statusPulse 2s infinite;
}

/* Card glow effect */
.card-glow {
    box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
}

.card-glow:hover {
    box-shadow: 0 0 30px rgba(99, 102, 241, 0.2);
}
</style>
@endsection