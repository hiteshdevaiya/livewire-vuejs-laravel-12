<?php

namespace App\Services\Api;

use App\Enums\InvoiceType;
use App\Models\Invoice;
use App\Repositories\OrderRepository;
use App\Services\Api\OrderInvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

class InvoiceService
{
    public function createOrder($orderId)
    {
        try {
            $orderInvoiceService = app(OrderInvoiceService::class);
            $orderRepository = app(OrderRepository::class);
            $template = $orderInvoiceService->getDefault();
            $canvasData = $template->canvas_data;
            $items = $this->adjustItemWidths($canvasData['items']);

            $order = $orderRepository->getOneByIdWith([
                'product' => function ($q) {
                    $q->withTrashed();
                },
                'user' => function ($q) {
                    $q->withTrashed();
                },
                'address'
            ], [], [], $orderId);

            $invoice = Invoice::create([
                'invoicable_id' => $order->id,
                'invoicable_type' => get_class($order),
                'template_id' => $template->id,
                'type' => InvoiceType::ORDER->value,
            ]);

            // if($order->invoice_pdf != null){
            //     return;
            // }

            $pdf = $this->configurePdf('pdf.order-invoice', [
                'items' => $items,
                'invoice' => $invoice,
                'height' => $canvasData['height'],
                'width' => $canvasData['width'],
                'paymentLogo' => Vite::asset('resources/images/' . config('constant.invoice_config.payment_method.logo')),
                'invoiceQr' => $invoice->invoice_qr,
                'logo' => Vite::asset('resources/images/' . config('constant.invoice_config.logo')),
            ]);

            $this->savePdfToMedia($invoice, $pdf);

            return $pdf;
        } catch (\Exception $e) {
            Log::info('Error to genrate pdf:' . $e->getMessage());
        }
    }

    private function configurePdf(string $view, array $data)
    {
        $fontCachePath = storage_path('fonts/');
        if (!file_exists($fontCachePath)) {
            mkdir($fontCachePath, 0755, true);
        }

        return Pdf::setOptions([
                'fontDir' => resource_path('fonts/Outfit/'),
                'fontCache' => $fontCachePath,
                'defaultFont' => 'Outfit',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'isFontSubsettingEnabled' => true,
                'isPhpEnabled' => true,
                'dpi' => 97,
            ])->loadView($view, $data);
    }

    private function savePdfToMedia($model, \Barryvdh\DomPDF\PDF $pdf)
    {
        $fileName = rand(1000,9999) . "_{$model->id}_" . now()->format('YmdHis') . '.pdf';
        $relativePath = "temp/{$fileName}";
        $fullPath = storage_path("app/public/{$relativePath}");

        // Ensure temp dir exists
        Storage::disk('public')->makeDirectory('temp');

        // Save PDF temporarily
        Storage::disk('public')->put($relativePath, $pdf->output());

        // Attach to media library
        $model->addMedia($fullPath)
            ->usingFileName($fileName)
            ->toMediaCollection('invoice');

        // Remove temp file
        Storage::disk('public')->delete($relativePath);
    }

    private function adjustItemWidths($items)
    {
        return collect($items)->map(function ($item) {
                if (in_array($item['type'], ['ref_number', 'invoice_number', 'release_date', 'tax_number', 'total_bill_amount', 'total_tax_amount'])) {
                    $item['width'] = $item['width'] + 100;
                }
                return $item;
            })->toArray();
    }
}
