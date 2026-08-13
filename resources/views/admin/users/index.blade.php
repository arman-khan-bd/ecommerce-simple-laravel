@extends('layouts.admin')

@section('title', 'Manage Users - Admin')
@section('page_title', 'User Accounts Manager')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-3xl p-4 sm:p-8 shadow-sm">
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 flex items-center gap-2">
            <i class="fa-solid fa-users-gear text-brand-600"></i> Registered User Accounts ({{ $users->total() }})
        </h3>
        <span class="text-xs text-slate-500">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
    </div>

    <!-- Mobile View (Card List) -->
    <div class="block md:hidden space-y-3">
        @foreach($users as $user)
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-black flex items-center justify-center text-xs shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-xs">{{ $user->name }}</h4>
                            <span class="text-[10px] text-slate-400 font-semibold block">{{ $user->email }}</span>
                        </div>
                    </div>

                    @if($user->is_admin)
                        <span class="bg-amber-100 text-amber-800 text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full">
                            <i class="fa-solid fa-shield-halved mr-0.5"></i> Admin
                        </span>
                    @else
                        <span class="bg-slate-200 text-slate-700 text-[9px] font-bold uppercase px-2 py-0.5 rounded-full">
                            Customer
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-slate-200 text-xs">
                    <span class="text-slate-500 font-semibold">{{ $user->orders_count }} orders placed</span>
                    
                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.users.toggle-admin', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[10px] font-bold px-2.5 py-1 bg-white border border-slate-300 text-slate-700 rounded-lg">
                                Make Admin
                            </button>
                        </form>

                        @if($user->id !== Auth::id())
                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Delete user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 font-bold p-1 hover:bg-rose-50 rounded-lg">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Desktop View (Data Table) -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 uppercase text-slate-400 font-bold border-b border-slate-200">
                <tr>
                    <th class="p-3">User Name</th>
                    <th class="p-3">Email Address</th>
                    <th class="p-3">Role</th>
                    <th class="p-3">Total Orders</th>
                    <th class="p-3">Joined Date</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @foreach($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 font-bold text-slate-900 flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-bold flex items-center justify-center text-[10px]">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            {{ $user->name }}
                        </td>
                        <td class="p-3 text-slate-600">{{ $user->email }}</td>
                        <td class="p-3">
                            @if($user->is_admin)
                                <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-full">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> Admin
                                </span>
                            @else
                                <span class="bg-slate-100 text-slate-700 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full">
                                    Customer
                                </span>
                            @endif
                        </td>
                        <td class="p-3 font-bold text-slate-800">{{ $user->orders_count }} orders</td>
                        <td class="p-3 text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="p-3 flex items-center gap-2">
                            <form action="{{ route('admin.users.toggle-admin', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs font-bold px-3 py-1 bg-slate-100 hover:bg-brand-50 text-slate-700 hover:text-brand-600 rounded-lg transition-colors">
                                    Make Admin
                                </button>
                            </form>

                            @if($user->id !== Auth::id())
                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold p-1 hover:bg-rose-50 rounded-lg transition-colors">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links('pagination::tailwind') }}
    </div>
</div>
@endsection
