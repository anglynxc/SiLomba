<!-- resources/views/admin/dashboard/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalUsers'] }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-green-600">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>{{ round(($stats['totalUsers'] / max($userGrowth['data'][0] ?? 1, 1)) * 100 - 100, 1) }}% growth</span>
            </div>
        </div>

        <!-- Pending Mitra Requests Stat Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <i class="fas fa-clock text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Pending Mitra Requests</p>
                    <h3 class="text-2xl font-bold">{{ $stats['pendingMitraRequests'] ?? 0 }}</h3>
                    <a href="{{ route('admin.users.index', ['mitra_request' => 'pending']) }}" 
                       class="text-orange-600 hover:text-orange-700 text-sm mt-1 inline-block">
                        Review Requests →
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Mitra -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-handshake text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Mitra</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalMitra'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ round(($stats['totalMitra'] / max($stats['totalUsers'], 1)) * 100, 1) }}% dari total users
            </div>
        </div>

        <!-- Total Competitions -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-trophy text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Lomba</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalCompetitions'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ $competitionStatus['approved'] }} approved, {{ $competitionStatus['pending'] }} pending
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalRegistrations'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ array_sum($registrationStats['data'] ?? []) }} pendaftaran 7 hari terakhir
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Registration Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Pendaftaran 7 Hari Terakhir</h3>
            <div class="h-64">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- Competition Status Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Status Lomba</h3>
            <div class="h-64">
                <canvas id="competitionStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- User Growth Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Pertumbuhan User (30 Hari)</h3>
        <div class="h-64">
            <canvas id="userGrowthChart"></canvas>
        </div>
    </div>

    <!-- Recent Mitra Requests Section -->
    @if(isset($recentMitraRequests) && $recentMitraRequests->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">Recent Mitra Requests</h3>
            <a href="{{ route('admin.users.index', ['mitra_request' => 'pending']) }}" 
               class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                View All →
            </a>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recentMitraRequests as $request)
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $request->user->avatar ?: 'https://via.placeholder.com/40' }}" 
                             alt="{{ $request->user->name }}" 
                             class="w-10 h-10 rounded-full">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $request->user->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $request->organization_name }}</p>
                            <p class="text-xs text-gray-500">{{ $request->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <form action="{{ route('admin.users.upgrade-mitra', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700"
                                    onclick="return confirm('Approve {{ $request->user->name }} as mitra?')">
                                Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.users.downgrade-user', $request->user->id) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700"
                                    onclick="return confirm('Reject {{ $request->user->name }}\'s mitra request?')">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Competitions -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Lomba Terbaru</h3>
            </div>
            <div class="p-6">
                @foreach($recentCompetitions as $competition)
                <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $competition->poster ?: 'https://via.placeholder.com/40' }}" 
                             alt="{{ $competition->title }}" class="w-10 h-10 rounded-lg object-cover">
                        <div>
                            <h4 class="font-semibold text-sm">{{ Str::limit($competition->title, 40) }}</h4>
                            <p class="text-xs text-gray-500">Oleh: {{ $competition->mitra->name }}</p>
                        </div>
                    </div>
                    <span class="inline-block px-2 py-1 text-xs rounded 
                        {{ $competition->status == 'approved' ? 'bg-green-100 text-green-800' : 
                           ($competition->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($competition->status) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentCompetitions->isEmpty())
                <div class="text-center py-4 text-gray-500">
                    <i class="fas fa-trophy text-2xl mb-2"></i>
                    <p>Belum ada lomba</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">User Terbaru</h3>
            </div>
            <div class="p-6">
                @foreach($recentUsers as $user)
                <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $user->avatar ?: 'https://via.placeholder.com/40' }}" 
                             alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                        <div>
                            <h4 class="font-semibold text-sm">{{ $user->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded 
                        {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 
                           ($user->role == 'mitra' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                @endforeach
                
                @if($recentUsers->isEmpty())
                <div class="text-center py-4 text-gray-500">
                    <i class="fas fa-users text-2xl mb-2"></i>
                    <p>Belum ada user</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.index') }}" 
               class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition duration-300">
                <i class="fas fa-users text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold text-blue-700">Kelola User</p>
            </a>
            <a href="{{ route('admin.competitions.index') }}" 
               class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition duration-300">
                <i class="fas fa-trophy text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold text-green-700">Kelola Lomba</p>
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center hover:bg-yellow-100 transition duration-300">
                <i class="fas fa-tags text-yellow-600 text-2xl mb-2"></i>
                <p class="font-semibold text-yellow-700">Kelola Kategori</p>
            </a>
            <a href="{{ route('admin.users.index', ['mitra_request' => 'pending']) }}" 
               class="bg-orange-50 border border-orange-200 rounded-lg p-4 text-center hover:bg-orange-100 transition duration-300">
                <i class="fas fa-clock text-orange-600 text-2xl mb-2"></i>
                <p class="font-semibold text-orange-700">Review Mitra</p>
            </a>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Competition Status Chart
    const competitionCtx = document.getElementById('competitionStatusChart');
    if (competitionCtx) {
        new Chart(competitionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected', 'Draft', 'Active', 'Completed'],
                datasets: [{
                    data: [
                        {{ $competitionStatus['approved'] ?? 0 }},
                        {{ $competitionStatus['pending'] ?? 0 }},
                        {{ $competitionStatus['rejected'] ?? 0 }},
                        {{ $competitionStatus['draft'] ?? 0 }},
                        {{ $competitionStatus['active'] ?? 0 }},
                        {{ $competitionStatus['completed'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#10b981',
                        '#f59e0b', 
                        '#ef4444',
                        '#6b7280',
                        '#3b82f6',
                        '#8b5cf6'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart');
    if (userGrowthCtx) {
        new Chart(userGrowthCtx, {
            type: 'line',
            data: {
                labels: @json($userGrowth['labels'] ?? []),
                datasets: [{
                    label: 'Total Users',
                    data: @json($userGrowth['data'] ?? []),
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>
@endsection