import React, { useState, useRef, useMemo, useEffect } from 'react';
import * as htmlToImage from 'html-to-image';

// Data Lengkap Struktur Organisasi Kelurahan Palanro
const STRUKTUR_DATA = {
    lurah: {
        id: 'lurah',
        title: 'LURAH',
        name: 'KHAERUL IHWAN, S.Kom., M.AP',
        nip: 'NIP. 197707242006041015',
        photo: '/images/lurah.jpg',
        badge: 'Pimpinan Wilayah',
    },
    sekretariat: {
        seklur: {
            id: 'seklur',
            title: 'SEKRETARIS LURAH',
            name: 'SULFAN, S.Hut',
            nip: 'Sekretaris Kelurahan Palanro',
            photo: '/images/sample/seklur_sulfan.jpg',
        },
        staff: [
            { id: 'st_seklur_1', name: 'HERAWATI SYAMSUDDIN, S.Sos', role: 'Staff Administrasi Umum', photo: '/images/sample/staff_herawati.jpg' },
            { id: 'st_seklur_2', name: 'ANDI MUHAMMAD SINRANG', role: 'Staff Pelayanan Publik', photo: '/images/sample/staff_sinrang.jpg' },
        ],
        operator: {
            id: 'op_seklur',
            title: 'OPERATOR',
            name: 'SRI PARWATI ABDULLAH, A.Md. Kep',
            role: 'Operator Sistem & Data Kependudukan',
            photo: '/images/sample/operator_sri_parwati.jpg',
        }
    },
    seksi: [
        {
            id: 'seksi_tapem',
            title: 'KEPALA SEKSI TATA PEMERINTAHAN',
            shortTitle: 'SEKSI PEMERINTAHAN',
            kasi: {
                name: 'SARRAPA, S.Sos',
                photo: '/images/sample/kasi_tapem_sarrapa.jpg',
            },
            staff: [
                { id: 'st_tapem_1', name: 'YUHANISU, S.Sos', photo: '/images/sample/staff_yuhanisu.jpg' },
                { id: 'st_tapem_2', name: 'KASMIN, S.Sos', photo: '/images/sample/staff_kasmin.jpg' },
                { id: 'st_tapem_3', name: 'MIRNASARI USMAN, S.S', photo: '/images/sample/staff_mirnasari.jpg' },
            ]
        },
        {
            id: 'seksi_ppm',
            title: 'KEPALA SEKSI PPM',
            shortTitle: 'SEKSI PPM (Pemberdayaan)',
            kasi: {
                name: '(Plt. Kepala Seksi PPM)',
                photo: '/images/sample/kasi_ppm.jpg',
            },
            staff: [
                { id: 'st_ppm_1', name: 'HARTINA, S.H', photo: '/images/sample/staff_hartina.jpg' },
                { id: 'st_ppm_2', name: 'NUR ANNA, S.E', photo: '/images/sample/staff_nur_anna.jpg' },
            ]
        },
        {
            id: 'seksi_trantib',
            title: 'KEPALA SEKSI TRANTIB',
            shortTitle: 'SEKSI KETENTRAMAN & KETERTIBAN',
            kasi: {
                name: '(Plt. Kepala Seksi Trantib)',
                photo: '/images/sample/kasi_trantib.jpg',
            },
            staff: [
                { id: 'st_trantib_1', name: 'MUNAWARAH', photo: '/images/sample/staff_munawwarah.jpg' },
                { id: 'st_trantib_2', name: 'NURWAHIDA, S.Km', photo: '/images/sample/staff_nurwahida.jpg' },
            ]
        }
    ],
    lingkungan: [
        {
            id: 'lingk_utara',
            title: 'KEPALA LINGKUNGAN PALANRO UTARA',
            shortTitle: 'Lingkungan Palanro Utara',
            kaling: {
                name: 'MUHAMMAD IRHAM YAKUB',
                photo: '/images/sample/kaling_irham.jpg',
            },
            rts: [
                { no: 'RT 01', name: 'MUH. RUSDI', photo: '/images/sample/rt_rusdi.jpg' },
                { no: 'RT 02', name: 'KASMAWATI', photo: '/images/sample/rt_kasmawati.jpg' },
                { no: 'RT 03', name: 'YUSRIANI', photo: '/images/sample/rt_yusriani.jpg' },
                { no: 'RT 04', name: 'WAHYULLAH RUSTAM', photo: '/images/sample/rt_wahyullah.jpg' },
            ]
        },
        {
            id: 'lingk_selatan',
            title: 'KEPALA LINGKUNGAN PALANRO SELATAN',
            shortTitle: 'Lingkungan Palanro Selatan',
            kaling: {
                name: 'RAMLI. P',
                photo: '/images/sample/kaling_ramli.jpg',
            },
            rts: [
                { no: 'RT 01', name: 'SRIANTI', photo: '/images/sample/rt_srianti.jpg' },
                { no: 'RT 02', name: 'DARMAN ARSYAM', photo: '/images/sample/rt_darman.jpg' },
                { no: 'RT 03', name: 'MUSHAF', photo: '/images/sample/rt_mushaf.jpg' },
                { no: 'RT 04', name: 'MATTINGARA', photo: '/images/sample/rt_mattingara.jpg' },
            ]
        },
        {
            id: 'lingk_kampungbaru',
            title: 'KEPALA LINGKUNGAN KAMPUNG BARU',
            shortTitle: 'Lingkungan Kampung Baru',
            kaling: {
                name: 'SULTAN BANDE, B.Sc',
                photo: '/images/sample/kaling_sultan.jpg',
            },
            rts: [
                { no: 'RT 01', name: 'MUH. NUNG', photo: '/images/sample/rt_nung.jpg' },
                { no: 'RT 02', name: 'RAHMAWATI', photo: '/images/sample/rt_rahmawati.jpg' },
                { no: 'RT 03', name: 'MUAMALAH', photo: '/images/sample/rt_muamalah.jpg' },
            ]
        },
        {
            id: 'lingk_pekkae',
            title: 'KEPALA LINGKUNGAN PEKKAE',
            shortTitle: 'Lingkungan Pekkae',
            kaling: {
                name: 'BAHARUDDIN NILA',
                photo: '/images/sample/kaling_baharuddin.jpg',
            },
            rts: [
                { no: 'RT 01', name: 'ERWIN', photo: '/images/sample/rt_erwin.jpg' },
                { no: 'RT 02', name: 'FITRIANI', photo: '/images/sample/rt_fitriani.jpg' },
                { no: 'RT 03', name: 'HASNAENI', photo: '/images/sample/rt_hasnaeni.jpg' },
            ]
        }
    ]
};

// Komponen Card Foto Standar
function ProfileImage({ src, alt, className = "w-full h-full" }) {
    const [imgSrc, setImgSrc] = useState(src);

    useEffect(() => {
        setImgSrc(src);
    }, [src]);

    if (!imgSrc) {
        return (
            <div
                aria-label={alt || "Tanpa Foto Profil"}
                className={`${className} flex items-center justify-center bg-slate-100 text-slate-400`}
            >
                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                </svg>
            </div>
        );
    }

    const handleError = () => {
        setImgSrc('');
    };

    return (
        <img
            src={imgSrc}
            alt={alt || "Foto Pejabat"}
            onError={handleError}
            className={`${className} object-cover object-top transition duration-200 group-hover:scale-105`}
            loading="lazy"
        />
    );
}

// Komponen Garis Lurus Vertikal Antar-Kotak (Sesuai Contoh Resmi Pemerintah, Tanpa Panah)
function ConnectorLine({ height = 18 }) {
    return (
        <div className="w-full flex items-center justify-center my-0 py-0 z-10 pointer-events-none -my-px">
            <div
                className="w-[2.5px] bg-[#165B33]"
                style={{ height: `${height}px` }}
            ></div>
        </div>
    );
}

export default function BaganOrganisasi({ initialData }) {
    const data = initialData || (typeof window !== 'undefined' && window.__STRUKTUR_DATA__) || STRUKTUR_DATA;
    const chartContainerRef = useRef(null);
    const [searchQuery, setSearchQuery] = useState('');
    const [zoomLevel, setZoomLevel] = useState(1);
    const [isExporting, setIsExporting] = useState(false);
    const [exportStatus, setExportStatus] = useState('');
    const [activeMatchIndex, setActiveMatchIndex] = useState(0);
    const [focusedNodeId, setFocusedNodeId] = useState(null);
    const [isDropdownOpen, setIsDropdownOpen] = useState(false);

    // Indeks data seluruh personel dalam bagan untuk pencarian cepat
    const searchableItems = useMemo(() => {
        const list = [];
        if (data?.lurah) {
            list.push({
                id: 'bagan-node-lurah',
                name: data.lurah.name || 'Lurah Palanro',
                title: data.lurah.title || 'Kepala Kelurahan Palanro',
                category: 'Pimpinan Wilayah',
                nip: data.lurah.nip || '',
                photo: data.lurah.photo,
            });
        }
        if (Array.isArray(data?.seksi)) {
            data.seksi.forEach((s, sIdx) => {
                if (s?.kasi) {
                    list.push({
                        id: `bagan-node-kasi-${sIdx}`,
                        name: s.kasi.name || 'Kepala Seksi',
                        title: s.title || s.kasi.title || 'Kepala Seksi',
                        category: s.title || 'Seksi Kelurahan',
                        nip: s.kasi.nip || '',
                        photo: s.kasi.photo,
                    });
                }
                const staffList = Array.isArray(s?.staff) ? s.staff : (Array.isArray(s?.staf) ? s.staf : []);
                staffList.forEach((st, stIdx) => {
                    list.push({
                        id: `bagan-node-staf-${sIdx}-${st.id || stIdx}`,
                        name: st.name || 'Staf',
                        title: `Staf ${s.title || ''}`,
                        category: s.title || 'Seksi Kelurahan',
                        nip: st.nip || '',
                        photo: st.photo,
                    });
                });
            });
        }
        if (data?.sekretariat?.seklur) {
            list.push({
                id: 'bagan-node-seklur',
                name: data.sekretariat.seklur.name || 'Sekretaris Kelurahan',
                title: data.sekretariat.seklur.title || 'Sekretaris Kelurahan Palanro',
                category: 'Sekretariat',
                nip: data.sekretariat.seklur.nip || '',
                photo: data.sekretariat.seklur.photo,
            });
        }
        const seklurStaff = Array.isArray(data?.sekretariat?.staff) ? data.sekretariat.staff : (Array.isArray(data?.sekretariat?.staf) ? data.sekretariat.staf : []);
        seklurStaff.forEach((st, stIdx) => {
            list.push({
                id: `bagan-node-staf-seklur-${st.id || stIdx}`,
                name: st.name || 'Staf Sekretariat',
                title: 'Staf Sekretariat',
                category: 'Sekretariat',
                nip: st.nip || '',
                photo: st.photo,
            });
        });
        if (data?.sekretariat?.operator) {
            list.push({
                id: 'bagan-node-operator',
                name: data.sekretariat.operator.name || 'Operator Komputer',
                title: data.sekretariat.operator.title || 'Operator Komputer & IT',
                category: 'Sekretariat',
                nip: data.sekretariat.operator.nip || '',
                photo: data.sekretariat.operator.photo,
            });
        }
        if (Array.isArray(data?.lingkungan)) {
            data.lingkungan.forEach((lingk, lIdx) => {
                if (lingk?.kaling) {
                    list.push({
                        id: `bagan-node-kaling-${lingk.id || lIdx}`,
                        name: lingk.kaling.name || 'Kepala Lingkungan',
                        title: lingk.title || 'Kepala Lingkungan',
                        category: lingk.title || 'Lingkungan',
                        nip: lingk.kaling.nip || '',
                        photo: lingk.kaling.photo,
                    });
                }
                const rts = Array.isArray(lingk?.rts) ? lingk.rts : (Array.isArray(lingk?.rt) ? lingk.rt : []);
                rts.forEach((rt, rIdx) => {
                    const rtNoClean = (rt.no || `RT-${rIdx + 1}`).replace(/\s+/g, '-');
                    list.push({
                        id: `bagan-node-rt-${lingk.id || lIdx}-${rtNoClean}`,
                        name: rt.name || `Ketua ${rt.no || 'RT'}`,
                        title: `${rt.no || 'RT'} (${lingk.title || 'Lingkungan'})`,
                        category: lingk.title || 'Lingkungan',
                        nip: rt.nip || '',
                        photo: rt.photo,
                    });
                });
            });
        }
        return list;
    }, [data]);

    // Filter daftar yang cocok dengan kata kunci
    const matchingItems = useMemo(() => {
        const q = (searchQuery || '').trim().toLowerCase();
        if (!q) return [];
        return searchableItems.filter(item =>
            (item.name || '').toLowerCase().includes(q) ||
            (item.title || '').toLowerCase().includes(q) ||
            (item.category || '').toLowerCase().includes(q) ||
            (item.nip || '').toLowerCase().includes(q)
        );
    }, [searchQuery, searchableItems]);

    // Fungsi gulir otomatis dan sorot kartu yang dipilih
    const jumpToNode = (id) => {
        setFocusedNodeId(id);
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
            setTimeout(() => {
                setFocusedNodeId(null);
            }, 3500);
        }
        setIsDropdownOpen(false);
    };

    const handleNextMatch = () => {
        if (matchingItems.length === 0) return;
        const nextIdx = (activeMatchIndex + 1) % matchingItems.length;
        setActiveMatchIndex(nextIdx);
        jumpToNode(matchingItems[nextIdx].id);
    };

    const handlePrevMatch = () => {
        if (matchingItems.length === 0) return;
        const prevIdx = (activeMatchIndex - 1 + matchingItems.length) % matchingItems.length;
        setActiveMatchIndex(prevIdx);
        jumpToNode(matchingItems[prevIdx].id);
    };

    const getNodeClass = (name, title = '', id = '', defaultHover = 'hover:shadow-md') => {
        const isFocused = focusedNodeId && focusedNodeId === id;
        if (isFocused) {
            return 'ring-4 ring-amber-400 scale-105 shadow-2xl z-40 bg-amber-50 animate-pulse';
        }
        if (searchQuery.trim()) {
            const q = searchQuery.toLowerCase();
            const matchesQuery = (name || '').toLowerCase().includes(q) || (title || '').toLowerCase().includes(q);
            if (matchesQuery) {
                return 'ring-4 ring-amber-400 scale-105 shadow-xl z-30 bg-amber-50/70 opacity-100';
            }
            return 'opacity-35 grayscale-[30%] transition-opacity duration-300';
        }
        return defaultHover;
    };

    // Global bridge agar pencarian di header halaman profil dapat mengontrol bagan
    useEffect(() => {
        window.__cariBaganOrganisasi = (query) => {
            setSearchQuery(query);
            setIsDropdownOpen(true);
            setActiveMatchIndex(0);
            const targetEl = document.getElementById('struktur');
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }
        };
        return () => {
            delete window.__cariBaganOrganisasi;
        };
    }, []);

    const handleZoomIn = () => setZoomLevel(prev => Math.min(prev + 0.1, 1.4));
    const handleZoomOut = () => setZoomLevel(prev => Math.max(prev - 0.1, 0.7));
    const handleResetZoom = () => setZoomLevel(1);

    const handleDownload = async (format = 'png') => {
        if (!chartContainerRef.current) return;
        setIsExporting(true);
        setExportStatus(`Sedang memproses gambar ${format.toUpperCase()}...`);

        try {
            const node = chartContainerRef.current;
            const originalTransform = node.style.transform;
            node.style.transform = 'scale(1)';

            const options = {
                pixelRatio: 2,
                backgroundColor: '#ffffff',
                cacheBust: true,
            };

            let dataUrl;
            if (format === 'png') {
                dataUrl = await htmlToImage.toPng(node, options);
            } else {
                dataUrl = await htmlToImage.toJpeg(node, { ...options, quality: 0.95 });
            }

            node.style.transform = originalTransform;

            const link = document.createElement('a');
            link.download = `Bagan-Struktur-Organisasi-Kelurahan-Palanro.${format}`;
            link.href = dataUrl;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            setExportStatus(`Bagan berhasil diunduh (${format.toUpperCase()})!`);
            setTimeout(() => setExportStatus(''), 3500);
        } catch (error) {
            console.error('Gagal mengekspor bagan:', error);
            setExportStatus('Terjadi kesalahan saat mengekspor gambar.');
            setTimeout(() => setExportStatus(''), 4000);
        } finally {
            setIsExporting(false);
        }
    };

    return (
        <div className="w-full">
            {/* TOOLBAR KONTROL ATAS (SEARCH INTERAKTIF, ZOOM, & EXPORT) */}
            <div className="bg-white border border-slate-200/90 rounded-2xl p-4 mb-6 shadow-xs flex flex-wrap items-center justify-between gap-4">

                {/* Kolom Kiri: Search Filter Interaktif & Auto-Jump */}
                <div className="flex flex-wrap items-center gap-3 relative">
                    <div className="relative w-72 sm:w-96 flex items-center">
                        <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i className="fa-solid fa-magnifying-glass text-xs"></i>
                        </div>
                        <input
                            type="text"
                            placeholder="Cari pejabat, seksi, staf, RT..."
                            value={searchQuery}
                            onChange={(e) => {
                                setSearchQuery(e.target.value);
                                setIsDropdownOpen(true);
                                setActiveMatchIndex(0);
                            }}
                            onFocus={() => {
                                if (searchQuery.trim()) setIsDropdownOpen(true);
                            }}
                            className="w-full pl-9 pr-24 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500/30 focus:border-sky-600 transition leading-normal placeholder:text-slate-400 font-medium"
                        />
                        
                        {/* Status Count Badge inside Search Bar */}
                        <div className="absolute inset-y-0 right-0 pr-2 flex items-center gap-1.5">
                            {searchQuery.trim() && (
                                <span className={`text-[10px] font-extrabold px-1.5 py-0.5 rounded-md ${matchingItems.length > 0 ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-rose-100 text-rose-700 border border-rose-200'}`}>
                                    {matchingItems.length > 0 ? `${matchingItems.length} hasil` : '0 hasil'}
                                </span>
                            )}
                            {searchQuery && (
                                <button
                                    type="button"
                                    onClick={() => {
                                        setSearchQuery('');
                                        setIsDropdownOpen(false);
                                        setFocusedNodeId(null);
                                    }}
                                    className="p-1 text-slate-400 hover:text-slate-600 text-xs transition"
                                    title="Hapus pencarian"
                                >
                                    <i className="fa-solid fa-xmark"></i>
                                </button>
                            )}
                        </div>
                    </div>

                    {/* Navigasi Next/Prev Hasil Pencarian */}
                    {matchingItems.length > 0 && (
                        <div className="flex items-center gap-1 bg-slate-100 p-0.5 rounded-xl border border-slate-200 text-xs shadow-2xs">
                            <button
                                type="button"
                                onClick={handlePrevMatch}
                                className="px-2 py-1 text-slate-600 hover:text-slate-900 hover:bg-white rounded-lg transition"
                                title="Hasil Sebelumnya"
                            >
                                <i className="fa-solid fa-chevron-up text-[10px]"></i>
                            </button>
                            <span className="text-[11px] font-bold text-slate-700 px-1">
                                {activeMatchIndex + 1}/{matchingItems.length}
                            </span>
                            <button
                                type="button"
                                onClick={handleNextMatch}
                                className="px-2 py-1 text-slate-600 hover:text-slate-900 hover:bg-white rounded-lg transition"
                                title="Hasil Berikutnya (Lompat ke Posisi)"
                            >
                                <i className="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>
                        </div>
                    )}

                    {/* Dropdown Live Results Popup */}
                    {isDropdownOpen && searchQuery.trim() && (
                        <div className="absolute top-full left-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-xl z-50 overflow-hidden max-h-72 overflow-y-auto">
                            <div className="p-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-[11px] font-bold text-slate-600">
                                <span className="flex items-center gap-1.5">
                                    <i className="fa-solid fa-users text-sky-600"></i>
                                    Hasil Pencarian Pejabat & Staf ({matchingItems.length})
                                </span>
                                <button
                                    type="button"
                                    onClick={() => setIsDropdownOpen(false)}
                                    className="text-slate-400 hover:text-slate-600 p-0.5"
                                >
                                    <i className="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            {matchingItems.length === 0 ? (
                                <div className="p-4 text-center text-xs text-slate-400">
                                    Tidak ada nama pejabat, staf, atau RT yang sesuai kata kunci.
                                </div>
                            ) : (
                                <div className="divide-y divide-slate-100">
                                    {matchingItems.map((item, idx) => (
                                        <button
                                            key={item.id}
                                            type="button"
                                            onClick={() => {
                                                setActiveMatchIndex(idx);
                                                jumpToNode(item.id);
                                            }}
                                            className="w-full p-2.5 text-left hover:bg-sky-50/80 flex items-center gap-3 transition group cursor-pointer"
                                        >
                                            <div className="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden border border-emerald-200">
                                                {item.photo ? (
                                                    <img src={item.photo} alt={item.name} className="w-full h-full object-cover" />
                                                ) : (
                                                    <i className="fa-solid fa-user text-[11px]"></i>
                                                )}
                                            </div>
                                            <div className="flex-1 min-w-0">
                                                <div className="flex items-center gap-1.5">
                                                    <span className="text-xs font-bold text-slate-800 truncate group-hover:text-sky-700">
                                                        {item.name}
                                                    </span>
                                                    <span className="text-[9px] font-semibold text-sky-700 bg-sky-50 px-1.5 py-0.2 rounded border border-sky-200 shrink-0">
                                                        {item.category}
                                                    </span>
                                                </div>
                                                <p className="text-[11px] text-slate-500 truncate">{item.title}</p>
                                            </div>
                                            <span className="text-[10px] text-sky-600 font-bold opacity-0 group-hover:opacity-100 transition flex items-center gap-1">
                                                <span>Lihat</span>
                                                <i className="fa-solid fa-arrow-right text-[9px]"></i>
                                            </span>
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>
                    )}
                </div>

                {/* Kolom Kanan: Zoom & Unduh Gambar (html-to-image) */}
                <div className="flex flex-wrap items-center gap-2">

                    {/* Zoom Controller */}
                    <div className="inline-flex items-center bg-slate-100 p-0.5 rounded-xl border border-slate-200 text-xs">
                        <button
                            onClick={handleZoomOut}
                            className="px-2.5 py-1 text-slate-600 hover:text-slate-900 hover:bg-white rounded-lg transition"
                            title="Perkecil Bagan"
                        >
                            <i className="fa-solid fa-magnifying-glass-minus"></i>
                        </button>
                        <span className="px-2 text-[11px] font-bold text-slate-600 min-w-[42px] text-center">
                            {Math.round(zoomLevel * 100)}%
                        </span>
                        <button
                            onClick={handleZoomIn}
                            className="px-2.5 py-1 text-slate-600 hover:text-slate-900 hover:bg-white rounded-lg transition"
                            title="Perbesar Bagan"
                        >
                            <i className="fa-solid fa-magnifying-glass-plus"></i>
                        </button>
                        <button
                            onClick={handleResetZoom}
                            className="px-2 py-1 text-[11px] text-slate-500 hover:text-slate-900 hover:bg-white rounded-lg transition"
                            title="Reset Skala"
                        >
                            Reset
                        </button>
                    </div>

                    {/* Tombol Unduh PNG menggunakan html-to-image */}
                    <button
                        onClick={() => handleDownload('png')}
                        disabled={isExporting}
                        className="inline-flex items-center space-x-1.5 px-3.5 py-1.5 bg-[#165B33] hover:bg-[#124b2a] text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-95 disabled:opacity-50"
                        title="Unduh bagan lengkap dalam format gambar PNG resolusi tinggi"
                    >
                        {isExporting ? (
                            <i className="fa-solid fa-spinner fa-spin text-xs"></i>
                        ) : (
                            <i className="fa-solid fa-file-image text-xs"></i>
                        )}
                        <span>Unduh .PNG</span>
                    </button>

                    {/* Tombol Unduh JPG menggunakan html-to-image */}
                    <button
                        onClick={() => handleDownload('jpg')}
                        disabled={isExporting}
                        className="inline-flex items-center space-x-1.5 px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-xs transition active:scale-95 disabled:opacity-50"
                        title="Unduh bagan dalam format JPEG"
                    >
                        <i className="fa-solid fa-download text-xs"></i>
                        <span>.JPG</span>
                    </button>
                </div>
            </div>

            {/* Status Notifikasi Download */}
            {exportStatus && (
                <div className="mb-4 p-3 bg-sky-50 border border-sky-200 text-sky-800 text-xs font-medium rounded-xl flex items-center justify-between">
                    <div className="flex items-center space-x-2">
                        <i className="fa-solid fa-circle-check text-sky-600"></i>
                        <span>{exportStatus}</span>
                    </div>
                    {isExporting && <span className="text-[11px] text-sky-600">Mohon tunggu...</span>}
                </div>
            )}

            {/* PETUNJUK GESER UNTUK MOBILE */}
            <div className="xl:hidden mb-3 flex items-center justify-center space-x-2 text-[11px] text-slate-500 bg-white py-2 px-3 rounded-xl border border-slate-200">
                <i className="fa-solid fa-arrows-left-right text-sky-600"></i>
                <span>Geser ke samping untuk melihat seluruh bagan atau gunakan tombol zoom di atas</span>
            </div>

            {/* AREA CANVAS BAGAN YANG AKAN DIEKSPOR KE GAMBAR */}
            <div className="w-full overflow-x-auto pb-8 pt-2">
                <div
                    ref={chartContainerRef}
                    style={{
                        width: '1240px',
                        minWidth: '1240px',
                        maxWidth: '1240px',
                        transform: `scale(${zoomLevel})`,
                        transformOrigin: 'top center',
                        transition: 'transform 0.2s ease-out',
                    }}
                    className="bg-gradient-to-b from-[#e8f5e9]/90 via-[#f2f9f1]/70 to-white rounded-3xl p-8 border-2 border-[#165B33]/30 shadow-md relative mx-auto"
                >
                    {/* Watermark Lambang Daerah di Latar Belakang */}
                    <div className="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.06]">
                        <img src="/images/logo-barru.png" alt="Lambang Kabupaten Barru" className="w-[420px] h-[420px] object-contain" />
                    </div>

                    {/* KONTEN DIAGRAM DENGAN LEBAR TETAP 1176px & TINGGI RELATIF */}
                    <div style={{ width: '1176px', position: 'relative' }} className="z-10 mx-auto">

                        {/* ========================================================================= */}
                        {/* SINGLE UNIFIED SVG CONNECTOR SYSTEM (PERSIS DENGAN CONTOH BAGAN RESMI)    */}
                        {/* ========================================================================= */}
                        <svg
                            style={{
                                position: 'absolute',
                                top: 0,
                                left: 0,
                                width: '1176px',
                                height: '536px',
                                pointerEvents: 'none',
                                zIndex: 10,
                            }}
                            viewBox="0 0 1176 536"
                            fill="none"
                        >
                            {/* 1. BATANG VERTIKAL UTAMA TENGAH */}
                            {/* Keluar dari dasar tengah kotak Lurah (X: 588, Y: 95) lurus tembus ke distributor Lingkungan (Y: 512) */}
                            <line x1="588" y1="95" x2="588" y2="512" stroke="#165B33" strokeWidth="2.5" />

                            {/* 2. JALUR DARI BATANG VERTIKAL MENUJU SEKRETARIS LURAH (PERSIS CONTOH GAMBAR RESMI) */}
                            {/* Bercabang ke kanan dari batang vertikal di Y: 114 menuju ke Kolom 3 (X: 1038) */}
                            <line x1="588" y1="114" x2="1038" y2="114" stroke="#165B33" strokeWidth="2.5" />
                            {/* Belok 90 derajat turun lurus menempel langsung pada border atas kotak Sekretaris Lurah di Y: 156 */}
                            <line x1="1038" y1="114" x2="1038" y2="156" stroke="#165B33" strokeWidth="2.5" />

                            {/* 3. DISTRIBUTOR TINGKAT 2 (UNTUK 3 SEKSI DI ROW 2 DI Y: 135) */}
                            <line x1="138" y1="135" x2="738" y2="135" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kasi Tapem di Col 0 (X: 138, Y: 156) */}
                            <line x1="138" y1="135" x2="138" y2="156" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kasi PPM di Col 1 (X: 438, Y: 156) */}
                            <line x1="438" y1="135" x2="438" y2="156" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kasi Trantib di Col 2 (X: 738, Y: 156) */}
                            <line x1="738" y1="135" x2="738" y2="156" stroke="#165B33" strokeWidth="2.5" />

                            {/* 4. DISTRIBUTOR TINGKAT 3 (UNTUK 4 KEPALA LINGKUNGAN DI Y: 512) */}
                            <line x1="138" y1="512" x2="1038" y2="512" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kaling Palanro Utara di Col 0 (X: 138, Y: 536) */}
                            <line x1="138" y1="512" x2="138" y2="536" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kaling Palanro Selatan di Col 1 (X: 438, Y: 536) */}
                            <line x1="438" y1="512" x2="438" y2="536" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kaling Kampung Baru di Col 2 (X: 738, Y: 536) */}
                            <line x1="738" y1="512" x2="738" y2="536" stroke="#165B33" strokeWidth="2.5" />

                            {/* Turun lurus menyentuh border atas Kaling Pekkae di Col 3 (X: 1038, Y: 536) */}
                            <line x1="1038" y1="512" x2="1038" y2="536" stroke="#165B33" strokeWidth="2.5" />
                        </svg>

                        {/* ============================================================== */}
                        {/* ROW 1: LURAH (Presisi di Tengah: Left 408px, Width 360px)       */}
                        {/* ============================================================== */}
                        <div style={{ width: '1176px', height: '156px', position: 'relative' }}>
                            <div
                                style={{
                                    position: 'absolute',
                                    left: '408px',
                                    top: '0px',
                                    width: '360px',
                                    height: '96px',
                                    zIndex: 20,
                                }}
                            >
                                <div
                                    id="bagan-node-lurah"
                                    className={`w-[360px] h-[96px] bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition duration-200 ${getNodeClass(data.lurah.name, data.lurah.title, 'bagan-node-lurah')}`}
                                >
                                    <div className="w-20 h-[96px] bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                        <ProfileImage
                                            src={data.lurah.photo}
                                            alt={data.lurah.name}
                                        />
                                    </div>
                                    <div className="flex-1 flex flex-col min-h-0">
                                        <div className="bg-[#165B33] text-white text-center font-bold py-1 px-2 text-xs uppercase tracking-wider shrink-0 flex items-center justify-center">
                                            {data.lurah.title}
                                        </div>
                                        <div className="flex-1 bg-white text-slate-900 font-extrabold text-center flex flex-col items-center justify-center py-2 px-2 text-xs leading-tight">
                                            <span>{data.lurah.name}</span>
                                            <span className="text-[10px] text-slate-500 font-medium mt-0.5">
                                                {data.lurah.nip}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* ============================================================== */}
                        {/* ROW 2: 4 KOLOM UTAMA (SEKSI 1, SEKSI 2, SEKSI 3, SEKRETARIAT) */}
                        {/* ============================================================== */}
                        <div style={{ width: '1176px', minHeight: '340px' }} className="grid grid-cols-4 gap-6 items-start relative z-20">

                            {/* KOLOM 0: KEPALA SEKSI TATA PEMERINTAHAN & STAFF */}
                            <div className="flex flex-col items-center w-full">
                                <div
                                    id="bagan-node-kasi-0"
                                    className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition ${getNodeClass(data.seksi[0].kasi.name, data.seksi[0].title, 'bagan-node-kasi-0')}`}
                                >
                                    <div className="w-16 h-18 bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                        <ProfileImage
                                            src={data.seksi[0].kasi.photo}
                                            alt={data.seksi[0].kasi.name}
                                        />
                                    </div>
                                    <div className="flex-1 flex flex-col min-h-0">
                                        <div className="bg-[#165B33] text-white text-center font-bold py-1 px-1 text-[10px] uppercase leading-tight shrink-0 flex items-center justify-center">
                                            {data.seksi[0].title}
                                        </div>
                                        <div className="flex-1 bg-white text-slate-900 font-bold text-center flex flex-col items-center justify-center p-1.5 text-xs leading-tight">
                                            <span>{data.seksi[0].kasi.name}</span>
                                        </div>
                                    </div>
                                </div>

                                <ConnectorLine height={18} />

                                <div className="w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden">
                                    <div className="bg-[#165B33] text-white text-center font-bold py-1 text-xs uppercase tracking-wider">
                                        STAFF
                                    </div>
                                    <div className="divide-y divide-[#165B33]/40">
                                        {data.seksi[0].staff.map((st) => (
                                            <div
                                                key={st.id}
                                                id={`bagan-node-staf-0-${st.id}`}
                                                className={`flex items-center group transition ${getNodeClass(st.name, 'Staff', `bagan-node-staf-0-${st.id}`, 'hover:bg-emerald-50/50')}`}
                                            >
                                                <div className="w-12 h-14 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                                    <ProfileImage src={st.photo} alt={st.name} />
                                                </div>
                                                <div className="px-2 py-1.5 flex-1 text-center text-xs font-bold text-slate-800 flex flex-col items-center justify-center leading-tight">
                                                    <span>{st.name}</span>
                                                    {st.nip && (
                                                        <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                            {st.nip.startsWith('NIP') ? st.nip : `NIP. ${st.nip}`}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {/* KOLOM 1: KEPALA SEKSI PPM & STAFF */}
                            <div className="flex flex-col items-center w-full">
                                <div
                                    id="bagan-node-kasi-1"
                                    className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition ${getNodeClass(data.seksi[1].kasi.name, data.seksi[1].title, 'bagan-node-kasi-1')}`}
                                >
                                    <div className="w-16 h-18 bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                        <ProfileImage
                                            src={data.seksi[1].kasi.photo}
                                            alt={data.seksi[1].kasi.name}
                                        />
                                    </div>
                                    <div className="flex-1 flex flex-col min-h-0">
                                        <div className="bg-[#165B33] text-white text-center font-bold py-1 px-1 text-[10px] uppercase leading-tight shrink-0 flex items-center justify-center">
                                            {data.seksi[1].title}
                                        </div>
                                        <div className="flex-1 bg-white text-slate-900 font-bold text-center flex flex-col items-center justify-center p-1.5 text-xs leading-tight">
                                            <span>{data.seksi[1].kasi.name}</span>
                                        </div>
                                    </div>
                                </div>

                                <ConnectorLine height={18} />

                                <div className="w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden">
                                    <div className="bg-[#165B33] text-white text-center font-bold py-1 text-xs uppercase tracking-wider">
                                        STAFF
                                    </div>
                                    <div className="divide-y divide-[#165B33]/40">
                                        {data.seksi[1].staff.map((st) => (
                                            <div
                                                key={st.id}
                                                id={`bagan-node-staf-1-${st.id}`}
                                                className={`flex items-center group transition ${getNodeClass(st.name, 'Staff', `bagan-node-staf-1-${st.id}`, 'hover:bg-emerald-50/50')}`}
                                            >
                                                <div className="w-12 h-14 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                                    <ProfileImage src={st.photo} alt={st.name} />
                                                </div>
                                                <div className="px-2 py-1.5 flex-1 text-center text-xs font-bold text-slate-800 flex flex-col items-center justify-center leading-tight">
                                                    <span>{st.name}</span>
                                                    {st.nip && (
                                                        <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                            {st.nip.startsWith('NIP') ? st.nip : `NIP. ${st.nip}`}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {/* KOLOM 2: KEPALA SEKSI TRANTIB & STAFF */}
                            <div className="flex flex-col items-center w-full">
                                <div
                                    id="bagan-node-kasi-2"
                                    className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition ${getNodeClass(data.seksi[2].kasi.name, data.seksi[2].title, 'bagan-node-kasi-2')}`}
                                >
                                    <div className="w-16 h-18 bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                        <ProfileImage
                                            src={data.seksi[2].kasi.photo}
                                            alt={data.seksi[2].kasi.name}
                                        />
                                    </div>
                                    <div className="flex-1 flex flex-col min-h-0">
                                        <div className="bg-[#165B33] text-white text-center font-bold py-1 px-1 text-[10px] uppercase leading-tight shrink-0 flex items-center justify-center">
                                            {data.seksi[2].title}
                                        </div>
                                        <div className="flex-1 bg-white text-slate-900 font-bold text-center flex flex-col items-center justify-center p-1.5 text-xs leading-tight">
                                            <span>{data.seksi[2].kasi.name}</span>
                                        </div>
                                    </div>
                                </div>

                                <ConnectorLine height={18} />

                                <div className="w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden">
                                    <div className="bg-[#165B33] text-white text-center font-bold py-1 text-xs uppercase tracking-wider">
                                        STAFF
                                    </div>
                                    <div className="divide-y divide-[#165B33]/40">
                                        {data.seksi[2].staff.map((st) => (
                                            <div
                                                key={st.id}
                                                id={`bagan-node-staf-2-${st.id}`}
                                                className={`flex items-center group transition ${getNodeClass(st.name, 'Staff', `bagan-node-staf-2-${st.id}`, 'hover:bg-emerald-50/50')}`}
                                            >
                                                <div className="w-12 h-14 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                                    <ProfileImage src={st.photo} alt={st.name} />
                                                </div>
                                                <div className="px-2 py-1.5 flex-1 text-center text-xs font-bold text-slate-800 flex flex-col items-center justify-center leading-tight">
                                                    <span>{st.name}</span>
                                                    {st.nip && (
                                                        <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                            {st.nip.startsWith('NIP') ? st.nip : `NIP. ${st.nip}`}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {/* KOLOM 3: SEKRETARIS LURAH, STAFF SEKRETARIAT, & OPERATOR */}
                            <div className="flex flex-col items-center w-full">
                                <div
                                    id="bagan-node-seklur"
                                    className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition ${getNodeClass(data.sekretariat.seklur.name, data.sekretariat.seklur.title, 'bagan-node-seklur')}`}
                                >
                                    <div className="w-16 h-18 bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                        <ProfileImage
                                            src={data.sekretariat.seklur.photo}
                                            alt={data.sekretariat.seklur.name}
                                        />
                                    </div>
                                    <div className="flex-1 flex flex-col min-h-0">
                                        <div className="bg-[#165B33] text-white text-center font-bold py-1 px-1 text-[10px] uppercase leading-tight shrink-0 flex items-center justify-center">
                                            {data.sekretariat.seklur.title}
                                        </div>
                                        <div className="flex-1 bg-white text-slate-900 font-bold text-center flex flex-col items-center justify-center p-1.5 text-xs leading-tight">
                                            <span>{data.sekretariat.seklur.name}</span>
                                            {data.sekretariat.seklur.nip && (
                                                <span className="text-[9.5px] text-slate-500 font-medium mt-0.5">
                                                    {data.sekretariat.seklur.nip.startsWith('NIP') || data.sekretariat.seklur.nip.startsWith('Sekretaris') ? data.sekretariat.seklur.nip : `NIP. ${data.sekretariat.seklur.nip}`}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>

                                <ConnectorLine height={18} />

                                <div className="w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden">
                                    <div className="bg-[#165B33] text-white text-center font-bold py-1 text-xs uppercase tracking-wider">
                                        STAFF
                                    </div>
                                    <div className="divide-y divide-[#165B33]/40">
                                        {data.sekretariat.staff.map((st) => (
                                            <div
                                                key={st.id}
                                                id={`bagan-node-staf-seklur-${st.id}`}
                                                className={`flex items-center group transition ${getNodeClass(st.name, 'Staff', `bagan-node-staf-seklur-${st.id}`, 'hover:bg-emerald-50/50')}`}
                                            >
                                                <div className="w-12 h-14 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                                    <ProfileImage src={st.photo} alt={st.name} />
                                                </div>
                                                <div className="px-2 py-1.5 flex-1 text-center text-xs font-bold text-slate-800 flex flex-col items-center justify-center leading-tight">
                                                    <span>{st.name}</span>
                                                    {st.nip && (
                                                        <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                            {st.nip.startsWith('NIP') ? st.nip : `NIP. ${st.nip}`}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                <ConnectorLine height={18} />

                                <div
                                    id="bagan-node-operator"
                                    className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden group transition ${getNodeClass(data.sekretariat.operator.name, 'Operator', 'bagan-node-operator')}`}
                                >
                                    <div className="bg-[#165B33] text-white text-center font-bold py-1 text-xs uppercase tracking-wider">
                                        {data.sekretariat.operator.title}
                                    </div>
                                    <div className="flex items-center hover:bg-emerald-50/50 transition">
                                        <div className="w-12 h-14 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                            <ProfileImage
                                                src={data.sekretariat.operator.photo}
                                                alt={data.sekretariat.operator.name}
                                            />
                                        </div>
                                        <div className="px-2 py-1.5 flex-1 text-center text-xs font-bold text-slate-800 flex flex-col items-center justify-center leading-tight">
                                            <span>{data.sekretariat.operator.name}</span>
                                            {data.sekretariat.operator.nip && (
                                                <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                    {data.sekretariat.operator.nip.startsWith('NIP') ? data.sekretariat.operator.nip : `NIP. ${data.sekretariat.operator.nip}`}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {/* SPACING PENYELARAS SEBELUM ROW 3: Tinggi 44px (Di mana Distributor Y: 512 lewat) */}
                        <div style={{ width: '1176px', height: '44px' }}></div>

                        {/* ============================================================== */}
                        {/* ROW 3: 4 KEPALA LINGKUNGAN & RUKUN TETANGGA (RT)               */}
                        {/* ============================================================== */}
                        <div style={{ width: '1176px' }} className="grid grid-cols-4 gap-6 items-start relative z-20">
                            {data.lingkungan.map((lingk) => (
                                <div key={lingk.id} className="flex flex-col items-center w-full">

                                    {/* Card Kepala Lingkungan */}
                                    <div
                                        id={`bagan-node-kaling-${lingk.id}`}
                                        className={`w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden flex group transition ${getNodeClass(lingk.kaling.name, lingk.title, `bagan-node-kaling-${lingk.id}`)}`}
                                    >
                                        <div className="w-16 h-18 bg-white border-r-2 border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                            <ProfileImage
                                                src={lingk.kaling.photo}
                                                alt={lingk.kaling.name}
                                            />
                                        </div>
                                        <div className="flex-1 flex flex-col min-h-0">
                                            <div className="bg-[#165B33] text-white text-center font-bold py-1 px-1 text-[10px] uppercase leading-tight shrink-0 flex items-center justify-center">
                                                {lingk.title}
                                            </div>
                                            <div className="flex-1 bg-white text-slate-900 font-bold text-center flex flex-col items-center justify-center p-1.5 text-xs leading-tight">
                                                <span>{lingk.kaling.name}</span>
                                                {lingk.kaling.nip && (
                                                    <span className="text-[9.5px] text-slate-500 font-medium mt-0.5">
                                                        {lingk.kaling.nip.startsWith('NIP') ? lingk.kaling.nip : `NIP. ${lingk.kaling.nip}`}
                                                    </span>
                                                )}
                                            </div>
                                        </div>
                                    </div>

                                    <ConnectorLine height={18} />

                                    {/* Daftar RT Lingkungan */}
                                    <div className="w-full bg-white rounded-lg border-2 border-[#165B33] shadow-sm overflow-hidden">
                                        <div className="divide-y divide-[#165B33]/40">
                                            {lingk.rts.map((rt) => {
                                                const rtClean = (rt.no || '').replace(/\s+/g, '-');
                                                const rtNodeId = `bagan-node-rt-${lingk.id}-${rtClean}`;
                                                return (
                                                    <div
                                                        key={rt.no}
                                                        id={rtNodeId}
                                                        className={`flex items-center group transition ${getNodeClass(rt.name, rt.no, rtNodeId, 'hover:bg-emerald-50/50')}`}
                                                    >
                                                        <div className="w-12 h-13 bg-white border-r border-[#165B33] flex-shrink-0 overflow-hidden relative">
                                                            <ProfileImage src={rt.photo} alt={`${rt.no} ${rt.name}`} />
                                                        </div>
                                                        <div className="px-2 py-1 flex-1 text-center flex flex-col items-center justify-center text-xs font-bold text-slate-800">
                                                            <div className="flex items-center space-x-1.5">
                                                                <span className="text-[10px] font-extrabold text-[#165B33] bg-emerald-100/70 px-1 py-0.5 rounded shrink-0">
                                                                    {rt.no}
                                                                </span>
                                                                <span className="truncate">{rt.name}</span>
                                                            </div>
                                                            {rt.nip && (
                                                                <span className="text-[9px] text-slate-500 font-medium mt-0.5">
                                                                    {rt.nip.startsWith('NIP') ? rt.nip : `NIP. ${rt.nip}`}
                                                                </span>
                                                            )}
                                                        </div>
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    </div>

                                </div>
                            ))}
                        </div>

                    </div>

                    {/* Footer Keterangan Resmi di dalam Bagan yang di-Export */}
                    <div className="mt-8 pt-4 border-t border-[#165B33]/20 flex items-center justify-between text-[11px] text-slate-500 font-medium">
                        <div className="flex items-center space-x-2">
                            <img src="/images/logo-barru.png" alt="Logo Barru" className="w-5 h-5 object-contain" />
                            <span>Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru</span>
                        </div>
                        <div className="text-[10px] text-slate-400">
                            Dokumen Resmi Bagan Struktur Organisasi & Tata Kerja (SOTK)
                        </div>
                    </div>

                </div>
            </div>
        </div>
    );
}
