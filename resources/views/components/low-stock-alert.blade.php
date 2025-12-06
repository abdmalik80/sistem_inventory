@php
    // Gunakan data yang dikirim dari controller
    $items = $products ?? ($lowStockProducts ?? collect());
@endphp

@if($items->isNotEmpty())
<div style="background-color: #FEE2E2; border-left: 4px solid #EF4444; border-radius: 8px; padding: 16px; margin-bottom: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.08);">
    <div style="display: flex; align-items: flex-start; gap: 12px;">
        <div style="font-size: 24px; flex-shrink: 0;">⚠️</div>
        <div style="flex: 1;">
            <h4 style="color: #7F1D1D; font-weight: 700; margin: 0 0 12px 0; font-size: 1.1rem;">Peringatan: Stok Rendah</h4>
            <p style="color: #7F1D1D; margin: 0 0 8px 0; font-size: 0.95rem;">Produk berikut memiliki stok yang rendah dan perlu segera diisi ulang:</p>
            <ul style="margin: 12px 0 0 0; padding-left: 20px; color: #7F1D1D;">
                @foreach($items as $product)
                    <li style="margin-bottom: 6px; font-weight: 500;">
                        <strong>{{ $product->name }}</strong> - Stok: <span style="color: #EF4444; font-weight: 700;">{{ $product->stock }} pcs</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif
