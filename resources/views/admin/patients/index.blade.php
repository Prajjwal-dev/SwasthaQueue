@extends('layouts.app')
@section('title', 'Patients')

@section('content')

<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">👤 Patient Management</h1>
        <p class="mt-1 text-sm text-gray-500">All registered patients</p>
    </div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('admin.patients.export') }}" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Export CSV</a>
        <a href="{{ route('admin.patients.create') }}" class="rounded-full bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">+ Add Patient</a>
        <div class="relative">
            <form method="GET" action="{{ route('admin.patients.index') }}" class="relative flex items-center">
                <input id="patient-search" name="q" value="{{ $q ?? '' }}" placeholder="Search patients" class="w-full rounded-full border border-gray-300 py-2 pl-4 pr-12 text-sm shadow-sm focus:ring-2 focus:ring-blue-400" autocomplete="off" />
                <button class="absolute right-1 rounded-full bg-gray-700 px-3 py-1.5 text-sm text-white">Search</button>
            </form>
            <div id="patient-suggestions" class="absolute left-0 right-0 z-50 mt-2 hidden rounded-2xl border border-gray-200 bg-white shadow-lg"></div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded-xl mb-4 text-sm">✅ {{ session('success') }}</div>
@endif

<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-5 py-3">Name</th>
                <th class="px-5 py-3">Email</th>
                <th class="px-5 py-3">Phone</th>
                <th class="px-5 py-3">Status</th>
                <th class="px-5 py-3">Joined</th>
                <th class="px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($patients as $p)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $p->name }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $p->email }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $p->phone ?? '-' }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $p->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        {{ $p->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500">
                    {{ $p->created_at->format('d M Y') }}
                </td>
                <td class="px-5 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.patients.show', $p->id) }}" class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-100">View</a>
                        <a href="{{ route('admin.patients.edit', $p->id) }}" class="bg-yellow-50 text-yellow-700 px-3 py-1 rounded text-xs hover:bg-yellow-100">Edit</a>
                        <form method="POST" action="{{ route('admin.patients.destroy', $p->id) }}" onsubmit="return confirm('Delete this patient?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-50 text-red-600 px-3 py-1 rounded text-xs hover:bg-red-100">Delete</button>
                        </form>
                        <form method="POST" action="{{ route('admin.patients.deactivate', $p->id) }}" onsubmit="return confirm('{{ $p->is_active ? 'Deactivate' : 'Activate' }} this patient?')">
                            @csrf
                            <button class="bg-gray-50 text-gray-700 px-3 py-1 rounded text-xs hover:bg-gray-100">{{ $p->is_active ? 'Deactivate' : 'Activate' }}</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                    No patients registered yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4">{{ $patients->links() }}</div>
</div>

<script>
const patientInput = document.getElementById('patient-search');
const patientSug = document.getElementById('patient-suggestions');
let patientTimer;
patientInput?.addEventListener('input', function (e) {
    clearTimeout(patientTimer);
    const v = this.value.trim();
    if (!v) { patientSug.innerHTML=''; patientSug.classList.add('hidden'); return; }
    patientTimer = setTimeout(() => {
        fetch(`{{ route('admin.patients.suggest') }}?q=${encodeURIComponent(v)}`)
            .then((r) => r.json())
            .then((js) => {
                if (!js.length) { patientSug.innerHTML=''; patientSug.classList.add('hidden'); return; }
                patientSug.innerHTML = js.map((it) => `<a href="${it.link}" class="block px-3 py-2 text-sm hover:bg-gray-100">${it.label}</a>`).join('');
                patientSug.classList.remove('hidden');
            });
    }, 200);
});
document.addEventListener('click', (e) => { if (!patientInput?.contains(e.target)) patientSug.classList.add('hidden'); });
</script>

@endsection
