<?php
require('fpdf/fpdf.php');
include('server/connection.php');

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];


    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order_details = $stmt->get_result();

  
    $stmt2 = $conn->prepare("SELECT order_cost, order_date, user_id FROM orders WHERE order_id = ?");
    $stmt2->bind_param('i', $order_id);
    $stmt2->execute();
    $order_info = $stmt2->get_result()->fetch_assoc();


    $user_id = $order_info['user_id'];
    $stmt3 = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt3->bind_param('i', $user_id);
    $stmt3->execute();
    $customer_info = $stmt3->get_result()->fetch_assoc();


    $store_name = "Sneaker Hub";
    $store_address = "45 Fashion Street, New York - 3652";
    $store_contact = "Phone: +1 321 726 773 | Email: info@sneaker_hub.com";

    
    $pdf = new FPDF();
    $pdf->AddPage();

  
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, $store_name, 0, 1, 'C');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(190, 8, $store_address, 0, 1, 'C');
    $pdf->Cell(190, 8, $store_contact, 0, 1, 'C');
    $pdf->Ln(10); 

   
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, 'INVOICE', 0, 1, 'C');
    $pdf->Ln(10);


    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 10, 'Invoice Number: P97S-' . $order_id, 0, 1);
    $pdf->Cell(100, 10, 'Order Date: ' . $order_info['order_date'], 0, 1);
    $pdf->Cell(100, 10, 'Total Amount: $' . $order_info['order_cost'], 0, 1);
    $pdf->Ln(5); 

   
    $pdf->Cell(100, 10, 'Customer Name: ' . $customer_info['user_name'], 0, 1);
    $pdf->Cell(100, 10, 'Customer Email: ' . $customer_info['user_email'], 0, 1);
    $pdf->Ln(10); 


    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(100, 10, 'Product', 1);
    $pdf->Cell(40, 10, 'Price', 1);
    $pdf->Cell(30, 10, 'Quantity', 1);
    $pdf->Cell(20, 10, 'Total', 1); 
    $pdf->Ln();

  
    $pdf->SetFont('Arial', '', 12);
    foreach ($order_details as $row) {
        $pdf->Cell(100, 10, $row['product_name'], 1);
        $pdf->Cell(40, 10, '$' . $row['product_price'], 1);
        $pdf->Cell(30, 10, $row['product_quantity'], 1);
        $pdf->Cell(20, 10, '$' . ($row['product_price'] * $row['product_quantity']), 1); 
        $pdf->Ln();
    }

   
    $pdf->Ln(10); 
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(140, 10, 'Subtotal', 0, 0, 'R');
    $pdf->Cell(50, 10, '$' . $order_info['order_cost'], 0, 1, 'R');


    $tax = $order_info['order_cost'] * 0.03;
    $pdf->Cell(140, 10, 'Tax (3%)', 0, 0, 'R');
    $pdf->Cell(50, 10, '$' . number_format($tax, 2), 0, 1, 'R');


    $pdf->Cell(190, 0, '', 'T', 1, 'R');
    
  
    $grand_total = $order_info['order_cost'] + $tax;
    $pdf->Cell(140, 10, 'Grand Total', 0, 0, 'R');
    $pdf->Cell(50, 10, '$' . number_format($grand_total, 2), 0, 1, 'R');

   
    $pdf->Ln(20);
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(190, 10, 'Thank you for shopping with ' . $store_name . '!', 0, 1, 'C');
  
    $pdf->Output();
} else {
    echo "Invalid order ID.";
}
?>