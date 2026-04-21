@extends('layouts.admin')
@section('title', 'Add User | MRDev Shop Admin')
@section('content')
<div class="mb-10">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-container transition-colors mb-4 group">
        <span class="material-symbols-outlined text-lg transition-transform group-hover:-translate-x-1">arrow_back</span>
        <span class="text-xs font-bold font-headline uppercase tracking-widest">Back to Users</span>
    </a>
    <nav class="flex text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2">
        <span class="hover:text-primary cursor-pointer">Users</span>
        <span class="mx-2">/</span>
        <span class="text-on-surface">Add New User</span>
    </nav>
    <h2 class="text-4xl font-extrabold font-headline text-on-surface tracking-tight">Create User</h2>
    <p class="text-on-surface-variant mt-1">Assign roles and credentials for a new team member.</p>
</div>

<form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    @csrf
    
    <!-- Left Column: Primary Details -->
    <div class="lg:col-span-8 space-y-6">
        <!-- User Identity Card -->
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
            <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant mb-3">User Identity</label>
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="name">Full Name</label>
                    <input name="name" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm placeholder:text-slate-400 @error('name') ring-2 ring-error/50 @enderror" id="name" placeholder="e.g. John Doe" type="text" value="{{ old('name') }}" required />
                    @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1" for="username">Username</label>
                        <input name="username" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm placeholder:johndoe @error('username') ring-2 ring-error/50 @enderror" id="username" type="text" value="{{ old('username') }}" required />
                        @error('username') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1" for="email">Email Address</label>
                        <input name="email" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm placeholder:john.doe@mrdevshop.com @error('email') ring-2 ring-error/50 @enderror" id="email" type="email" value="{{ old('email') }}" required />
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>
        <!-- Security & Role Card -->
        <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/10">
            <label class="block text-[10px] uppercase tracking-widest font-bold text-on-surface-variant mb-3">Security &amp; Role</label>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="password">Password</label>
                    <input name="password" class="w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm @error('password') ring-2 ring-error/50 @enderror" id="password" placeholder="••••••••" type="password" required />
                    @error('password') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1" for="role">Role / Access Level</label>
                    <div class="relative">
                        <select name="role" class="appearance-none w-full bg-surface-container-low border-none rounded-md px-4 py-3 focus:ring-2 focus:ring-primary/20 text-on-surface text-sm pr-10 @error('role') ring-2 ring-error/50 @enderror" id="role" required>
                            <option value="">Select Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant" data-icon="expand_more">expand_more</span>
                    </div>
                    @error('role') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
    </div>
    <!-- Right Column: Actions -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Action Summary Card -->
        <div class="bg-primary/5 p-6 rounded-xl border border-primary/10">
            <div class="flex items-start gap-4 mb-6">
                <div class="p-2 bg-primary rounded-lg text-on-primary">
                    <span class="material-symbols-outlined shrink-0" data-icon="info">info</span>
                </div>
                <div>
                    <h5 class="text-sm font-bold font-headline text-primary">Access Provisioning</h5>
                    <p class="text-xs text-on-primary-fixed-variant mt-1 leading-relaxed">
                        Once created, this user will immediately be able to access the portal based on their assigned role permissions.
                    </p>
                </div>
            </div>
            <div class="space-y-3">
                <button type="submit" class="w-full py-4 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-md font-headline font-extrabold text-sm shadow-lg shadow-primary/20 flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined text-lg" data-icon="person_add">person_add</span>
                    CREATE USER ACCOUNT
                </button>
                <a href="{{ route('admin.users.index') }}" class="w-full py-4 bg-secondary-container text-on-secondary-container rounded-md font-headline font-bold text-sm flex items-center justify-center gap-2 hover:bg-slate-200 transition-colors">
                    CANCEL CHANGES
                </a>
            </div>
        </div>
    </div>
</form>

@endsection
