@extends('layouts.app')
@section('title', 'Manage Doctors')

@section('content')

<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">👨‍⚕️ Manage Doctors</h1>
        <p class="mt-1 text-sm text-gray-500">All registered doctors in SwasthaQueue</p>
    </div>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('admin.doctors.export') }}" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Export CSV</a>
        <a href="{{ route('admin.doctors.create') }}" class="rounded-full bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">+ Add Doctor</a>
        <div class="relative">
            <form method="GET" action="{{ route('admin.doctors.index') }}" class="relative flex items-center">
                <input name="q" id="doctor-search" value="{{ $q ?? '' }}" placeholder="Search doctors by name or specialization" class="w-full rounded-full border border-gray-300 py-2 pl-4 pr-12 text-sm shadow-sm focus:ring-2 focus:ring-blue-400" autocomplete="off" />
                <button class="absolute right-1 rounded-full bg-gray-700 px-3 py-1.5 text-sm text-white">Search</button>
            </form>
            <div id="doctor-suggestions" class="absolute left-0 right-0 z-50 mt-2 hidden rounded-2xl border border-gray-200 bg-white shadow-lg"></div>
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
                <th class="px-5 py-3">Department</th>
                <th class="px-5 py-3">Specialization</th>
                <th class="px-5 py-3">Consult Time</th>
                <th class="px-5 py-3">Login</th>
                <th class="px-5 py-3">Availability</th>
                <th class="px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($doctors as $d)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $d->user->name }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $d->department->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $d->specialization ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $d->consultation_minutes }} mins</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $d->user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        {{ $d->user->is_active ? 'Active' : 'Deactivated' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $d->is_available ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $d->is_available ? 'Available' : 'Unavailable' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex gap-2 flex-wrap">
                        <a href="{{ route('admin.doctors.edit', $d->id) }}"
                           class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-100">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.doctors.toggle', $d->id) }}">
                            @csrf
                            <button class="px-3 py-1 rounded text-xs
                                {{ $d->user->is_active
                                    ? 'bg-red-50 text-red-600 hover:bg-red-100'
                                    : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                                {{ $d->user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <a href="{{ route('admin.doctors.schedule', $d->id) }}"
                           class="bg-gray-50 text-gray-600 px-3 py-1 rounded text-xs hover:bg-gray-100">
                            Schedule
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-gray-400">
                    No doctors found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-4">{{ $doctors->links() }}</div>
</div>

<script>
const doctorInput = document.getElementById('doctor-search');
const docSug = document.getElementById('doctor-suggestions');
let docTimer;
doctorInput?.addEventListener('input', function(e){
    clearTimeout(docTimer);
    const v = this.value.trim();
    if (!v) { docSug.classList.add('hidden'); return; }
    docTimer = setTimeout(()=>{
        fetch(`{{ route('admin.doctors.suggest') }}?q=${encodeURIComponent(v)}`)
            .then(r=>r.json()).then(js=>{
                if(!js.length){ docSug.innerHTML=''; docSug.classList.add('hidden'); return; }
                docSug.innerHTML = js.map(it=>`<a href="${it.link}" class="block px-3 py-2 text-sm hover:bg-gray-100">${it.label}</a>`).join('');
                docSug.classList.remove('hidden');
            });
    }, 200);
});
document.addEventListener('click', (e)=>{ if(!doctorInput?.contains(e.target) && !docSug?.contains(e.target)) docSug.classList.add('hidden'); });
</script>

@endsection
