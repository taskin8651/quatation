<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class GuestQuotationController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}$/D'],
            'email' => 'required|string|email|max:254',
            'business' => 'required|string|max:100',
            'business_address' => 'nullable|string|max:180',
            'client_address' => 'nullable|string|max:180',
            'client' => 'required|string|max:100',
            'number' => 'required|string|max:30',
            'date' => 'required|date_format:Y-m-d',
            'valid_until' => 'nullable|date_format:Y-m-d|after_or_equal:date',
            'theme' => 'nullable|in:gold,blue,green,white',
            'logo' => 'nullable|file|mimes:png,jpg,jpeg|max:2048|dimensions:max_width=3000,max_height=3000',
            'signature' => 'nullable|file|mimes:png,jpg,jpeg|max:2048|dimensions:max_width=3000,max_height=3000',
            'stamp' => 'nullable|file|mimes:png,jpg,jpeg|max:2048|dimensions:max_width=3000,max_height=3000',
            'watermark' => 'nullable|boolean',
            'signatory' => 'nullable|string|max:60',
            'bank' => 'nullable|string|max:240',
            'upi' => ['nullable', 'required_with:qr', 'string', 'max:80', 'regex:/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+$/D'],
            'qr' => 'nullable|required_with:upi|file|mimes:png|max:256|dimensions:ratio=1,max_width=1200,max_height=1200',
            'website' => 'nullable|string|max:64',
            'public_email' => 'nullable|email|max:64',
            'public_phone' => 'nullable|string|max:24',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|list|min:1|max:30',
            'items.*.name' => 'required|string|max:120',
            'items.*.quantity' => 'required|numeric|decimal:0,2|between:0.01,10000',
            'items.*.price' => 'required|numeric|decimal:0,2|between:0,10000000',
            'items.*.tax' => 'required|numeric|decimal:0,2|between:0,100',
        ]);

        $lines = [];
        $subtotal = $taxTotal = 0;
        foreach ($data['items'] as $line) {
            // Round each line to paise before applying its tax rate.
            $quantity = (int) round($line['quantity'] * 100);
            $price = (int) round($line['price'] * 100);
            $rate = (int) round($line['tax'] * 100);
            $base = intdiv($quantity * $price + 50, 100);
            $tax = intdiv($base * $rate + 5000, 10000);
            $subtotal += $base;
            $taxTotal += $tax;
            $lines[] = ['amount' => ($base + $tax) / 100] + $line;
        }

        $totals = [
            'subtotal' => $subtotal / 100,
            'tax' => $taxTotal / 100,
            'total' => ($subtotal + $taxTotal) / 100,
        ];
        // Keep guest artwork in memory, separate from stored company assets.
        $images = [];
        foreach (['logo', 'signature', 'stamp', 'qr'] as $key) {
            if ($request->hasFile($key)) {
                $source = @imagecreatefromstring($request->file($key)->get());
                if (!$source) {
                    throw \Illuminate\Validation\ValidationException::withMessages([$key => "Invalid $key image."]);
                }
                $scale = min(1, ($key === 'qr' ? 1200 : 600) / max(imagesx($source), imagesy($source)));
                $width = max(1, (int) round(imagesx($source) * $scale));
                $height = max(1, (int) round(imagesy($source) * $scale));
                $canvas = imagecreatetruecolor($width, $height);
                imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
                imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));
                unset($source);
                ob_start();
                imagepng($canvas);
                $images[$key] = 'data:image/png;base64,'.base64_encode(ob_get_clean());
                unset($canvas);
            }
        }

        // The shared Indian number helper supports up to 99 crore per group.
        $crores = intdiv($subtotal + $taxTotal, 1000000000);
        $remainder = ($subtotal + $taxTotal) % 1000000000;
        $words = $crores < 100 ? amount_in_words_inr($totals['total'])
            : number_to_words_indian($crores).' Crore '.str_replace('One Rupee ', 'One Rupees ', preg_replace('/^Zero /', '', amount_in_words_inr($remainder / 100)));

        $pdf = Pdf::loadView('pdf.guest', compact('data', 'lines', 'totals', 'images', 'words'))->setPaper('a4');
        $pdf->render();
        $dom = $pdf->getDomPDF();
        $font = $dom->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $dom->getCanvas()->page_script(function ($page, $count, $canvas) use ($font) {
            // A fixed watermark can leave the last page's drawing opacity reduced.
            $canvas->set_opacity(1);
            $canvas->text(495, 800, "Page $page of $count", $font, 8, [0.29, 0.35, 0.43]);
        });
        $response = $pdf->download('quotation.pdf');
        DB::table('guest_quotation_contacts')->upsert([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => strtolower($data['email']),
        ], ['email', 'phone'], ['name']);

        return $response->header('Cache-Control', 'private, no-store');
    }
}
