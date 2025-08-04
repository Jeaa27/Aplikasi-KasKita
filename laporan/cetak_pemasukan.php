<?php
require_once('../koneksi.php');
require_once('../fpdf.php');

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 12, 'Laporan Pemasukan KasKita', 0, 1, 'C');
$pdf->Ln(2);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, 'Tanggal Cetak: ' . date('d/m/Y'), 0, 1, 'R');
$pdf->Ln(2);

// Table header
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(220, 220, 220);
$pdf->Cell(40, 10, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(90, 10, 'Nama', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Nominal', 1, 1, 'C', true);

// Table data
$pdf->SetFont('Arial', '', 12);
$query = mysqli_query($koneksi, "SELECT iuran.tanggal, siswa.nama, iuran.nominal FROM iuran JOIN siswa ON iuran.nis = siswa.nis ORDER BY iuran.tanggal DESC");
while ($row = mysqli_fetch_assoc($query)) {
    $pdf->Cell(40, 9, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C');
    $pdf->Cell(90, 9, $row['nama'], 1, 0, 'L');
    $pdf->Cell(50, 9, 'Rp ' . number_format($row['nominal'], 0, ',', '.'), 1, 1, 'R');
}
$pdf->Output('I', 'laporan_pemasukan.pdf'); 