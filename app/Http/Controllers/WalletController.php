<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WalletController extends Controller
{
    /**
     * Show the signed-in user's wallet.
     * The wallet is created on first visit if it does not exist yet.
     */
    public function show(Request $request)
    {
        $wallet = $request->user()->wallet()->firstOrCreate(
            [],
            ['balance' => 0, 'currency' => 'MAD']
        );

        return view('wallet.show', compact('wallet'));
    }
}
