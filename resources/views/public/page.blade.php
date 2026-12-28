@extends('layouts.public')

@section('content')
<section class="accent-bg py-14 text-white">
    <div class="public-container max-w-5xl">
        <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $page->title }}</h1>
        @if($page->subtitle)
            <p class="mt-2 text-base text-slate-200">{{ $page->subtitle }}</p>
        @endif
    </div>
</section>

<section class="public-container max-w-5xl py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10 shadow-sm prose prose-lg prose-slate max-w-none">
        {!! $page->content !!}
    </div>
</section>
@endsection
