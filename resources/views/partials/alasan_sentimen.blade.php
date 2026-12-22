@php
    // Membersihkan karakter HTML pada judul berita
    $judulBersih = html_entity_decode(
        $berita->title,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $judulBersih = html_entity_decode(
        $judulBersih,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    $judulBersih = str_ireplace(
        ['amp;nbsp;', '&nbsp;', 'nbsp;'],
        ' ',
        $judulBersih
    );

    $judulBersih = trim(strip_tags($judulBersih));
    $judul = strtolower($judulBersih);

    // Mengambil hasil klasifikasi AI
    $sentimen = $berita->sentiments->first();

    $label = $sentimen
        ? $sentimen->sentiment_label
        : null;

    // Mengambil confidence dalam bentuk persentase
    $confidence = $sentimen && $sentimen->confidence_score !== null
        ? round($sentimen->confidence_score * 100)
        : null;

    // Indikator berita positif
    $aturanPositif = [
        'catat laba' => 'Pencatatan laba perusahaan menunjukkan hasil kinerja keuangan yang positif.',
        'penghargaan' => 'Penghargaan yang diraih perusahaan menunjukkan adanya pencapaian positif.',
        'laba bri' => 'Kenaikan laba BRI menunjukkan peningkatan kinerja keuangan perusahaan.',
        'cetak laba' => 'Pencapaian laba perusahaan menunjukkan hasil kinerja keuangan yang positif.',
        'raih laba' => 'Perolehan laba perusahaan menunjukkan hasil usaha yang positif.',
        'perluas akses pasar' => 'Perluasan akses pasar menunjukkan adanya peluang pengembangan usaha.',
        'laba bersih naik' => 'Kenaikan laba bersih menunjukkan peningkatan kinerja keuangan perusahaan.',
        'kenaikan laba' => 'Peningkatan laba menunjukkan perkembangan positif pada kinerja perusahaan.',
        'rekor' => 'Pencapaian rekor dalam berita menunjukkan perkembangan yang mengarah pada hasil positif.',
        'laba meningkat' => 'Peningkatan laba menunjukkan perbaikan kinerja keuangan perusahaan.',
        'laba naik' => 'Kenaikan laba menunjukkan perkembangan positif pada kinerja keuangan perusahaan.',
        'menguat' => 'Penguatan saham menunjukkan pergerakan harga yang positif.',
        'tumbuh' => 'Pertumbuhan yang disebutkan dalam berita menunjukkan perkembangan positif.',
        'perluas akses' => 'Perluasan akses pasar menunjukkan peluang pengembangan usaha.',
        'perluasan' => 'Perluasan usaha menunjukkan adanya peluang pengembangan bisnis.',
        'dividen' => 'Pembagian dividen dapat menjadi indikator positif bagi pemegang saham.',
        'sukses' => 'Keberhasilan yang disebutkan dalam berita menunjukkan pencapaian positif.'
    ];

    // Indikator berita negatif
    $aturanNegatif = [
        'laba bersih turun' => 'Penurunan laba bersih menunjukkan tekanan terhadap kinerja keuangan perusahaan.',
        'laba turun' => 'Penurunan laba menunjukkan tekanan terhadap kinerja keuangan perusahaan.',
        'penurunan laba' => 'Penurunan laba menunjukkan adanya penurunan hasil usaha perusahaan.',
        'catat rugi' => 'Kerugian yang dicatat perusahaan menunjukkan kondisi keuangan yang kurang baik.',
        'cetak rugi' => 'Kerugian yang dialami perusahaan menunjukkan tekanan terhadap kinerja keuangan.',
        'rugi' => 'Kerugian yang disebutkan dalam berita menunjukkan kondisi keuangan yang kurang baik.',
        'anjlok' => 'Penurunan yang tajam menunjukkan kondisi pasar yang negatif.',
        'melemah' => 'Pelemahan saham menunjukkan pergerakan harga yang negatif.',
        'merosot' => 'Penurunan yang disebutkan dalam berita menunjukkan indikasi negatif.',
        'defisit' => 'Defisit menunjukkan adanya tekanan terhadap kondisi keuangan.',
        'penurunan' => 'Penurunan yang disebutkan dalam berita menunjukkan indikasi negatif.'
    ];

    $alasan = '';
    $indikatorDitemukan = false;

    if (!$sentimen) {
        $alasan = 'Berita ini belum dianalisis oleh AI.';
    } elseif ($label === 'positive') {

        foreach ($aturanPositif as $kata => $penjelasan) {
            if (str_contains($judul, $kata)) {
                $alasan = $penjelasan;
                $indikatorDitemukan = true;
                break;
            }
        }

        if (!$indikatorDitemukan) {
            $alasan = 'AI mengklasifikasikan berita ini sebagai positif, tetapi belum ditemukan indikator positif yang spesifik pada judul berita.';
        }

    } elseif ($label === 'negative') {

        foreach ($aturanNegatif as $kata => $penjelasan) {
            if (str_contains($judul, $kata)) {
                $alasan = $penjelasan;
                $indikatorDitemukan = true;
                break;
            }
        }

        if (!$indikatorDitemukan) {
            $alasan = 'AI mengklasifikasikan berita ini sebagai negatif, tetapi belum ditemukan indikator negatif yang spesifik pada judul berita.';
        }

    } elseif ($label === 'neutral') {

        $alasan = 'Berita ini tidak menunjukkan indikator positif atau negatif yang cukup kuat berdasarkan kata-kata pada judul. AI mengklasifikasikannya sebagai netral.';

    } else {

        $alasan = 'Hasil klasifikasi sentimen belum tersedia.';
    }
@endphp

<div style="margin-top: 10px;
            padding: 10px;
            border-left: 3px solid #6366f1;
            background: rgba(99, 102, 241, 0.08);
            border-radius: 5px;">

    <strong style="font-size: 0.75rem;">
        Alasan Sentimen:
    </strong>

    <p style="font-size: 0.75rem;
              color: var(--text-muted);
              margin: 5px 0 0;">
        {{ $alasan }}
    </p>

    @if($sentimen && $confidence !== null && $confidence < 60)
        <p style="font-size: 0.7rem;
                          color: #eab308;
                          margin: 7px 0 0;">
            Perhatian: Tingkat keyakinan AI relatif rendah ({{ $confidence }}%).
            Hasil prediksi perlu diperhatikan kembali.
        </p>
    @endif

    @if($sentimen)
        <small style="font-size: 0.65rem;
                              color: var(--text-muted);">
            Penjelasan pendukung berdasarkan indikator kata pada judul berita.
        </small>
    @endif
</div>