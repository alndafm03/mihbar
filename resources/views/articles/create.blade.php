@extends('layouts.app')

@section('title', 'كتابة مقال')

@section('content')
    <h1 class="text-2xl font-black mb-6">كتابة مقال جديد</h1>

    <form enctype="multipart/form-data" action="{{ route('articles.store') }}" method="POST" class="surface border rounded-xl p-6 space-y-4">
        @csrf
        <div>
            <label for="title" class="block text-sm font-bold mb-1">العنوان</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required
                   class="w-full rounded-lg   ">
        </div>
        @include('articles.fields')
        <div>
            <label for="content" class="block text-sm font-bold mb-1">المحتوى</label>
            <textarea id="content" name="content" rows="12" required
                      class="w-full rounded-lg   ">{{ old('content') }}</textarea>
        </div>
        <button class="primary  px-6 py-2 rounded-full">نشر المقال</button>
    </form>
@endsection
