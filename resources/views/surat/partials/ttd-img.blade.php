@php
    $signerInfo = $resolveSigner($jabatan ?? null, $nama ?? null);
    $boxHeight = $height ?? 70;
@endphp
<div class="ttd-space" style="position: relative; height: {{ $boxHeight }}px; display: flex; align-items: center; justify-content: center; margin: 3px 0; {{ !$is_preview && empty($is_drive_export) ? 'cursor: pointer;' : '' }}"
    @if(!$is_preview && empty($is_drive_export)) title="Klik untuk mengubah atau membubuhkan tanda tangan digital ({{ $signerInfo['target'] === 'lurah' ? 'Lurah' : 'Kasi Pemerintahan' }})" onclick="bukaModalTtd('{{ $signerInfo['target'] }}')" @endif>
    @if(!$is_preview)
        @if($signerInfo['has_sig'] || empty($is_drive_export))
            <img @if(!empty($imgId)) id="{{ $imgId }}" @endif
                src="{{ $signerInfo['has_sig'] ? $signerInfo['src'] : '' }}"
                alt="{{ $signerInfo['alt'] }}"
                class="{{ $signerInfo['img_class'] }}"
                style="max-height: {{ $boxHeight }}px; max-width: 165px; object-fit: contain; margin: 0 auto; filter: contrast(125%); display: {{ $signerInfo['has_sig'] ? 'block' : 'none' }};">
        @endif
        @if(empty($is_drive_export))
            <span class="no-print {{ $signerInfo['img_class'] }}-placeholder" style="font-size: 9pt; color: #94a3b8; font-style: italic; display: {{ $signerInfo['has_sig'] ? 'none' : 'inline-block' }};">
                (Klik untuk TTD {{ $signerInfo['target'] === 'lurah' ? 'Lurah' : 'Kasi' }})
            </span>
        @endif
    @endif
</div>
