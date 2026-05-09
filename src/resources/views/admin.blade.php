@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
@endsection

@section('content')
    <div class="admin__content">
      <div class="admin__heading">
        <h2>Admin</h2>
      </div>
      <form class="form" action="/admin" method="get">
        @csrf
        <div class="form__button">
          <button class="form__button-submit" type="submit">お問い合わせ一覧へ</button>
        </div>
      </form>
    </div>
@endsection
