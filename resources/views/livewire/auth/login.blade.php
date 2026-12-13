<div class="w-full max-w-sm">
    <h1 class="mb-1 text-lg font-medium text-zinc-100">{{ config('app.name') }}</h1>
    <p class="mb-6 text-zinc-500">Sign in to continue.</p>

    <form wire:submit="login" class="panel space-y-4 p-5">
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" wire:model="email" class="input" autocomplete="username" autofocus>
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="label">Password</label>
            <x-password-input id="password" wire:model="password" autocomplete="current-password" />
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-zinc-400">
            <input type="checkbox" wire:model="remember" class="accent-zinc-300"> Remember me
        </label>
        <button class="btn-primary w-full justify-center" wire:loading.attr="disabled">Log in</button>
    </form>
</div>
