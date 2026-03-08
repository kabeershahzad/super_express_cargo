<?php
include('config.php');
if (!isset($_SESSION['userid'])) {
    header('location: login.php');
    exit();
}
$userid = $_SESSION['userid'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Delivery | Super Express</title>
    <link rel="icon" href="./images/super-express-cargo.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .modal-content {
            background-color: rgb(159, 174, 189);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            padding: 20px;
            /* Increased padding for content breathing space */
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

        /* Button container (for Save, Edit, etc.) */
        .text-end {
            display: flex;
            flex-wrap: wrap;
            /* Allow wrapping if space is limited */
            justify-content: flex-end;
            gap: 10px;
            margin-top: 15px;
        }

        .text-end button {
            font-size: 16px;
            padding: 12px 25px;
            border-radius: 50px;
            transition: background-color 0.3s ease;
            flex-shrink: 0;
            /* Prevent squishing */
        }

        .text-end button:hover {
            opacity: 0.85;
        }

        .text-end button:focus {
            outline: none;
        }

        /* Responsive Modal Size */
        .modal-dialog {

            width: 100%;
        }

        #shipmentDetails .row {
            margin-bottom: 15px;
        }

        #shipmentDetails .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        #shipmentDetails .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        /* Modal Footer Padding Fix */
        .modal-footer {
            padding-top: 10px;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Ensure modal stays within viewport */
        .modal-dialog {
            max-width: 100%;
            margin: 1.75rem auto;
        }

        /* Responsive fix for very small screens */
        @media (max-width: 576px) {
            .modal-dialog {
                margin: 1rem;
            }

            .modal-content {
                padding: 15px;
            }

            .modal-title {
                font-size: 1.5rem;
            }

            .modal-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .modal-footer button {
                width: 100%;
            }
        }




        /* Edit Modal Custom Styles */
    </style>
</head>

<body>
    <?php include_once './nav.php'; ?>

    <div class="container mt-3">
        <h2 class="text-center fw-bold">DELIVERY</h2>
        <button class="btn btn-success mt-3" id="export-btn">Export to Excel</button>
        <div class="table-responsive mt-3">
            <table class="table table-striped" id="myTable">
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
                        <th>Pcs</th>
                        <th>Mode of Payment</th>
                        <th>Rate</th>
                        <th>Local</th>
                        <th>Packing</th>
                        <th>Total Amount</th>
                        <th>Office</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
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

                <div class="modal-footer border-0 pt-2 justify-content-end">
                    <button class="btn btn-primary px-4 py-2" id="editBtn" disabled>Update Status</button>
                    <button class="btn btn-success px-4 py-2" id="printBtn">Print Receipt</button>
                </div>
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
            const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
            const statusOptions = ['DISPATCHED', 'DELIVERED'];

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            const table = $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "report_server.php",
                    type: "POST",
                    data: {
                        userid: <?php echo json_encode($userid); ?>
                    }
                },
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [[0, 'desc']],
                rowCallback: function (row, data, index) {
                    // Defensive: make sure data[5] exists before accessing
                    const status = (data[5] || '').toString().trim().toUpperCase();
                    const statusCell = $('td', row).eq(5);
                    const dateCell = $('td', row).eq(4);

                    dateCell.addClass('fw-bold');

                    // Remove previous status classes before adding new ones
                    statusCell.removeClass('bg-warning bg-success text-black text-white fw-bold');

                    if (status === 'DISPATCHED') {
                        statusCell.addClass('bg-warning text-black fw-bold');  // Yellow background
                    } else if (status === 'DELIVERED') {
                        statusCell.addClass('bg-success text-white fw-bold');  // Green background
                    }
                }
            });

            let selectedShipment = null;

            $('#myTable tbody').on('click', 'tr', function (e) {
                // Skip if delete button clicked
                if ($(e.target).hasClass('delete-btn')) return;

                let data = table.row(this).data();
                if (!data) return;

                if (this.dataset.shipment) {
                    selectedShipment = JSON.parse(this.dataset.shipment);
                } else {
                    selectedShipment = {
                        shipment_id: data[0],
                        receipt_no: data[3],
                        date: data[4],
                        origin: data[1],
                        destination: data[2],
                        status: data[5],
                        shipper_name: data[6],
                        shipper_contact: data[7],
                        consignee_name: data[8],
                        consignee_contact: data[9],
                        weight: data[10],
                        pieces: data[11],
                        mode_of_payment: data[12],
                        rate: data[13],
                        local_charges: data[14],
                        packing: data[15],
                        total_amount: data[16],
                        address: data[18] || '',
                    };
                }

                let statusHTML = `
            <div class="col-12 mt-3">
                <label for="statusSelect" class="form-label">Status:</label>
                <select id="statusSelect" class="form-select">
                    ${statusOptions.map(s => `<option value="${s}" ${s === selectedShipment.status ? 'selected' : ''}>${s}</option>`).join('')}
                </select>
            </div>
        `;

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
                <div class="col-6">
                    <div><span class="text-muted">Address:</span><br><strong>${escapeHtml(selectedShipment.address)}</strong></div>
                </div>
                <div class="col-md-6">
                    <div><span class="text-muted">Total Amount:</span><br><strong>${escapeHtml(selectedShipment.total_amount)}</strong></div>
                </div>
                ${statusHTML}
            </div>
        `;

                $('#shipmentDetails').html(html);

                if (selectedShipment.status === 'DELIVERED') {
                    $('#editBtn').prop('disabled', true);
                } else {
                    $('#editBtn').prop('disabled', false);
                }

                viewModal.show();
            });

            $('#editBtn').click(function () {
                const newStatus = $('#statusSelect').val();
                if (selectedShipment && newStatus) {
                    $.ajax({
                        url: 'update_status.php',
                        type: 'POST',
                        data: {
                            shipment_id: selectedShipment.shipment_id,
                            new_status: newStatus,
                        },
                        success: function (response) {
                            let res;
                            try {
                                res = JSON.parse(response);
                            } catch {
                                alert('Invalid server response');
                                return;
                            }
                            if (res.success) {
                                alert('Status updated successfully!');
                                selectedShipment.status = newStatus;
                                $('#statusSelect').val(newStatus);
                                viewModal.hide();
                                table.ajax.reload(null, false); // reload DataTable without resetting paging
                            } else {
                                alert(res.message || 'Failed to update status.');
                            }
                        },
                        error: function () {
                            alert('Error updating status. Please try again.');
                        }
                    });
                }
            });

            function openReceiptPrint(receiptNo) {
                if (!receiptNo) {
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

            $('#printBtn').click(() => {
                viewModal.hide();
                if (selectedShipment && selectedShipment.receipt_no) {
                    openReceiptPrint(selectedShipment.receipt_no);
                }
            });

            $('#refresh-btn').click(() => {
                table.ajax.reload(null, false);
            });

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

                saveAs(new Blob([wbout], { type: "application/octet-stream" }), "Super Delivery.xlsx");
            });
        });
    </script>

</body>


</html>
