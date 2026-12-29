@extends('layouts.app')

@section('title', 'My wallet')

@section('content')
<h2>My wallet</h2>

<div class="card" style="max-width:420px; margin-top:20px; padding:24px;">
    <div class="muted">Available balance</div>

    <div style="font-size:36px; font-weight:bold; margin-top:10px;">
        {{ number_format((float) $wallet->balance, 2, '.', ',') }} {{ $wallet->currency }}
    </div>

    <p class="muted" style="font-size:13px; margin-top:16px;">
        This wallet is visible only to your signed-in account. Deposits and withdrawals are not enabled.
    </p>
</div>
@endsection
