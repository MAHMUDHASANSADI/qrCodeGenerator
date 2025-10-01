<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function index()
    {
        return view('qrcode.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);

        // Show QR code on page
        $qrCode = QrCode::size(250)->generate($request->text);

        return view('qrcode.index', [
            'qrCode' => $qrCode,
            'text'   => $request->text
        ]);
    }

    public function download($text)
    {
        $image = QrCode::format('png')->size(300)->generate($text);

        $fileName = 'qrcode.png';

        return response($image)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="'.$fileName.'"');
    }
}
