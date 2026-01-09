<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';
use FPDF;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;


class Ticket{
    private PDO $conn;
    public function __construct(){
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    public function generatePDF(int $billetId): string{
        $sql = "SELECT b.*,m.equipe_d, m.equipe_e, m.date_match, m.lieu,c.nom AS categorie, c.prix FROM billets b
                JOIN matchs m ON b.match_id = m.id
                JOIN categories c ON b.categorie_id = c.id
                WHERE b.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $billetId]);
        $billet = $stmt->fetch();

        if (!$billet) {
            throw new Exception('Billet introuvable');
        }

        // recupération de QRcode
        $qrData = "BILLET#{$billetId}|MATCH#{$billet['match_id']}|PLACE#{$billet['numero_place']}";
        $qrPath = __DIR__ . "/../uploads/qr_$billetId.png";

        $options = new QROptions([
            'scale' => 5,
        ]);
        (new QRCode($options))->render($qrData, $qrPath);

        // recupération de pdf
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Billet Match', 0, 1, 'C');

        $pdf->Ln(5);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 8, "Match : {$billet['equipe_d']} vs {$billet['equipe_e']}", 0, 1);
        $pdf->Cell(0, 8, "Date : " . date('d/m/Y H:i', strtotime($billet['date_match'])), 0, 1);
        $pdf->Cell(0, 8, "Lieu : {$billet['lieu']}", 0, 1);
        $pdf->Cell(0, 8, "Categorie : {$billet['categorie']}", 0, 1);
        $pdf->Cell(0, 8, "Prix : {$billet['prix']} MAD", 0, 1);
        $pdf->Cell(0, 8, "Place : {$billet['numero_place']}", 0, 1);

        $pdf->Ln(5);
        $pdf->Image($qrPath, 10, $pdf->GetY(), 50);

        $pdfPath = __DIR__ . "/../uploads/ticket_$billetId.pdf";
        $pdf->Output('F', $pdfPath);

        return $pdfPath;
    }
}
