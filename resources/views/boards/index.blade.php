@extends('layouts.app')
@section('content')
    <div class="row mt-5">
        <div class="col-md-8">
            <h1 class="text-start border-start border-5 border-bottom border-3 ps-2 pb-1" style="border-left-color:black !important; border-bottom-color: #6c757d;">プログラミングに役立つ掲示板</h1>
            <div class="mt-4">
                <form method="POST" action="{{ route('boards.store') }}" class="bg-light p-4">
                    @csrf
                    <h2 class="border-start border-5 border-danger ps-2 pb-1">入力フォーム</h2>
                    <div class="my-3">
                        <label for="handle_name" class="form-label">ハンドルネーム</label>
                        <input type="text" class="form-control" id="handle_name" name="handle_name" value="{{ $user->handle_name }}" required @if($user->handle_name) readonly @endif>
                    </div>
                    <div class="my-3">
                        <label for="title" class="form-label">タイトル</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="my-3">
                        <label for="comments" class="form-label">コメント</label>
                        <textarea class="form-control" id="comments" name="comments" rows="5" required placeholder="投稿内容を書く"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">投稿する</button>
                </form>
            </div>
        </div>
        <div class="col-md-4 ps-20">
            <h2 class="border-bottom border-3 border-secondary pb-1">人気の記事</h2>
            <ul class="list-unstyled my-2">
                <li class="mb-2"><a href="#" class="text-decoration-none">phpオススメ本</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">php MyAdmin入門</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">今人気のエディタ Top5</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">Laravelの基礎</a></li>
            </ul>
            <h2 class="border-bottom border-3 border-secondary pb-1">オススメリンク</h2>
            <ul class="list-unstyled my-2">
                <li class="mb-2"><a href="#" class="text-decoration-none">GitHub公式ドキュメント</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">Stack Overflow</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">Qiita - プログラミング知識共有</a></li>
                <li class="mb-2"><a href="#" class="text-decoration-none">AWS公式チュートリアル</a></li>
            </ul>
        </div>
    </div>
    <div class="row" style="margin-top: 30px;">
        <div class="col-md-8">
            <h2 class="border-start border-5 border-danger ps-2 pb-1">投稿一覧</h2>
            <div class="mt-4">
                @foreach($boards as $board)
                    <div class="card border-dark mb-3 bg-light">
                        <div class="card-body">
                            <p class="card-text"><small class="text-muted">投稿日: {{ $board->created_at }}</small></p>
                            <h5 class="card-title">{{ $board->title }}</h5>
                            <p class="card-text">{{ $board->comments }}</p>
                            <p class="card-text"><small class="text-muted">投稿者: {{ $board->handle_name }}</small></p>
                            @if($board->handle_name === $user->handle_name)
    
                                <form method="post" action="{{ route('boards.destroy', $board->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('この投稿を削除しますか？')">削除</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection