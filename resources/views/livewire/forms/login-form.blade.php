<!-- resources/views/livewire/forms/login-form.blade.php -->
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-center">Admin Login (Demo)</h1>

    <form wire:submit.prevent="authenticate">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" wire:model.defer="email" placeholder="you@gmail.com"
                   class="w-full border px-3 py-2 rounded" />
            @error('email') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" wire:model.defer="password" placeholder="anypassword"
                   class="w-full border px-3 py-2 rounded" />
            @error('password') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <!-- Remember -->
        <div class="mb-4 flex items-center">
            <input type="checkbox" id="remember" wire:model.defer="remember" />
            <label for="remember" class="ml-2 text-sm">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">
            Sign In (Demo)
        </button>
    </form>
</div>
