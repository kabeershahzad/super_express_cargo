<?php
include('config.php');
if (!isset($_SESSION['userid'])) {
    header('location: login.php');
    exit();
}
$userid = $_SESSION['userid'];
$query = "SELECT city, office FROM users WHERE userid = '$userid'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$userCity = $row['city'];
$userOffice = $row['office'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dispatch | Super Express</title>
    <link rel="icon" href="./images/super-express-cargo.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
    <link href="./DataTables/datatables.min.css" rel="stylesheet">

    <style>
        body {
            padding-top: 60px;
        }

        tr {
            cursor: pointer;
            font-size: 16px;
        }

        #myTable tbody tr {
            height: 70px;
        }

        #myTable tbody td {
            vertical-align: middle;
            white-space: nowrap;
        }

        /* View Modal Custom Styles */
        /* View Modal Custom Styles */
        .modal-content {
            background-color: rgb(159, 174, 189);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            padding: 30px;
        }

        .modal-title {
            font-size: 1.75rem;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 0;
        }

        .modal-header .btn-close {
            background-color: transparent;
            border: none;
        }

        #shipmentDetails input {
            font-size: 16px;
            padding: 10px;
            background-color: #f0f2f5;
            border: 1px solid #dcdfe1;
            border-radius: 8px;
            width: 100%;
        }

        #shipmentDetails input:disabled {
            background-color: #e9ecef;
            color: #495057;
            cursor: not-allowed;
            border-color: #ced4da;
        }

        #shipmentDetails label {
            font-weight: bold;
        }

        .text-end button {
            font-size: 16px;
            padding: 12px 25px;
            border-radius: 50px;
            transition: background-color 0.3s ease;
            margin-left: 10px;
        }

        .text-end button:hover {
            opacity: 0.85;
        }

        .text-end button:focus {
            outline: none;
        }

        /* Button Hover Effects */


        /* Responsive Padding and Margin */
        .modal-dialog {
            max-width: 800px;
        }

        #shipmentDetails .row {
            margin-bottom: 15px;
        }

        /* Modern Look - Border and Hover Effects for Inputs */
        #shipmentDetails .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        #shipmentDetails .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        /* General Spacing and Alignment */
        .modal-footer {
            padding-top: 15px;
        }



        /* Edit Modal Custom Styles */
        #editForm label {
            font-weight: bold;
        }

        #editForm input,
        #editForm select {
            border-radius: 8px;
            padding: 10px;
        }

        #editForm .form-control {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        #editForm button {
            padding: 10px 20px;
            border-radius: 20px;
        }

        #editForm button.btn-success {
            background-color: #28a745;
            border: none;
        }



        /* Button Styles */
        button {
            font-size: 16px;
            padding: 12px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            opacity: 0.9;
        }

        button:focus {
            outline: none;
        }

        /* Spacing and Alignment */
        .modal-footer {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .text-center {
            text-align: center;
        }

        /* Custom Button Hover */


        #shipmentDetails input[disabled] {
            background-color: #f8f9fa;
            color: #495057;
            border: 1px solid #dee2e6;
        }

        .modal-body .row>div {
            padding: 8px 12px;
            background-color: #f9f9f9;
            border-radius: 6px;
        }

        .modal-body strong {
            color: #555;
        }

        @media (max-width: 768px) {
            .modal-footer {
                flex-direction: column !important;
                /* force vertical stacking */
                align-items: stretch;
                /* stretch buttons full width */
                gap: 8px;
                /* space between buttons */
            }

            .modal-footer button {
                width: 100%;
                /* make each button full width */
            }
        }
    </style>
</head>

<body>

    <div class="container mt-3">
        <h2 class="text-center fw-bold">DISPATCH</h2>

        <button class="btn btn-success mt-3" id="export-btn">Export to Excel</button>
        <div class="table-responsive mt-3" id="shipment-container">
            <table class="table table-striped table-hover" id="myTable">
                <thead>
                    <tr class="text-center">
                        <th>Id</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Receipt#</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Shipper</th>
                        <th>Shipper Contact</th>
                        <th>Consignee</th>
                        <th>Consignee Contact</th>
                        <th>Weight</th>
                        <th>Pieces</th>
                        <th>Mode of Payment</th>
                        <th>Rate</th>
                        <th>Local Charges</th>
                        <th>Packing</th>
                        <th>Total</th>
                        <th>Office</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables will auto-fill this -->
                </tbody>
            </table>
        </div>
    </div>


    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-4 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center fw-bold">Shipment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div id="shipmentDetails" class="mt-3">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="viewDate" class="form-label text-muted">Shipment Date</label>
                            <input type="text" class="form-control" id="viewDate" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewOrigin" class="form-label text-muted">Origin</label>
                            <input type="text" class="form-control" id="viewOrigin" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewDestination" class="form-label text-muted">Destination</label>
                            <input type="text" class="form-control" id="viewDestination" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewShipper" class="form-label text-muted">Shipper Name</label>
                            <input type="text" class="form-control" id="viewShipper" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewConsignee" class="form-label text-muted">Consignee Name</label>
                            <input type="text" class="form-control" id="viewConsignee" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewStatus" class="form-label text-muted">Status</label>
                            <input type="text" class="form-control" id="viewStatus" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="viewPayment" class="form-label text-muted">Mode of Payment</label>
                            <input type="text" class="form-control" id="viewPayment" disabled>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-4 justify-content-end">
                    <button class="btn btn-primary px-4 py-2" id="editBtn">Edit</button>
                    <button class="btn btn-danger px-4 py-2" id="modalDeleteBtn">Delete</button>
                    <button class="btn btn-success px-4 py-2" id="printBtn">Print Receipt</button>
                </div>
            </div>
        </div>
    </div>




    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title w-100 text-center fw-bold">Shipment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm">
                    <input type="hidden" name="shipment_id" id="editId">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="editreceipt_no" class="form-label">Receipt No</label>
                            <input type="text" name="receipt_no" class="form-control" id="editreceipt_no" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="editDate" class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" id="editDate" required>
                        </div>

                        <div class="col-md-6">
                            <label for="editDestination" class="form-label">Destination</label>
                            <select name="destination" class="form-control" id="editDestination" required>
                                <?php
                                include('config.php');

                                // Assume $userCity is defined and holds the logged-in user's city
                                // For example, if using session, it could be something like:
                                // $userCity = $_SESSION['user_city'];
                                
                                $query = "SELECT DISTINCT city FROM users ORDER BY city ASC";
                                $result = mysqli_query($con, $query);

                                if ($result) {
                                    echo '<option value="">Select destination</option>';
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $city = htmlspecialchars($row['city']);

                                        // Skip user's own city
                                        if ($city != $userCity) {
                                            echo "<option value='$city'>$city</option>";
                                        }
                                    }
                                } else {
                                    echo '<option value="">No cities available</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <script>
                            $('#editDestination').on('change', function () {  // <-- corrected this
                                var selectedCity = $(this).val();
                                var receiptNo = $('#editreceipt_no').val();

                                var lastDashIndex = receiptNo.lastIndexOf('-');
                                if (lastDashIndex !== -1) {
                                    var newReceiptNo = receiptNo.substring(0, lastDashIndex + 1) + selectedCity;
                                    $('#editreceipt_no').val(newReceiptNo);
                                }
                            });
                        </script>

                        <div class="col-md-6">
                            <label for="editShipper" class="form-label">Shipper Name</label>
                            <input type="text" name="shipper_name" class="form-control" id="editShipper" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editShipperContact" class="form-label">Shipper Contact</label>
                            <input type="text" name="shipper_contact" class="form-control" id="editShipperContact"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="editConsignee" class="form-label">Consignee Name</label>
                            <input type="text" name="consignee_name" class="form-control" id="editConsignee" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editConsigneeContact" class="form-label">Consignee Contact</label>
                            <input type="text" name="consignee_contact" class="form-control" id="editConsigneeContact"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="editStatus" class="form-label">Status</label>
                            <select name="status" class="form-control" id="editStatus">
                                <option value="DISPATCHED">DISPATCHED</option>
                                <option value="DELIVERED">DELIVERED</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editPayment" class="form-label">Mode of Payment</label>
                            <select name="mode_of_payment" class="form-control" id="editPayment" required>
                                <option value="COD">COD</option>
                                <option value="PAID">PAID</option>
                                <option value="A/C">A/C</option>
                                <option value="FOC">FOC</option>
                            </select>
                        </div>

                        <!-- New fields -->

                        <div class="col-md-6">
                            <label for="editWeight" class="form-label">Weight (kg)</label>
                            <input type="number" name="weight" class="form-control" id="editWeight" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPcs" class="form-label">Pieces</label>
                            <input type="number" name="pieces" class="form-control" id="editPcs" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editRate" class="form-label">Rate</label>
                            <input type="number" name="rate" class="form-control" id="editRate" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPacking" class="form-label">Packing</label>
                            <input type="number" name="packing" class="form-control" id="editPacking" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editLocal" class="form-label">Local</label>
                            <input type="number" name="local_charges" class="form-control" id="editLocal" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editAmount" class="form-label">Amount</label>
                            <input type="number" name="amount" class="form-control" id="editAmount" required>
                        </div>


                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="./DataTables/datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

    <script>

        $(document).ready(function () {
            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function toInputDate(dmyDate) {
                if (!dmyDate || typeof dmyDate !== 'string') return '';
                const parts = dmyDate.split('-');
                if (parts.length !== 3) return '';
                return `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
            }

            // Initialize DataTable and store instance in 'table' variable
            const table = $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "shipment_server.php",
                    type: "POST",
                    data: {
                        userid: <?php echo json_encode($userid); ?>
                    }
                },
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [[0, 'desc']],
                rowCallback: function (row, data, index) {
                    const status = (data[5] || '').toString().trim().toUpperCase();
                    const statusCell = $('td', row).eq(5); // Get the status column cell
                    const dateCell = $('td', row).eq(4); // Get the status column cell

                    dateCell.addClass('fw-bold');
                    statusCell.removeClass('bg-warning bg-success text-black text-white fw-bold');

                    // Then apply the correct Bootstrap class based on status
                    if (status === 'DISPATCHED') {
                        statusCell.addClass('bg-warning text-black fw-bold');  // Yellow background
                    } else if (status === 'DELIVERED') {
                        statusCell.addClass('bg-success text-white fw-bold');  // Green background
                    }
                }
            });



            const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            let selectedShipment = null;

            // Handle row click for showing shipment details in viewModal
            $('#myTable tbody').on('click', 'tr', function (e) {
                // Prevent action if clicked element is delete button (assumed class 'delete-btn')
                if ($(e.target).hasClass('delete-btn')) return;

                // Fetch data from DataTable row or from data attribute if exists
                let data = table.row(this).data();
                if (!data) return; // no data in row

                // Assume serverSide ajax returns array of columns in this order:
                // 0: receipt_no, 1: date, 2: origin, 3: destination, 4: shipper, 5: consignee, 6: status, 7: payment
                // But you also use some more detailed info stored in dataset.shipment attribute (JSON string)
                // So prefer to get from data attribute if present, else fallback to row data

                if (this.dataset.shipment) {
                    selectedShipment = JSON.parse(this.dataset.shipment);
                } else {
                    selectedShipment = {
                        shipment_id: data[0],
                        origin: data[1],
                        destination: data[2],
                        receipt_no: data[3],
                        date: data[4],
                        status: data[5],               // <-- Assuming status is at index 5
                        shipper_name: data[6],
                        shipper_contact: data[7],
                        consignee_name: data[8],
                        consignee_contact: data[9],
                        weight: data[10],              // <-- add proper indexes for weight, pieces, rate, packing, local_charges, mode_of_payment
                        pieces: data[11],
                        rate: data[13],
                        packing: data[15],
                        local_charges: data[14],
                        mode_of_payment: data[12],
                        total_amount: data[16],
                        address: data[18],


                        // Add other properties if needed (e.g. shipper_contact, consignee_contact, address, etc.)
                    };
                }

                // Build the HTML for modal details (you may adjust fields as per your actual data)
                let html = `
    <div class="row g-4">
        <div class="col-md-6">
            <div><span class="text-muted">Date:</span><br><strong>${escapeHtml(selectedShipment.date)}</strong></div>
        </div>
        <div class="col-md-6">
            <div><span class="text-muted">CN Number:</span><br><strong>${escapeHtml(selectedShipment.receipt_no)}</strong></div>
        </div>

        <div class="col-md-6">
            <div><span class="text-muted">Origin:</span><br><strong>${escapeHtml(selectedShipment.origin)}</strong></div>
        </div>
        <div class="col-md-6">
            <div><span class="text-muted">Destination:</span><br><strong>${escapeHtml(selectedShipment.destination)}</strong></div>
        </div>

        <div class="col-md-6">
            <div><span class="text-muted">Shipper Name:</span><br><strong>${escapeHtml(selectedShipment.shipper_name)}</strong></div>
        </div>
        <div class="col-md-6">
            <div><span class="text-muted">Shipper Contact:</span><br><strong>${escapeHtml(selectedShipment.shipper_contact)}</strong></div>
        </div>

        <div class="col-md-6">
            <div><span class="text-muted">Consignee Name:</span><br><strong>${escapeHtml(selectedShipment.consignee_name)}</strong></div>
        </div>
        <div class="col-md-6">
            <div><span class="text-muted">Consignee Contact:</span><br><strong>${escapeHtml(selectedShipment.consignee_contact)}</strong></div>
        </div>

        <div class="col-12">
            <div><span class="text-muted">Address:</span><br><strong>${escapeHtml(selectedShipment.address)}</strong></div>
        </div>

        <div class="col-md-6">
            <div><span class="text-muted">Total Amount:</span><br><strong>${escapeHtml(selectedShipment.total_amount)}</strong></div>
        </div>
    </div>
`;

                $('#shipmentDetails').html(html);

                // Store shipment_id in delete button dataset for deletion
                $('#modalDeleteBtn').data('id', selectedShipment.shipment_id);

                // Show view modal
                viewModal.show();
            });

            // Delete shipment on delete button click
            $('#modalDeleteBtn').click(function () {
                const shipment_id = $(this).data('id');
                if (!shipment_id) {
                    alert("Shipment ID not found!");
                    return;
                }

                if (confirm("Are you sure you want to delete this shipment?")) {
                    fetch("delete_shipment.php?shipment_id=" + encodeURIComponent(shipment_id))
                        .then(res => res.text())
                        .then(response => {
                            alert(response);
                            table.ajax.reload(null, false);
                            viewModal.hide();
                        })
                        .catch(() => alert('Error deleting shipment.'));
                }
            });

            // Rate calculation function
            function calculateAmount() {
                const weight = parseFloat($('#editWeight').val()) || 0;
                const rate = parseFloat($('#editRate').val()) || 0;
                const local = parseFloat($('#editLocal').val()) || 0;
                const packing = parseFloat($('#editPacking').val()) || 0;

                const total = (weight * rate) + local + packing;
                $('#editAmount').val(total);
            }

            $('#editWeight, #editRate, #editLocal, #editPacking').on('input', calculateAmount);

            // Edit button click to open edit modal and populate fields
            $('#editBtn').click(function () {
                if (!selectedShipment) {
                    alert("No shipment selected for editing.");
                    return;
                }

                $('#editDate').val(toInputDate(selectedShipment.date));
                $('#editDestination').val(selectedShipment.destination || '');
                $('#editreceipt_no').val(selectedShipment.receipt_no || '');
                $('#editId').val(selectedShipment.shipment_id || '');
                $('#editShipper').val(selectedShipment.shipper_name || '');
                $('#editShipperContact').val(selectedShipment.shipper_contact || '');
                $('#editConsignee').val(selectedShipment.consignee_name || '');
                $('#editConsigneeContact').val(selectedShipment.consignee_contact || '');
                $('#editStatus').val(selectedShipment.status || '');
                $('#editPayment').val(selectedShipment.mode_of_payment || '');
                $('#editWeight').val(selectedShipment.weight);
                $('#editPcs').val(selectedShipment.pieces);
                $('#editRate').val(selectedShipment.rate);
                $('#editPacking').val(selectedShipment.packing);
                $('#editLocal').val(selectedShipment.local_charges);
                $('#editAmount').val(selectedShipment.total_amount);
                editModal.show();
            });

            // Edit form submission
            $('#editForm').submit(function (e) {
                e.preventDefault();

                const formData = $(this).serialize();

                $.ajax({
                    url: 'update_shipment.php',
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.trim() === 'success') {
                            editModal.hide();
                            table.ajax.reload(null, false);
                        } else {
                            alert('Error updating shipment details: ' + response);
                        }
                    },
                    error: function () {
                        alert('Error while editing shipment details.');
                    }
                });
            });

            function openReceiptPrint(receiptNo) {
                if (!receiptNo) {
                    alert("No shipment selected for printing.");
                    return;
                }
                const printWindow = window.open(
                    "about:blank",
                    "print_window_" + Date.now(),
                    "width=880,height=608,left=100,top=60,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,status=no"
                );
                if (!printWindow) {
                    alert("Popup window blocked. Please allow popups for this site.");
                    return;
                }

                fetch("save_pdf.php?action=existing&receipt_no=" + encodeURIComponent(receiptNo))
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success && data.exists && data.url) {
                            printWindow.location.href = data.url;
                        } else {
                            printWindow.location.href = "print_invoice.php?id=" + encodeURIComponent(receiptNo);
                        }
                    })
                    .catch(() => {
                        printWindow.location.href = "print_invoice.php?id=" + encodeURIComponent(receiptNo);
                    });
            }

            // Print invoice button
            $('#printBtn').click(() => {
                viewModal.hide();
                if (selectedShipment && selectedShipment.receipt_no) {
                    openReceiptPrint(selectedShipment.receipt_no);
                } else {
                    alert("No shipment selected for printing.");
                }
            });

            // Export to Excel button
            $('#export-btn').click(() => {
                const rows = Array.from(document.querySelectorAll("#myTable tbody tr"))
                    .map(row => Array.from(row.querySelectorAll("td"))
                        .map(cell => {
                            const cellText = cell.innerText.trim();
                            return isNaN(cellText) ? cellText : Number(cellText);
                        }));

                // Add header row, adjust headers to your actual columns
                rows.unshift(["ID", "Origin", "Destination", "Receipt No.", "Date", "Status", "Shipper", "Contact", "Consignee", "Contact", "Weight", "Pcs", "Mode", "Rate", "Local", "Packing", "Total", "Office", "Address"]);

                const ws = XLSX.utils.aoa_to_sheet(rows);

                // Adjust column widths dynamically based on max cell length
                ws['!cols'] = rows[0].map((_, i) => ({
                    wch: Math.max(...rows.map(row => (row[i] || '').toString().length))
                }));

                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, "Shipments");

                const wbout = XLSX.write(wb, { bookType: "xlsx", type: "array" });

                saveAs(new Blob([wbout], { type: "application/octet-stream" }), "Super Dispatch.xlsx");
            });

            $('#refresh-btn').click(() => {
                table.ajax.reload(null, false);
            });

        });

    </script>


</body>

</html>
