@php
    $type = $get('brand_type');
    $text = $get('brand_text');
    $logo = $get('brand_logo_path');
@endphp

<div style="padding:12px;border:1px dashed #ddd;border-radius:6px;background:#f9f9f9">
    @if($type === 'logo' && $logo)
        @php
            try {
                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($logo);
            } catch (\Exception $e) {
                $url = null;
            }
        @endphp
        @if($url)
            <img src="{{ $url }}" alt="Logo Preview" style="max-height:50px;max-width:200px;object-fit:contain">
        @else
            <div style="color:#999;font-size:12px">Gambar akan muncul setelah di-upload</div>
        @endif
        <div style="font-size:11px;color:#999;margin-top:4px">Ini adalah preview logo brand di navbar</div>
    @elseif($type === 'text' && $text)
        <div style="font-size:24px;font-weight:bold;color:#1e1e1e">{{ $text }}</div>
        <div style="font-size:11px;color:#999;margin-top:4px">Ini adalah preview teks brand di navbar</div>
    @else
        <div style="color:#999;font-size:12px">Preview akan muncul di sini setelah Anda mengisi form</div>
    @endif
</div>

