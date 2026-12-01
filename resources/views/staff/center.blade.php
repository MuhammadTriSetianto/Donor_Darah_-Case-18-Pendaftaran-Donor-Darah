{{--
    File: resources/views/staff/center.blade.php
    View: staff.center
    Fungsi: Detail penugasan UTD dan akses modul sesuai izin petugas.
--}}
@extends('layouts.internal')
@section('title','Detail penugasan')
@section('heading',$activeCenter->name)
@section('content')
<p class="mb-5 text-slate-600">{{ $activeCenter->address }}</p>
<div class="result-grid">@foreach(config('utd-navigation') as [$ability,$route,$title,$icon,,$description])
@canany((array)$ability,$activeCenter)
<article class="result-card"><span class="card-symbol"><x-icon :name="$icon"/></span><h2>{{ $title }}</h2><p>{{ $description }}</p>
<x-button variant="secondary" class="mt-auto" :href="route($route,$activeCenter)">Buka {{ \Illuminate\Support\Str::lower($title) }}</x-button></article>
@endcanany @endforeach</div>
<details class="mt-6 rounded-xl border border-slate-200 bg-white p-4"><summary class="font-semibold">Izin Anda di UTD ini</summary>
<ul class="mt-3 space-y-2">@foreach($assignment->permissions as $permission)<li>{{ $permission->permission->label() }}</li>@endforeach</ul></details>
@endsection
