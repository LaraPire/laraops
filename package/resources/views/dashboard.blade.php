@extends('laraops::layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <livewire:laraops::shared.header 
                title="Dashboard" 
                subtitle="Overview of your application" />
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 rtl:md:ml-0 rtl:md:mr-4">
            <livewire:laraops::shared.notification />
        </div>
    </div>

    <livewire:laraops::dashboard.stats-card />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <livewire:laraops::dashboard.services-status />
        <livewire:laraops::dashboard.quick-actions />
    </div>

    <livewire:laraops::dashboard.system-info />
</div>
@endsection