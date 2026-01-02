<?php
require('assets/plugin/pdf/fpdf.php');
include('../server/api.php');

class PDF extends FPDF
{
    
    function BasicTable()
    {
        $data = getBille($_REQUEST['customer_id']);

        $sum = 0;
        if ($row = mysqli_fetch_assoc($data)) {
            $sum++;
            $this->Ln();
            $this->Cell(70, 6, 'Courier Reference : #' . htmlspecialchars($row['request_id']));
            $this->Ln();
            $this->Cell(70, 6, 'Name : ' . htmlspecialchars($row['name']));
            $this->Ln();
            $this->Cell(70, 6, 'Email : ' . htmlspecialchars($row['email']));
            $this->Ln();
            $this->Cell(70, 6, 'Phone Number : ' . htmlspecialchars($row['phone']));
            $this->Ln();
            $this->Cell(70, 6, 'Courier Date : ' . htmlspecialchars($row['date_updated']));
            $this->Ln();
            $this->Ln();
            $this->Cell(70, 6, 'Weight : ' . htmlspecialchars($row['weight']).' Kg');
            $this->Ln();
            $this->Cell(70, 6, 'Receiver Address : '. htmlspecialchars($row['red_address']));
            $this->Ln();
            $this->Cell(70, 6, 'Receiver Phone: ' . htmlspecialchars($row['res_phone']));
            $this->Ln();
            $this->Ln();
            $this->Cell(60, 10, 'Total Fee : ' . htmlspecialchars($row['total_fee']) .'.00'.' BDT');

            
        }

    }

}

$pdf = new PDF();

$pdf->SetFont('Arial', '', 14);
$pdf->AddPage();
$pdf->Cell(80);
$pdf->Cell(30,10,'Express Carrier',2,0,'C');
$pdf->Ln();
$pdf->Cell(80);
$pdf->Cell(30,10,'Your Receipt',2,0,'C');
$pdf->Ln();
$pdf->Cell(80);
$pdf->Cell(30,10, date("Y-M-d-D"),2,0,'C');
$pdf->Ln();
$pdf->BasicTable();
$pdf->Output();
?>
