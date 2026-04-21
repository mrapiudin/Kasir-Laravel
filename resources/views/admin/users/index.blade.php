@extends('layouts.admin')
@section('title', 'Manage Users | MRDev Shop Admin')
@section('content')

@if(session('success'))
<div class="mb-4 bg-surface-bright p-4 rounded-xl shadow-md border-l-4 border-primary flex items-center gap-4">
    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
    </div>
    <div>
        <p class="font-headline font-bold text-sm text-on-surface">Success</p>
        <p class="text-xs text-on-surface-variant">{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="mb-4 bg-surface-bright p-4 rounded-xl shadow-md border-l-4 border-error flex items-center gap-4">
    <div class="w-10 h-10 rounded-full bg-error-container flex items-center justify-center text-error shrink-0">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">error</span>
    </div>
    <div>
        <p class="font-headline font-bold text-sm text-on-surface">Error</p>
        <p class="text-xs text-on-surface-variant">{{ session('error') }}</p>
    </div>
</div>
@endif

<div class="flex justify-between items-end mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-on-surface font-headline tracking-tight">User Management</h2>
        <p class="text-slate-500 mt-1">Manage team access levels and permission settings for the shop.</p>
    </div>
</div>

<div class="mb-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
    <!-- Add New User Card Placeholder -->
    <a href="{{ route('admin.users.create') }}" class="flex flex-col items-center justify-center gap-4 bg-surface-container-low border-2 border-dashed border-slate-300 rounded-2xl p-6 transition-all hover:bg-surface-container-high hover:border-primary/40 group min-h-[160px]">
        <div class="h-14 w-14 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-primary text-[32px]">person_add</span>
        </div>
        <div class="text-center">
            <p class="font-bold font-headline text-primary">Add New User</p>
            <p class="text-xs text-slate-500 font-medium mt-1">Assign roles &amp; permissions</p>
        </div>
    </a>

    <!-- User Cards -->
    @foreach($users as $user)
    <div class="group bg-surface-container-lowest rounded-2xl p-6 transition-all hover:shadow-xl hover:shadow-slate-200/50 relative overflow-hidden border border-outline-variant/10">
        <div class="absolute top-0 right-0 p-4 flex gap-1 opacity-100 sm:opacity-0 group-hover:opacity-100 transition-opacity">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 text-slate-400 hover:text-primary hover:bg-primary/10 rounded-lg transition-colors">
                <span class="material-symbols-outlined text-xl">edit</span>
            </a>
            @if(auth()->id() !== $user->id)
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 text-slate-400 hover:text-error hover:bg-error-container/20 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-xl">delete</span>
                </button>
            </form>
            @endif
        </div>
        <div class="flex flex-col h-full justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="relative shrink-0">
                    <div class="h-14 w-14 rounded-xl overflow-hidden bg-primary/10 flex items-center justify-center text-primary font-bold text-xl uppercase ring-2 ring-surface">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <div class="absolute -bottom-1 -right-1 h-4 w-4 rounded-full border-2 border-white {{ $user->role === 'admin' ? 'bg-primary' : 'bg-slate-300' }}"></div>
                </div>
                <div class="pt-1 overflow-hidden">
                    <h3 class="text-base font-bold font-headline text-on-surface leading-tight truncate" title="{{ $user->name }}">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500 font-medium truncate mt-0.5" title="{{ $user->email }}">{{ $user->email }}</p>
                    <p class="text-[10px] text-outline mt-1 font-mono">@ {{ $user->username }}</p>
                </div>
            </div>
            
            <div class="mt-2">
                @if($user->role === 'admin')
                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-widest bg-primary/20 text-primary-container">Admin</span>
                @else
                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-widest bg-secondary-container text-on-secondary-container">Staff</span>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($users->hasPages())
<div class="mt-4">
    {{ $users->links() }}
</div>
@endif

@endsection
