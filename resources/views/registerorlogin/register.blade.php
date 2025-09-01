@extends('layouts.app')
@section('content')
    <div class="container mt-5">
        <h1>新規登録</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        <form class="border-info bg-light border-2 rounded-2 p-4" method="POST" action="{{ route('members.store') }}">
            @csrf
            <div class="mb-3">
                <label for="handle_name" class="form-label">ハンドルネーム</label>
                <input type="text" class="form-control" id="handle_name" name="handle_name" required>
                <div class="form-text">20文字以内で入力してください。ハンドルネームは一度登録すると変更できません。</div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">メールアドレス</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">パスワード</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <div class="form-text">8文字以上で入力してください。</div>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">パスワード確認</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-success">登録</button>
        </form>
    </div>
@endsection