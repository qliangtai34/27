@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin-top: 60px;">
    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4 text-center">メール認証が必要です</h3>

            <p class="mb-3">
                ご登録ありがとうございます。<br>
                現在、このアカウントは <strong>メール認証が完了していません</strong>。
            </p>

            <p class="mb-4">
                登録時に入力したメールアドレス宛に、認証用のメールを送信します。<br>
                メール内のリンクをクリックして、認証を完了してください。
            </p>

            {{-- 再送信完了メッセージ --}}
            @if (session('status') === 'verification-link-sent')
                <div class="alert alert-success">
                    認証メールを再送信しました。メールをご確認ください。
                </div>
            @endif

            {{-- 認証メール再送信 --}}
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-primary">
                        認証メールを送信する
                    </button>
                </div>
            </form>

            {{-- ログアウト --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-secondary">
                        ログアウト
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
