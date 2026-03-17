@if ($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-data="{ roleType: @js($editingId ? ($isFarmer ? 'farmer' : 'standard') : null) }">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeModal"></div>

        {{-- Modal --}}
        <div class="relative w-full max-w-md bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-zinc-200 dark:border-zinc-700">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-200 dark:border-zinc-700">
                <div class="flex items-center gap-2">
                    @if (!$editingId)
                        <button type="button" x-show="roleType !== null" @click="roleType = null"
                                class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition mr-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                <path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    @endif
                    <h2 class="text-base font-semibold">
                        <span x-show="roleType === null">New User</span>
                        <span x-show="roleType === 'standard'" x-cloak>{{ $editingId ? 'Edit User' : 'Add User' }}</span>
                        <span x-show="roleType === 'farmer'" x-cloak>{{ $editingId ? 'Edit Farmer' : 'Add Farmer' }}</span>
                    </h2>
                </div>
                <button type="button" wire:click="closeModal" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
                    </svg>
                </button>
            </div>

            {{-- Step 1: Choose role (create only) --}}
            <div x-show="roleType === null" class="px-6 py-8 grid grid-cols-2 gap-4">
                <button type="button"
                        @click="roleType = 'standard'; $wire.set('isFarmer', false); $wire.set('isAdmin', false)"
                        class="flex flex-col items-center gap-3 p-6 rounded-xl border-2 border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-zinc-400 group-hover:text-blue-500 transition">
                        <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium">Admin / User</span>
                </button>
                <button type="button"
                        @click="roleType = 'farmer'; $wire.set('isFarmer', true); $wire.set('isAdmin', false)"
                        class="flex flex-col items-center gap-3 p-6 rounded-xl border-2 border-zinc-200 dark:border-zinc-700 hover:border-green-500 dark:hover:border-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-zinc-400 group-hover:text-green-500 transition">
                        <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/>
                    </svg>
                    <span class="text-sm font-medium">Farmer</span>
                </button>
            </div>

            {{-- Step 2: Form --}}
            <form x-show="roleType !== null" wire:submit="save" class="px-6 py-5 space-y-4" x-cloak>

                {{-- Name (always shown) --}}
                <div>
                    <label class="block text-sm font-medium mb-1">Name <span class="text-red-500">*</span></label>
                    <input wire:model="userName" type="text" autofocus
                           class="w-full px-3 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
                    @error('userName') <p class="mt-1 text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                {{-- Telegram (always shown) --}}
                <div>
                    <label class="block text-sm font-medium mb-1">
                        Telegram Username
                        <span x-show="roleType === 'farmer'" class="text-red-500">*</span>
                    </label>
                    <input wire:model="userNameTelegram" type="text" placeholder="@username"
                           class="w-full px-3 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
                    @error('userNameTelegram') <p class="mt-1 text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                {{-- Standard-only fields --}}
                <div x-show="roleType === 'standard'" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input wire:model="email" type="email"
                               class="w-full px-3 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
                        @error('email') <p class="mt-1 text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input wire:model="phoneNumber" type="text"
                               class="w-full px-3 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
                        @error('phoneNumber') <p class="mt-1 text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label class="block text-sm font-medium mb-1">
                            Password
                            @if ($editingId)
                                <span class="text-zinc-400 font-normal text-xs">(leave blank to keep)</span>
                            @endif
                        </label>
                        <div class="relative">
                            <input wire:model="password" :type="show ? 'text' : 'password'"
                                   class="w-full px-3 py-2 pr-10 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
                            <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                    <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                                    <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd"/>
                                </svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                    <path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 0 0-1.06 1.06l14.5 14.5a.75.75 0 1 0 1.06-1.06l-1.745-1.745a10.029 10.029 0 0 0 3.3-4.38 1.651 1.651 0 0 0 0-1.185A10.004 10.004 0 0 0 9.999 3a9.956 9.956 0 0 0-4.744 1.194L3.28 2.22ZM7.752 6.69l1.092 1.092a2.5 2.5 0 0 1 3.374 3.373l1.091 1.092a4 4 0 0 0-5.557-5.557Z" clip-rule="evenodd"/>
                                    <path d="M10.748 13.93l2.523 2.523a10.04 10.04 0 0 1-3.27.547c-4.258 0-7.894-2.66-9.337-6.41a1.651 1.651 0 0 1 0-1.186A10.007 10.007 0 0 1 2.839 6.02L6.07 9.252a4 4 0 0 0 4.678 4.678Z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-6">
                        <button type="button" wire:click="$toggle('isAdmin')"
                                class="flex items-center gap-2 text-sm select-none">
                            <div class="relative w-9 h-5 rounded-full transition-colors duration-200 {{ $isAdmin ? 'bg-blue-600' : 'bg-zinc-300 dark:bg-zinc-600' }}">
                                <span class="absolute top-0.5 left-0.5 w-4 h-4 rounded-full bg-white shadow transition-transform duration-200 {{ $isAdmin ? 'translate-x-4' : 'translate-x-0' }}"></span>
                            </div>
                            <span class="{{ $isAdmin ? 'text-blue-600 dark:text-blue-400 font-medium' : '' }}">Admin</span>
                        </button>
                    </div>
                </div>

                {{-- Farmer info hint --}}
                <div x-show="roleType === 'farmer' && !{{ $editingId ? 'true' : 'false' }}"
                     class="text-xs text-zinc-400 dark:text-zinc-500 bg-zinc-50 dark:bg-zinc-800 rounded-lg px-3 py-2">
                    Password will be set to <span class="font-mono">name + telegram</span> automatically.
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" wire:click="closeModal"
                            class="px-4 py-2 rounded-lg text-sm font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 hover:opacity-80 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-medium bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 hover:opacity-90 transition">
                        <span wire:loading.remove wire:target="save">{{ $editingId ? 'Update' : 'Create' }}</span>
                        <span wire:loading wire:target="save">Saving…</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
