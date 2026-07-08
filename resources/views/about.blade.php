@extends('layouts.app')
@section('title', 'About SwasthaQueue')

@section('content')
<div class="space-y-8">
    <div class="rounded-3xl bg-gradient-to-br from-blue-700 via-blue-700 to-sky-600 p-8 text-white shadow-xl animate-fade-up">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-blue-100">About SwasthaQueue</p>
                <h1 class="mt-2 text-3xl font-bold sm:text-4xl">A smarter way to manage hospital queues</h1>
                <p class="mt-3 max-w-2xl text-sm text-blue-50 sm:text-base">
                    SwasthaQueue brings appointments, live queue updates, smart predictions, and patient check-ins into one calm and reliable experience.
                </p>
            </div>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-blue-700 shadow hover:bg-blue-50">
                Get Started
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm card-hover">
            <h2 class="text-xl font-semibold text-gray-800">Problem Statement</h2>
            <p class="mt-3 text-sm leading-7 text-gray-600">
                Many hospitals still rely on manual queues, paper slips, and scattered information, which leads to long waits, missed appointments, and confusion for patients and staff alike.
            </p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm card-hover">
            <h2 class="text-xl font-semibold text-gray-800">Our Solution</h2>
            <p class="mt-3 text-sm leading-7 text-gray-600">
                SwasthaQueue digitizes appointment booking, queue tracking, check-ins, and doctor availability in a single platform so everyone stays informed and organized.
            </p>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm card-hover">
            <h3 class="text-lg font-semibold text-gray-800">Live Queue Visibility</h3>
            <p class="mt-2 text-sm text-gray-600">Patients can see their position and estimated wait times without asking at the desk.</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm card-hover">
            <h3 class="text-lg font-semibold text-gray-800">Faster Check-ins</h3>
            <p class="mt-2 text-sm text-gray-600">Doctors and staff can scan QR codes quickly to confirm appointments and streamline arrivals.</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm card-hover">
            <h3 class="text-lg font-semibold text-gray-800">Better Planning</h3>
            <p class="mt-2 text-sm text-gray-600">Smart scheduling and prediction tools help reduce congestion and improve daily operations.</p>
        </div>
    </div>
</div>
@endsection
