<x-dashboard-layout>
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <div>
                <h1 class="text-3xl font-serif font-bold text-slate-800">User Management</h1>
                <p class="text-slate-500 mt-1">Manage user access and permissions</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <div class="relative flex-grow sm:w-64">
                    <input type="text" placeholder="Search users..." class="w-full bg-white border border-gray-200 pl-10 pr-4 py-2.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm transition-all">
                    <button class="absolute inset-y-0 left-0 w-10 flex items-center justify-center text-gray-400 hover:text-primary transition-colors">
                        <i class="fas fa-search text-sm"></i>
                    </button>
                </div>
                <button class="bg-primary hover:bg-primary-light text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    <span class="hidden sm:inline">Invite User</span>
                </button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            <th class="p-4 pl-6">User</th>
                            <th class="p-4">Verified</th>
                            <th class="p-4 text-center">Joined</th>
                            <th class="p-4 pr-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <!-- Static User 1 -->
                         @foreach ($users as $user)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="p-4 pl-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                            {{ $user->name[0] }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-sm">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $user->email_verified_at ? "text-green-600" : "text-orange-600" }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $user->email_verified_at ? "bg-green-500" : "bg-orange-500" }}"></span>
                                        {{  $user->email_verified_at ? "verified" : "non verified"}}
                                    </span>
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $user->email_verified_at  }}</div>
                                </td>
                                <td class="p-4 text-center text-sm text-slate-500">
                                    {{ $user->created_at->format("M d, Y") }}
                                </td>
                                <td class="p-4 pr-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button onclick="openRoleModal('{{ $user->id }}', '{{ $user->name }}', {{ json_encode($user->roles->pluck('id')) }})" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Manage Roles">
                                            <i class="fas fa-user-tag"></i>
                                        </button>
                                        <button class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                            <i class="far fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                         @endforeach
                    </tbody>
                </table>
            </div>
            
             <!-- Pagination -->
             <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">Showing {{ count($users) }} users</span>
            </div>
        </div>
    </div>

    <!-- Role Management Modal -->
    <div id="roleModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl transform scale-95 transition-transform duration-300" id="roleModalContent">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-serif font-bold text-slate-800">Manage Roles</h3>
                    <p class="text-slate-500 text-sm mt-1">For <span id="modalUserName" class="font-semibold text-primary">User</span></p>
                </div>
                <button onclick="closeRoleModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="roleForm" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="space-y-4 mb-8">
                    @foreach($roles as $role)
                    <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-primary/30 hover:bg-slate-50 transition-all cursor-pointer group" onclick="document.getElementById('role_{{ $role->id }}').click()">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <span class="block font-bold text-slate-700 group-hover:text-primary transition-colors">{{ $role->name }}</span>
                                <span class="text-xs text-slate-400">{{ $role->description ?? 'Access level permissions' }}</span>
                            </div>
                        </div>
                        
                        <div class="relative inline-block w-11 h-6 transition duration-200 ease-in-out">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" id="role_{{ $role->id }}" class="peer absolute w-full h-full opacity-0 cursor-pointer z-10">
                            <label for="role_{{ $role->id }}" class="block overflow-hidden h-6 rounded-full bg-gray-200 cursor-pointer peer-checked:bg-primary transition-colors duration-200"></label>
                            <span class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-200 peer-checked:translate-x-5 pointer-events-none shadow-sm"></span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeRoleModal()" class="flex-1 px-4 py-3 border border-gray-200 text-slate-600 font-bold rounded-xl hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-primary text-white font-bold rounded-xl hover:bg-primary-light transition-all shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    @vite(['resources/js/role-management.js'])
</x-dashboard-layout>
