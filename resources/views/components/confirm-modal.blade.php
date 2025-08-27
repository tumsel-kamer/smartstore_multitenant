@props([
    'id' => 'confirm-modal',
    'title' => 'Confirm Action',
    'message' => 'Are you sure you want to perform this action?',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
    'confirmButtonClass' => 'bg-red-600 hover:bg-red-700',
    'cancelButtonClass' => 'bg-gray-500 hover:bg-gray-600'
])

<div id="{{ $id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <!-- Modal header -->
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $title }}</h3>
            
            <!-- Modal content -->
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">{{ $message }}</p>
            </div>

            <!-- Modal footer -->
            <div class="flex items-center justify-center gap-4 px-4 py-3 mt-4">
                <button type="button" onclick="closeModal('{{ $id }}')" 
                        class="px-4 py-2 text-white {{ $cancelButtonClass }} rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
                    {{ $cancelText }}
                </button>
                
                <button type="button" onclick="window.livewire.emit('confirmed')" 
                        class="px-4 py-2 text-white {{ $confirmButtonClass }} rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    {{ $confirmText }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Optional: Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('[id$="-modal"]');
    modals.forEach(modal => {
        if (event.target === modal) {
            closeModal(modal.id);
        }
    });
});
</script>