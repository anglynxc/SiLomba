<div class="flex items-center space-x-2">
    <a href="{{ route('admin.competitions.show', $competition->id) }}" 
       class="text-blue-600 hover:text-blue-800 transition duration-200"
       title="Lihat Detail">
        <i class="fas fa-eye"></i>
    </a>

    @if($competition->status === 'pending')
    <form action="{{ route('admin.competitions.approve', $competition->id) }}" method="POST">
        @csrf
        <button type="submit" 
                class="text-green-600 hover:text-green-800 transition duration-200"
                onclick="return confirm('Setujui lomba ini?')"
                title="Setujui">
            <i class="fas fa-check"></i>
        </button>
    </form>
    @endif

    @if($competition->status === 'pending')
    <button type="button" 
            onclick="openRejectModal({{ $competition->id }})"
            class="text-red-600 hover:text-red-800 transition duration-200"
            title="Tolak">
        <i class="fas fa-times"></i>
    </button>
    @endif

    @if($competition->canBeDeletedByAdmin)
    <form action="{{ route('admin.competitions.destroy', $competition->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="text-red-600 hover:text-red-800 transition duration-200"
                onclick="return confirm('Hapus lomba ini?')"
                title="Hapus">
            <i class="fas fa-trash"></i>
        </button>
    </form>
    @endif
</div>