@extends('layouts.admin')
@section('title', 'Edit User | MRDev Shop Admin')
@section('content')
<div class="mb-10">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-container transition-colors mb-4 group">
        <span class="material-symbols-outlined text-lg transition-transform group-hover:-translate-x-1">arrow_back</span>
        <span class="text-xs font-bold font-headline uppercase tracking-widest">Back to Users</span>
    </a>
    <h2 class="text-4xl font-extrabold font-headline text-on-surface tracking-tight">Edit Existing User</h2>
    <p class="text-on-surface-variant mt-1">Modify administrative access and profile details.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant/10">
            <div class="flex items-center gap-4 mb-8 pb-8 border-b border-outline-variant/10">
                <div class="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold text-xl uppercase ring-2 ring-surface">
                    {{ substr($user->name, 0, 2) }}
                </div>
                <div>
                    <h3 class="font-headline text-xl font-bold">{{ $user->name }}</h3>
                    <p class="text-sm text-on-surface-variant font-mono">@ {{ $user->username }}</p>
                </div>
            </div>
            
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Full Name</label>
                        <input name="name" class="bg-surface-container-low border-none rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/20 text-sm" placeholder="Enter full name" type="text" value="{{ old('name', $user->name) }}" required />
                        @error('name') <p class="text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Username</label>
                        <input name="username" class="bg-surface-container-low border-none rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/20 text-sm" placeholder="username" type="text" value="{{ old('username', $user->username) }}" required />
                        @error('username') <p class="text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Email Address</label>
                        <input name="email" class="bg-surface-container-low border-none rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/20 text-sm" placeholder="email@example.com" type="email" value="{{ old('email', $user->email) }}" required />
                        @error('email') <p class="text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">User Role</label>
                        <div class="relative">
                            <select name="role" class="appearance-none w-full bg-surface-container-low border-none rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/20 text-sm pr-10" required>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                        </div>
                        @error('role') <p class="text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-outline-variant/10">
                    <div class="flex flex-col gap-2 max-w-sm">
                        <div class="flex justify-between items-center">
                            <label class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Reset Password</label>
                            <span class="text-[10px] text-primary/70 font-semibold italic">Leave blank if not changing</span>
                        </div>
                        <input name="password" class="bg-surface-container-low border-none rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/20 text-sm w-full" placeholder="••••••••••••" type="password" />
                        @error('password') <p class="text-xs text-error">{{ $message }}</p> @enderror
                        <p class="text-[11px] text-on-surface-variant mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">info</span>
                            Only input if you wish to change the current password.
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4">
                    <a href="{{ route('admin.users.index') }}" class="px-6 py-3 font-bold text-on-surface-variant hover:text-on-surface transition-all text-sm">Cancel Changes</a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-lg font-headline font-bold shadow-lg shadow-primary/20 active:scale-95 transition-all text-sm">
                        Save User Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="lg:col-span-4 space-y-6">
        @if($user->role === 'admin')
        <div class="bg-tertiary-fixed p-6 rounded-xl border-l-4 border-tertiary">
            <div class="flex gap-3">
                <span class="material-symbols-outlined text-tertiary shrink-0">security</span>
                <div>
                    <h4 class="font-headline font-bold text-sm text-tertiary">Administrator Access</h4>
                    <p class="text-xs text-on-tertiary-fixed-variant mt-1 leading-relaxed">
                        This user holds Administrator access and has full control over products and system configurations.
                    </p>
                </div>
            </div>
        </div>
        @endif
        
        <div class="bg-surface-container-high p-6 rounded-xl space-y-4">
            <h4 class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Account Info</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center bg-surface-container-highest px-3 py-2 rounded-lg">
                    <span class="text-xs text-on-surface-variant">ID</span>
                    <span class="text-xs font-mono font-bold text-on-surface">#{{ $user->id }}</span>
                </div>
                <div class="flex justify-between items-center bg-surface-container-highest px-3 py-2 rounded-lg">
                    <span class="text-xs text-on-surface-variant">Created</span>
                    <span class="text-xs font-headline font-bold text-on-surface">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center bg-surface-container-highest px-3 py-2 rounded-lg">
                    <span class="text-xs text-on-surface-variant">Role</span>
                    <span class="text-xs font-headline font-bold text-primary uppercase">{{ $user->role }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
