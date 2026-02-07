@extends('layouts.app-tailwind')

@section('content')
    <div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
        @if(isset($header))
            <div class="py-10 border-b border-slate-200 mb-12">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">{{ $header }}</h1>
            </div>
        @endif

        {{ $slot }}
    </div>
@endsection