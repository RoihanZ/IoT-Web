<div style="display: flex; flex-direction: column; width: 100%; min-width: 160px; gap: 6px; padding: 4px 0; font-family: sans-serif;">
    <!-- Bagian Atas: Nama Pakan & Persentase -->
    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11px; font-weight: bold; color: #374151;">
        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $brand }}</span>
        <span>{{ $percentage }}%</span>
    </div>

    <!-- Container Bar (Abu-abu) -->
    <div style="width: 100%; height: 10px; background-color: #e5e7eb; border-radius: 9999px; overflow: hidden; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);">
        <!-- Progress Fill (Berwarna) -->
        <div style="width: {{ $percentage }}%; height: 100%; background-color: {{ $hexColor }}; border-radius: 9999px; transition: width 0.7s ease-in-out;">
        </div>
    </div>

    <!-- Bagian Bawah: Info Gram -->
    <div style="font-size: 10px; color: #6b7280; font-style: italic;">
        {{ number_format($gram) }} gram tersisa
    </div>
</div>
