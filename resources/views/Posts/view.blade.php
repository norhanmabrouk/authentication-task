@extends('posts.layouts.layout')

@section('title')
عرض المنشور
@endsection
@section('content')

<div class="container mt-5">

    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h2>{{ $post->title }}</h2>

            {{-- <small>بواسطة: {{ $post->user->name ?? 'مستخدم محذوف' }}</small> --}}
        </div>
        <div class="card-body">
            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid mb-3" alt="Post Image">
            @endif
            <p>{{ $post->body }}</p>
        </div>
    </div>

    <hr>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">أضف تعليقاً</h5>
            <form action="{{ route('comments.store', $post->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="3" placeholder="اكتب تعليقك هنا..." ></textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">إرسال التعليق</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">التعليقات ({{ $comments->count() }})</h5>

            @forelse ($comments as $comment)
                <div class="d-flex justify-content-between align-items-center border-bottom mb-2 pb-2">
                    <div>
                        {{-- <strong>{{ $comment->user->name ?? 'مستخدم محذوف' }}</strong> --}}
                        <small class="text-muted"> - {{ $comment->created_at }}</small>
                        <p class="mb-0">{{ $comment->content }}</p>
                    </div>
                    <div>
                        <form action="{{ route('comments.delete',$comment->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>لا توجد تعليقات حتى الآن. كن أول من يعلق!</p>
            @endforelse
        </div>
    </div>

    <a class="btn btn-secondary mt-4" href="{{ route('posts.index') }}">العودة إلى كل المنشورات</a>
</div>

@endsection
