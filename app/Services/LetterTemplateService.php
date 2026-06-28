<?php

namespace App\Services;

class LetterTemplateService
{
    public static function defaultTemplate(string $letterNumber = '{nomor_surat}'): string
    {
        return <<<HTML
<div style="font-family: 'Times New Roman', Times, serif; font-size: 14px;">
<table style="width: 100%; border: none;">
<tr>
<td style="width: 80px; vertical-align: top;">
<img src="/images/logo-sekolah.png" alt="Logo" style="width: 70px; height: auto;">
</td>
<td style="text-align: center; line-height: 1.4;">
<strong>PEMERINTAH KOTA TANGERANG</strong><br>
<strong>DINAS PENDIDIKAN</strong><br>
<strong>UPT SATUAN PENDIDIKAN SD NEGERI PERIUK 1</strong><br>
<strong>KECAMATAN PERIUK</strong><br>
Jl. Moch. Toha KM.4,5 Kel. Periuk Kec. Periuk – Kode Pos 15131 e-Mail: sdnperiuksatu@gmail.com<br>
NSS: 101022304008 &nbsp; NPSN: 20606646 &nbsp; Akreditasi: "A"<br>
<strong>TANGERANG</strong>
</td>
</tr>
</table>
<hr style="border: 2px solid #000; margin: 10px 0;">
<p style="text-align: center;"><strong><u>SURAT KETERANGAN SEKOLAH</u></strong></p>
<p style="text-align: center;">No. : {$letterNumber}</p>
<p>Yang bertanda tangan di bawah ini Kepala Sekolah Dasar Negeri Periuk 1 Kecamatan Periuk Kota Tangerang Prov. Banten dengan ini menerangkan bahwa:</p>
<table style="width: 100%; margin: 20px 0;">
<tr><td style="width: 180px;">Nama</td><td>: </td></tr>
<tr><td>NISN</td><td>: </td></tr>
<tr><td>Tempat, Tgl Lahir</td><td>: </td></tr>
<tr><td>Jenis Kelamin</td><td>: </td></tr>
<tr><td>Nama Orang Tua</td><td>: </td></tr>
<tr><td>Kelas</td><td>: </td></tr>
</table>
<p>Adalah benar-benar siswa/i di SD Negeri Periuk 1.</p>
<p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
<br><br>
<table style="width: 100%;">
<tr>
<td style="width: 50%;"></td>
<td style="text-align: center;">
Tangerang, {tanggal_surat}<br>
Kepala Sekolah,<br>
{tanda_tangan}
<strong><u>Nama Kepala Sekolah</u></strong><br>
NIP. -
</td>
</tr>
</table>
</div>
HTML;
    }

    public static function applyPlaceholders(string $html, array $data): string
    {
        $replacements = [
            '{nomor_surat}' => $data['letter_number'] ?? '',
            '{tanggal_surat}' => $data['letter_date_formatted'] ?? '',
            '{tanda_tangan}' => $data['signature_block'] ?? SignatureService::placeholder(),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $html);
    }
}
