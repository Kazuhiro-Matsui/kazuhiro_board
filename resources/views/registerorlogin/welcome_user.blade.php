@extends('layouts.app')
@section('content')
    <div class="container">

        <div class="row">
            <h1 class="mt-30 text-center col-md-12">kazuhiro掲示板へようこそ</h1>

            <div class="mt-30 text-center col-md-2 mx-auto">
                <a href="{{route('members.create')}}" class="w-10 d-block btn btn-lg btn-primary my-5">新規登録</a>
                <a href="{{url('/login')}}" class="w-10 d-block btn btn-lg btn-secondary my-5">ログイン</a>
            </div>
        </div>
    </div>
@endsection