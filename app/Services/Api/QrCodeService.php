<?php

namespace App\Services\Api;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    //
    public function generateProductQrCode($product)
    {
        // Generate product code (e.g., 12-digit grouped number)
        $productCode = $this->generateUniqueCodeId();

        // QR Code points to product page
        $qrCodeImage = QrCode::size(300)
            ->color(0, 0, 0)
            ->backgroundColor(255, 255, 255)
            ->generate(route('deeplink.product', ['qr_number' => $productCode]));

        // Create a unique filename
        $uuid = Str::uuid();
        $fileName = 'qr_' . $product->id . '.svg';
        $relativePath = 'temp/' . $uuid . '.svg';
        $fullPath = storage_path('app/public/' . $relativePath);

        // Ensure the temp directory exists in public disk
        Storage::disk('public')->makeDirectory('temp');

        // Save the QR image to the `public` disk
        Storage::disk('public')->put($relativePath, $qrCodeImage);

        //Save product code and QR code path (optional)
        $product->update([
            'qr_number' => $productCode,
        ]);

        // Attach the image to the media collection
        $product->addMedia($fullPath)
            ->usingFileName($fileName)
            ->toMediaCollection('product/qr');

        // Delete the temporary QR image
        Storage::disk('public')->delete($relativePath);
    }

    private static function generateUniqueCodeId()
    {
        do {
            $timePart = now()->format('ymd');
            $randomPart = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $referenceId = $timePart . $randomPart;
        } while (Product::where('qr_number', $referenceId)->exists());

        return $referenceId;
    }

    public function generateInvoiceQrCode($invoice)
    {
        // QR Code points to product page
        $qrCodeImage = QrCode::size(300)
            ->color(0, 0, 0)
            ->backgroundColor(255, 255, 255)
            ->generate("Invoice: {$invoice->custom_id}");

        // Create a unique filename
        $uuid = Str::uuid();
        $fileName = 'qr_' . $invoice->id . '.svg';
        $relativePath = 'temp/' . $uuid . '.svg';
        $fullPath = storage_path('app/public/' . $relativePath);

        // Ensure the temp directory exists in public disk
        Storage::disk('public')->makeDirectory('temp');

        // Save the QR image to the `public` disk
        Storage::disk('public')->put($relativePath, $qrCodeImage);

        // Attach the image to the media collection
        $invoice->addMedia($fullPath)
            ->usingFileName($fileName)
            ->toMediaCollection('invoice-qr');

        // Delete the temporary QR image
        Storage::disk('public')->delete($relativePath);
    }
}
