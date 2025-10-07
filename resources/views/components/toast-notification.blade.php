<!-- add Success message -->
<div class="absolute inset-x-0 top-5 z-50">
    @if (session('success'))
        <div x-data="{ show:true }" x-show="show" x-transition x-init="setTimeout(()=> show = false,3000)"
            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-lg shadow-md" role="alert">
            <strong class=" font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>

    @endif
</div>