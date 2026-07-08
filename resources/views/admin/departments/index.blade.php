@extends('layouts.app')
@section('title', 'Departments')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">🏥 Departments</h1>
        <p class="text-sm text-gray-500 mt-1">Manage hospital departments</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.departments.export') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-200">Export CSV</a>
        <a href="{{ route('admin.departments.create') }}"
           class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-800">
            + Add Department
        </a>
    </div>
</div>

<div class="mb-4">
    <form method="GET" action="{{ route('admin.departments.index') }}" class="flex items-center w-full max-w-md">
        <input name="q" id="dept-search" value="{{ $q ?? '' }}" placeholder="Search departments" class="border p-2 rounded-l w-full" autocomplete="off" />
        <button class="bg-gray-700 text-white px-3 py-2 rounded-r">Search</button>
    </form>
    <div id="dept-suggestions" class="absolute bg-white border rounded shadow mt-1 w-80 hidden z-50"></div>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">✅ {{ session('success') }}</div>
@endif

<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-5 py-3">Icon</th>
                <th class="px-5 py-3">Name</th>
                <th class="px-5 py-3">Description</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($departments as $dept)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 text-2xl">{{ $dept->icon }}</td>
                <td class="px-5 py-3 font-medium text-gray-800">{{ $dept->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $dept->description ?? '—' }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $dept->is_active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-700' }}">
                        {{ $dept->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.departments.edit', $dept->id) }}"
                           class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-xs
                                  hover:bg-blue-100">
                            Edit
                        </a>
                        <form method="POST"
                              action="{{ route('admin.departments.destroy', $dept->id) }}"
                              onsubmit="return confirm('Delete this department?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-50 text-red-600 px-3 py-1 rounded text-xs
                                           hover:bg-red-100">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                    No departments found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4">{{ $departments->links() }}</div>
</div>

<script>
const deptInput = document.getElementById('dept-search');
const deptSug = document.getElementById('dept-suggestions');
let deptTimer;
deptInput?.addEventListener('input', function(){
    clearTimeout(deptTimer);
    const v = this.value.trim();
    if (!v) { deptSug.classList.add('hidden'); return; }
    deptTimer = setTimeout(()=>{
        fetch(`{{ route('admin.departments.suggest') }}?q=${encodeURIComponent(v)}`)
            .then(r=>r.json()).then(js=>{
                if(!js.length){ deptSug.innerHTML=''; deptSug.classList.add('hidden'); return; }
                deptSug.innerHTML = js.map(it=>`<a href="${it.link}" class="block px-3 py-2 hover:bg-gray-100">${it.label}</a>`).join('');
                deptSug.classList.remove('hidden');
            });
    }, 200);
});
document.addEventListener('click', (e)=>{ if(!deptInput.contains(e.target)) deptSug.classList.add('hidden'); });
</script>

@endsection
